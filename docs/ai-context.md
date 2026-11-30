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
- **PHP**: `>=8.1` (`declare(strict_types=1);` in source and test files, except `src/Responses/BaseResponse.php`)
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
     - `match.unhandled`

## 5. Core Architectural Conventions

### 5.1 Naming & Normalization
- **camelCase properties**: Figma API payloads mix `snake_case` and `camelCase`. All DTO and Response properties use `camelCase` (exception: `FileKeyTrait::$filekey`).
- **Empty strings become `null`**: `HttpClient::setEmptyStringToNull()` recursively converts `""` to `null` in decoded JSON responses before passing data to responses.
- **Missing/empty fields become `null`**: DTO constructors and traits assign `null` when a field is absent or empty.
- **Typed casting & validation**: Use `Helper::makeInteger()`, `Helper::makeBoolean()`, `Helper::makeObject()`, `Helper::makeArrayOfObjects()`, `Helper::makeFromEnum()`, and the strict `TypeError`-throwing extractors (`Helper::asString()`, `asNullableString()`, `asNumber()`, `asNullableNumber()`, `asNullableScalar()`, `asArray()`, `asNullableArray()`, `asNullableStringArray()`, `asNullableNumberArray()`). `Helper::makeFromEnum()` returns `?string` (the backed enum's string `value`), not an Enum object instance.

### 5.2 Endpoints (`src/Endpoints/`)
- Concrete endpoints are `final class <Name>Endpoint extends BaseEndpoint`.
- `BaseEndpoint` injects `protected HttpClient $client`.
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

## 8. Live Codebase Caveats

Keep these verified behaviors in mind when working with the current code:

1. **`CommentsEndpoint::fetchComments()` query param (`src/Endpoints/CommentsEndpoint.php`)**:
   - Sends `'ad_md' => var_export($asMd, true)` as the query parameter key.
2. **`CommentsEndpoint::storeComment()` path & payload (`src/Endpoints/CommentsEndpoint.php`)**:
   - Posts to `'files/' . $fileKey . '/comments/'` and accepts `$fileKey`, `$message`, and optional `$commentId` (no `client_meta` parameter).
3. **`HttpClient::request()` exception code handling (`src/Util/HttpClient.php`)**:
   - On HTTP status `>= 299`, throws `FigmaAPIException` with `$response->getStatusCode()`, which resolves the message from `FigmaAPIException::$errorCodes` for `400`, `403`, `404`, `429`, `500`. The outer `catch (ClientExceptionInterface | Exception $exception)` rethrows `new FigmaAPIException($exception->getMessage())` without forwarding `$exception->getCode()`, so the caught exception retains the mapped message with code `0`.
4. **`HttpClient` TLS verification & `setBaseUrl()` (`src/Util/HttpClient.php`)**:
   - `$defaults` sets `'verify' => false`.
   - Default `$baseUrl` ends with `/` (`https://api.figma.com/v1/`), while `setBaseUrl()` strips trailing `/` with `rtrim()`. `buildUrl()` concatenates `$this->getBaseUrl() . $endpoint` (plus `Helper::toHttpQuery($queryParams)` when non-empty) directly.
5. **`StyleTypeTrait::$styleType` type vs `samples/`**:
   - `StyleTypeTrait::$styleType` is `?string` (populated via `Helper::makeFromEnum()`), not an enum object; note that `samples/Styles.php` and `samples/Files.php` reference `$styleType->value` on it.
6. **`FileKeyTrait` property name (`src/Traits/FileKeyTrait.php`)**:
   - Exposes `public readonly ?string $filekey;` (lowercase `k`).
7. **Key preservation in map traits**:
   - `ComponentsTrait` and `ComponentSetsTrait` call `Helper::makeArrayOfObjects(..., true)` (preserving map keys), whereas `StylesTrait`, `BranchesTrait`, and `BoundVariablesTrait` use `false` (re-indexed).
8. **Trait reflection depth (`src/Types/AbstractType.php`)**:
   - `runTraitMethods()` inspects traits on `$this` and its immediate parent (`$rc->getParentClass()`), not deeper ancestor classes.
9. **Test naming / README path**:
   - `BooleanOperationNodeType` is tested by `tests/Types/File/BoolenOperationNodeTypeTest.php`.
   - Root `README.md` links to `tree/main/test` rather than `tests`.
