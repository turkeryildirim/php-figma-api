# System Architecture

`turkeryildirim/figma-api` uses a layered, immutable-DTO architecture built around a PSR-3/PSR-16-aware HTTP client, thin endpoint wrappers, strongly typed response objects, and reflection-hydrated type models.

## 1. Layered Overview

```mermaid
flowchart TD
    Caller["Consumer / Application"] --> Factory["FigmaClient::factory()"]
    Factory -->|"getWithApiKey()"| Http["Util\HttpClient"]
    Http --> Cache["PSR-16 CacheInterface (Default: ArrayCache)"]
    Http --> Log["PSR-3 LoggerInterface (Default: Util\Logger)"]
    Caller --> Endpoint["Endpoints\* (extends BaseEndpoint)"]
    Endpoint -->|"get / post / put / delete"| Http
    Http -->|"GuzzleHttp\Client"| Figma["Figma REST API v1"]
    Http -->|">=299 or ClientExceptionInterface"| Err["Exception\FigmaAPIException"]
    Http -->|"Decoded JSON + empty strings to null"| Resp["Responses\*\*\*Response (extends BaseResponse)"]
    Resp -->|"Hydrates"| Types["Types\*\*\*Type (extends AbstractType)"]
    Types -->|"runTraitMethods() via Reflection"| Traits["Traits\*Trait"]
    Types --> Enums["Enums\*\*\*Enum (uses EnumArrayTrait)"]
    Types --> Helper["Util\Helper"]
```

## 2. Namespace & Directory Layout

| Directory | Namespace | Responsibility |
|---|---|---|
| `src/` | `Turker\FigmaAPI\` | Client entry point `FigmaClient` (`src/FigmaClient.php`) |
| `src/Endpoints/` | `Turker\FigmaAPI\Endpoints\` | `BaseEndpoint` and Figma resource endpoint wrappers |
| `src/Responses/` | `Turker\FigmaAPI\Responses\` | `BaseResponse` and domain-grouped `final` response DTOs |
| `src/Types/` | `Turker\FigmaAPI\Types\` | `AbstractType` and domain DTOs (`ActivityLog`, `AiUsage`, `Comment`, `Common`, `Component`, `ComponentSet`, `DeveloperLog`, `DevResource`, `File`, `Folder`, `Payment`, `Project`, `Style`, `Team`, `User`, `Variable`, `VersionHistory`, `Webhook`) |
| `src/Traits/` | `Turker\FigmaAPI\Traits\` | Shared `public readonly` property/hydrator traits and `EnumArrayTrait` |
| `src/Enums/` | `Turker\FigmaAPI\Enums\` | String-backed enums grouped by domain (`Comment`, `File`, `Style`, `Webhook`) |
| `src/Util/` | `Turker\FigmaAPI\Util\` | `HttpClient`, `Helper`, `ArrayCache`, `Logger` |
| `src/Exception/` | `Turker\FigmaAPI\Exception\` | `FigmaAPIException` |

## 3. Request, Cache & Error Lifecycle

1. **Client Construction (`FigmaClient`)**:
   - `FigmaClient::factory(?CacheInterface $cache = null, ?LoggerInterface $logger = null)` (or `new FigmaClient($logger, $cache)`) stores optional dependencies.
   - `getWithApiKey(string $apiKey)` defaults `$logger` to `new Util\Logger()` (Monolog `'figma-api'` channel with `ErrorLogHandler(0, Level::Debug)`) and `$cache` to `new Util\ArrayCache()`, creates `HttpClient`, and sets the `X-Figma-Token` header via `setApiKey($apiKey)`.

2. **HTTP Transport & Caching (`Util\HttpClient`)**:
   - Base URI defaults to `https://api.figma.com/v1/` with `Content-Type: application/json`, `User-Agent: PHP Library for Figma Rest API`, `http_errors: false`, and `verify: true` (configurable via `setVerifySsl()` / `getVerifySsl()`).
   - Reuses a single `GuzzleHttp\Client` instance created via `getHttpClient()` and resets it when configuration setters or `__injectTestHandler()` run.
   - `buildUrl()` strips the trailing `/v\d+` base segment when an endpoint path explicitly starts with `v\d+/` (so `/v2/...` routes such as Webhooks and Folders resolve to `https://api.figma.com/v2/...` alongside default `/v1/...` routes).
   - **`GET`**: Computes `$url = $this->buildUrl($endpoint, $queryParams)` (`rtrim($base, '/') . '/' . ltrim($endpoint, '/')`, plus `Helper::toHttpQuery($queryParams)` when non-empty) and cache key `md5($url)`. On cache hit (`is_array($cache)`), returns cached array without issuing an HTTP request. On cache miss, executes the request, stores the decoded payload for `300` seconds, and tracks the key in `$endpointCacheKeys[ltrim($endpoint, '/')]`.
   - **`POST` / `PUT`**: Logs the request, calls `$this->removeFromCache($endpoint)` to purge all tracked cache keys for that endpoint, requires a non-empty `$body`, JSON-encodes `$body`, and sends the request.
   - **`DELETE`**: Computes `$url = $this->buildUrl($endpoint, $queryParams)`, invalidates tracked cache keys via `$this->removeFromCache($endpoint)`, and sends the request.
   - **Response Normalization**: Every response with HTTP status `< 299` is decoded via `Helper::jsonDecode($content)` and passed through `setEmptyStringToNull()`, recursively converting `""` to `null`.
   - **Test Hook**: `HttpClient::__injectTestHandler(MockHandler $mock)` attaches a Guzzle `MockHandler` via `HandlerStack` and resets the cached `GuzzleHttp\Client`.

3. **Error Handling (`Exception\FigmaAPIException`)**:
   - On HTTP status `>= 299`, `HttpClient` reads `err`, `message`, or `error` from decoded JSON (when non-empty string), logs at `error` level, and throws `FigmaAPIException` with `$response->getStatusCode()`.
   - `FigmaAPIException::__construct()` maps HTTP codes `400`, `403`, `404`, `429`, and `500` to standardized Figma error messages while preserving the status code.
   - The outer `catch (ClientExceptionInterface | Exception $exception)` in `HttpClient::request()` logs the error and wraps it in `new FigmaAPIException($exception->getMessage(), (int) $exception->getCode(), $exception instanceof Exception ? $exception : null)`.

## 4. Reflection-Based Trait Hydration (`AbstractType`)

DTOs under `src/Types/` compose reusable traits from `src/Traits/`. Each property trait defines:
- A `public readonly` typed property (e.g., `public readonly ?string $name;`)
- A `final protected` hydrator method named `__<property>(array $data): void`

When a DTO constructor calls `$this->runTraitMethods($data)`:
1. `ReflectionClass($this)` inspects traits on `$this` and its immediate parent (`$rc->getParentClass()`).
2. Every callable method on those traits is invoked via `$rc->getMethod($methodName)->invoke($this, $data)`.

### Node Inheritance & Polymorphism

In `src/Types/File/`, Figma scene graph nodes combine class inheritance with polymorphic dispatchers:

- **Inheritance Chains**:
  - `VectorNodeType` <- `BooleanOperationNodeType`, `EllipseNodeType`, `LineNodeType`, `RectangleNodeType`, `RegularPolygonNodeType`, `StarNodeType`, `TextNodeType`, `WashiTapeNodeType`
  - `FrameNodeType` <- `GroupNodeType`, `InstanceNodeType`, `ComponentNodeType` <- `ComponentSetNodeType`
  - `Types\Component\ComponentType` <- `Types\ComponentSet\ComponentSetType`
- **Polymorphic Dispatchers**:
  - `Traits\ChildrenTrait::match(array $data)` dispatches on `$data['type']` for node types: `DOCUMENT`, `FRAME`, `SECTION`, `CANVAS`, `VECTOR`, `BOOLEAN_OPERATION`, `GROUP`, `STAR`, `LINE`, `ELLIPSE`, `REGULAR_POLYGON`, `RECTANGLE`, `TABLE`, `TABLE_CELL`, `TEXT`, `SLICE`, `COMPONENT`, `COMPONENT_SET`, `INSTANCE`, `STICKY`, `SHAPE_WITH_TEXT`, `CONNECTOR`, `WASHI_TAPE` (returns `null` on unknown types, omitting them).
  - `Types\File\InteractionType::match(array $action)` dispatches on `$action['type']`: `BACK` (`BackActionType`), `CLOSE` (`CloseActionType`), `URL` (`OpenUrlActionType`), `UPDATE_MEDIA_RUNTIME` (`UpdateMediaRuntimeActionType`), `NODE` (`NodeActionType`) (returns `null` on unknown types, omitting them).
  - `Types\File\NodeActionType` instantiates `DirectionalTransitionType` when `!empty($data['transition']['direction'])` is truthy, otherwise `SimpleTransitionType`.
  - `Types\Comment\ClientMetaType` selects `FrameOffsetRegionType`, `RegionType`, `FrameOffsetType`, or `VectorType` based on present keys and exposes `$clientMeta` directly and via `__invoke()`.
  - `Types\File\MeasurementType` selects `MeasurementOffsetOuterType` when `array_key_exists('fixed', $data['offset'])`, otherwise `MeasurementOffsetInnerType` for `$offset`.

## 5. Helper & Enum Architecture

- `Util\Helper` provides static conversion helpers:
  - `toHttpQuery(string|array $params): string` (maps `null` values to `'null'` literal in query string)
  - `getenv(string $name): ?string`
  - `jsonEncode(...)` / `jsonDecode(...)`
  - `toArrayMatrix(string $identityMatrixString): ?array` (parses a comma-separated 9-element matrix string into a `3x3` nested array)
  - `toTransformMatrix(mixed $value): ?array` (parses either a Figma 2D transform matrix array or a legacy 9-element matrix string via `toArrayMatrix()`, used by `RelativeTransformTrait` and `PaintType`)
  - `makeInteger(mixed $value, int|float|null $default = null): int|float|null`
  - `makeBoolean(mixed $value, bool|null $default = null): ?bool` (parses `bool` and trimmed `"true"` / `"false"` strings)
  - `makeObject(mixed $data, string $class): mixed` (constructs `new $class($data)`; returns `null` if all object properties are empty and not `int`/`float`)
  - `makeArrayOfObjects(mixed $data, string $class, bool $preserveKeys = false): ?array` (hydrates array of objects; returns `null` if empty or all hydrated items are empty)
  - `makeFromEnum(?string $data, string $class, ?string $default = null): ?string` (validates with `enum_exists($class)` and `is_subclass_of($class, BackedEnum::class)`, calling `$class::tryFrom($data)` and returning string value)
  - Strict `TypeError`-throwing extractors: `asString()`, `asNullableString()`, `asNumber()`, `asNullableNumber()`, `asNullableScalar()`, `asArray()`, `asNullableArray()`, `asNullableStringArray()`, `asNullableNumberArray()`
- All enums in `src/Enums/` are `string`-backed enums using `Traits\EnumArrayTrait` (`names()`, `values()`, `asArray()`, `hasValue()`, `hasName()`).
