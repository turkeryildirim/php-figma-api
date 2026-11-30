# AI Assistant Context & Playbook (`php-figma-api`)

Use this document as the primary reference when analyzing, extending, debugging, or writing tests for `turkeryildirim/figma-api`.

## 1. Documentation & Commenting Rules

### 1.1 Documentation (`docs/` and `README.md`)
- **Live code only — never keep historical data**: Do not record past implementations, changelogs, commit histories, or "previously X, later changed/removed" notes in documentation (git history already serves that purpose). Keep docs synchronized with what the live code currently does.
- **No statistical data**: Do not include counts or metrics in documentation (e.g., number of tests, number of files, lines of code, or coverage percentages).
- **Root `README.md` is for humans**: Keep human-oriented explanations in `README.md` — why the project exists, what it does and does not do, installation, usage, and important caveats.
- **External API references**:
  - `docs/openapi.yaml` is the official Figma API OpenAPI specification (may not be 100% up-to-date even though supplied by Figma).
  - Official Figma REST API docs: <https://developers.figma.com/docs/rest-api/>

### 1.2 Code Comments & Docblocks in PHP
- Use **standard PHPDoc docblocks** only where appropriate for types/IDE/PHPStan support.
- Do **not** add explanatory comments to simple functions, methods, or properties.
- Add brief human-oriented comments only for non-obvious, complex, or hard-to-understand logic.
- If a section requires a lengthy explanation, document it in the root `README.md` rather than cluttering PHP source files.

## 2. Skills & Subagent Workflow

When developing or reviewing code in this repository, apply these skills (and pass them to subagents when delegating):
- `php` — Modern PHP 8.x+ patterns, type safety, PSR standards
- `phpunit` — Unit test design, happy/sad path coverage, mocking
- `code-standards` — SOLID, clean code, naming conventions, avoiding over-engineering
- `architecture-advisor` — Evaluating structural boundaries and design consistency

## 3. Repository Identity & Environment

- **Namespace (`src/`)**: `Turker\FigmaAPI\`
- **Namespace (`tests/`)**: `Turker\FigmaAPI\Tests\`
- **PHP**: `>=8.1` (`declare(strict_types=1);` in all source and test files)
- **Library Version & Release Automation**: `FigmaClient::VERSION` holds the current SemVer version; `.github/workflows/php.yml` runs CI checks across PHP `8.1`–`8.5` and `scripts/bump-version.php` automates SemVer releases on pushes to `main`, tagging the release and merging back into `dev`.
- **Base URL**: `https://api.figma.com/v1/`
- **Auth**: Personal Access Token sent in HTTP header `X-Figma-Token`
- **Runtime Dependencies**: `guzzlehttp/guzzle`, `monolog/monolog`, `psr/simple-cache` (see `composer.json` for version constraints)
- **Dev Tooling**: `phpunit/phpunit`, `phpstan/phpstan`, `phpstan/phpstan-phpunit`, `phpstan/phpstan-strict-rules`, `squizlabs/php_codesniffer`, `friendsofphp/php-cs-fixer`, `turkeryildirim/phpunit-json-coverage-report`
- **Vendor directory**: `vendor/` is gitignored; run `composer install` before running PHPUnit, PHPStan, or PHPCS.

## 4. Coding Standards & Static Analysis

All edits in `src/` and `tests/` must conform to:

1. **`.editorconfig`**:
   - UTF-8, LF line endings, 4 spaces indentation (no tabs), final newline required.
2. **`phpcs.xml`** (applied to `./src` and `./tests`):
   - `PSR12`
   - `Generic.WhiteSpace.DisallowTabIndent`
   - `Generic.Arrays.DisallowLongArraySyntax` (always use `[]`, never `array()`)
   - `Generic.Formatting.MultipleStatementAlignment` (`maxPadding = 20`, `<type>error</type>` — align consecutive `=` assignments within 20 spaces)
3. **`phpstan.neon`** (`level: max`, `phpVersion: 80100..80599`, applied to `src`, with `phpstan-phpunit` and `phpstan-strict-rules` included):
   - Ignored error identifiers:
     - `property.uninitializedReadonly` (traits initialize `public readonly` properties inside `__<traitName>()` via `AbstractType::runTraitMethods()`)
     - `property.readOnlyAssignNotInConstructor`
     - `missingType.iterableValue`

## 5. Core Architectural Conventions

### 5.1 Naming & Normalization
- **camelCase properties**: Figma API payloads mix `snake_case` and `camelCase`. All DTO and Response properties use `camelCase` (`FileKeyTrait::$fileKey` accepts `file_key`, `fileKey`, or `filekey` input keys).
- **Empty strings become `null`**: `HttpClient::setEmptyStringToNull()` recursively converts `""` to `null` in decoded JSON responses before passing data to responses.
- **Missing/empty fields become `null`**: DTO constructors and traits assign `null` when a field is absent or empty.
- **Typed casting & validation**: Use `Helper::makeInteger()`, `Helper::makeBoolean()`, `Helper::makeObject()`, `Helper::makeArrayOfObjects()`, `Helper::makeFromEnum()`, `Helper::toTransformMatrix()`, and the strict `TypeError`-throwing extractors (`Helper::asString()`, `asNullableString()`, `asNumber()`, `asNullableNumber()`, `asNullableScalar()`, `asArray()`, `asNullableArray()`, `asNullableStringArray()`, `asNullableNumberArray()`). `Helper::makeFromEnum()` returns `?string` (the backed enum's string `value`), not an Enum object instance.

### 5.2 Endpoints (`src/Endpoints/`)
- Concrete endpoints are `final class <Name>Endpoint extends BaseEndpoint`.
- `BaseEndpoint` injects `protected HttpClient $client`, provides `filterParams(array $params, bool $stringifyBooleans = true): array` (omits `null` entries and converts booleans to `'true'`/`'false'` query strings by default), and `joinList(string|array|null $values): ?string` (comma-joins string lists).
- Methods targeting Figma `/v2/` paths prefix the endpoint with `'v2/'` (e.g. `'v2/webhooks'`, `'v2/teams/{id}/folders'`); `HttpClient::buildUrl()` automatically strips the `/v1` suffix from `$baseUrl` when building versioned URLs.
- Methods call `$this->client->get|post|put|delete(...)` and return `<Name>Response::build($data)`.
- `FilesEndpoint::fetchImages()` passes `$data['images']` and `FilesEndpoint::fetchImageFills()` passes `$data['meta']['images']` directly to `FileImagesResponse::build(...)`.

### 5.3 Responses (`src/Responses/`)
- Concrete responses are `final class <Name>Response extends BaseResponse`.
- Properties are `public readonly`.
- `BaseResponse` defines `abstract public function __construct(array $data)` and `public static function build(array $data): static`.

### 5.4 DTOs & Trait-Based Hydration (`src/Types/` + `src/Traits/`)
- DTOs extend `Turker\FigmaAPI\Types\AbstractType` (or a parent node DTO like `VectorNodeType`, `FrameNodeType`, `ComponentNodeType`, `ComponentType`).
- Properties are `public readonly`.
- Shared properties live in `src/Traits/`, each defining one `public readonly` property and one `final protected function __<prop>(array $data): void`.
- `$this->runTraitMethods($data)` uses `ReflectionClass` to invoke every callable trait method on `$this` and its immediate parent class (`$rc->getParentClass()`).
- Child classes extending another DTO (e.g., `BooleanOperationNodeType`, `ComponentNodeType`, `EllipseNodeType`, `InstanceNodeType`, `RectangleNodeType`, `TextNodeType`) call `parent::__construct($data)` and manually hydrate their own extra traits/properties instead of calling `runTraitMethods($data)` again, avoiding double assignment to `readonly` properties.

### 5.5 Enums (`src/Enums/`)
- All enums are string-backed (`enum <Name>Enum: string`) and use `Turker\FigmaAPI\Traits\EnumArrayTrait`.
- `EnumArrayTrait` provides `names()`, `values()`, `asArray()`, `hasValue(mixed $value)`, and `hasName(string $name)`.
- `Helper::makeFromEnum(?string $data, string $class, ?string $default = null): ?string` validates via `is_subclass_of($class, BackedEnum::class)` and `$class::tryFrom($data)` and returns the string value or `$default`.

## 6. Testing & Coverage Rules

- **Scope**: Write unit tests for every unit-testable file in `src/`.
- **Order of test cases**:
  1. Write **happy path** tests first.
  2. Write tests for **all possible sad paths** (invalid types, missing/empty inputs, error responses, exceptions, edge cases).
- **Coverage target**:
  - Aim for **100% line coverage** per file.
  - **Pragmatic boundary**: Do **not** write excessive fixture code (dozens or hundreds of lines) solely to cover 3–5 lines. When uncovered lines originate from core PHP behavior, external libraries, or non-unit-testable paths, **>85% line coverage** is acceptable.
- **Test Harness (`tests/AbstractBaseTestCase.php` & `phpunit.xml`)**:
  - Extend `Turker\FigmaAPI\Tests\AbstractBaseTestCase`.
  - `setUp()` creates a `GuzzleHttp\Handler\MockHandler`, stubs `LoggerInterface` and `CacheInterface` (`createStub()`), initializes `$this->httpClient` with API key `'test'`, and injects the mock via `$this->httpClient->__injectTestHandler($this->mock)`.
  - Use `$this->successResponse(string $jsonBody)` or `$this->errorResponse(int $status = 500)` before calling endpoint methods.
  - Because `CacheInterface` is stubbed in `AbstractBaseTestCase`, `get()` returns `null` so GET caching does not interfere across mocked calls unless explicitly tested.
  - `phpunit.xml` runs tests in random order with strict failure flags (`failOnDeprecation`, `failOnPhpunitDeprecation`, `failOnNotice`, `failOnWarning`, `failOnRisky`) and registers `Turker\PHPUnitCoverageReporter\JsonReporterExtension` (`build/coverage.json`).

## 7. Recipe: Adding a New Endpoint & Response

1. Check `docs/openapi.yaml` and <https://developers.figma.com/docs/rest-api/> for the endpoint path, parameters, and JSON payload.
2. Add string-backed enums in `src/Enums/<Area>/<Name>Enum.php` using `EnumArrayTrait`.
3. Reuse existing traits in `src/Traits/`; add new traits only when properties are shared across types.
4. Add DTOs in `src/Types/<Area>/<Name>Type.php` extending `AbstractType`.
5. Add `final class <Name>Response extends BaseResponse` in `src/Responses/<Area>/`.
6. Add or update `final class <Name>Endpoint extends BaseEndpoint` in `src/Endpoints/`.
7. Add mock JSON constants in `tests/ResponseMockData.php`, endpoint tests in `tests/Endpoints/`, and type tests in `tests/Types/` covering happy paths and all sad paths.
8. Run `composer lint`, `composer analyse`, and `composer test`.

## 8. Implementation Details & Conventions

Keep these verified behaviors in mind when working with the current code:

1. **Polymorphic unknown type handling (`ChildrenTrait::match()`, `InteractionType::match()`)**:
   - Unknown `type` values return `null` from `match()` and are skipped when building `$children` or `$actions` arrays.
- **`HttpClient` TLS, URLs, Caching & Exceptions (`src/Util/HttpClient.php`)**:
   - TLS certificate verification (`'verify' => true`) is enabled by default and configurable via `setVerifySsl(bool)`.
   - `GuzzleHttp\Client` instance is reused across requests and invalidated whenever base URL, API key, headers, SSL setting, or test handler changes.
   - `buildUrl()` joins base URL and endpoint path with clean single-slash normalization and resolves explicit `v\d+/` paths relative to the API root host when `$baseUrl` ends with `/v\d+`.
   - `get()` records cache keys per normalized endpoint in `$endpointCacheKeys`, and `post()`, `put()`, and `delete()` invalidate all tracked keys for that endpoint via `removeFromCache()`.
   - HTTP error responses (`>= 299`) inspect `$decoded['err'] ?? $decoded['message'] ?? $decoded['error'] ?? null` and preserve the HTTP status code on `FigmaAPIException`; the outer `catch` also forwards `(int) $exception->getCode()` and previous `Exception`.
3. **Associative Map Key Preservation**:
   - `ComponentsTrait`, `ComponentSetsTrait`, `StylesTrait`, `ComponentNodeType::$overrides`, `InstanceNodeType::$overrides`, and `FileNodesResponse::$nodes` preserve string map keys (`preserveKeys: true`). `BranchesTrait` and `BoundVariablesTrait` use sequential indexing (`false`).
4. **Trait reflection depth (`src/Types/AbstractType.php`)**:
   - `runTraitMethods()` inspects traits on `$this` and its immediate parent (`$rc->getParentClass()`), not deeper ancestor classes.
5. **Test layout note**:
   - `BooleanOperationNodeType` is tested by `tests/Types/File/BoolenOperationNodeTypeTest.php`.
   - `tests/Fixtures/SampleUnitEnum.php` provides a pure `UnitEnum` fixture for testing `EnumArrayTrait` unbacked enum behavior under PSR-1/PSR-4 rules.
