# API Reference (`Turker\FigmaAPI`)

All signatures, property types, and behaviors below reflect the current `src/` implementation.
Official Figma REST API docs: <https://developers.figma.com/docs/rest-api/>

---

## 1. Entry Point & Transport

### `Turker\FigmaAPI\FigmaClient` (`final class`)

Exposes `public const VERSION` with the current SemVer package version string.

| Method | Signature | Behavior |
|---|---|---|
| `__construct` | `__construct(?LoggerInterface $logger = null, ?CacheInterface $cache = null)` | Stores optional PSR-3 logger and PSR-16 cache |
| `factory` | `public static function factory(?CacheInterface $cache = null, ?LoggerInterface $logger = null): FigmaClient` | Static factory (`$cache` first, `$logger` second) |
| `setCacheDriver` | `public function setCacheDriver(?CacheInterface $cache): FigmaClient` | Fluent setter for PSR-16 cache |
| `setLogDriver` | `public function setLogDriver(?LoggerInterface $logger): FigmaClient` | Fluent setter for PSR-3 logger |
| `getWithApiKey` | `public function getWithApiKey(string $apiKey): HttpClient` | Defaults null `$logger`/`$cache` to `Util\Logger`/`Util\ArrayCache`, creates `HttpClient`, sets API key |

### `Turker\FigmaAPI\Util\HttpClient` (`final class`)

| Method | Return | Notes |
|---|---|---|
| `__construct(?LoggerInterface $logger = null, ?CacheInterface $cache = null)` | — | Optional logger and cache |
| `setApiKey(string $apiKey)` / `getApiKey()` | `HttpClient` / `string` | Sets `X-Figma-Token` header |
| `setBaseUrl(string $baseUrl)` / `getBaseUrl()` | `HttpClient` / `string` | Default: `'https://api.figma.com/v1/'`; `setBaseUrl()` trims trailing `/`; `buildUrl()` joins clean `/` |
| `setVerifySsl(bool $verify)` / `getVerifySsl()` | `HttpClient` / `bool` | Controls TLS certificate verification (default `true`) |
| `getHeader()` / `setHeader(array $header)` / `addHeader(array $header)` | `array` / `HttpClient` | Manages request headers |
| `get(string $endpoint, array $queryParams = [])` | `array` | Cached for 300s under `md5($this->buildUrl($endpoint, $queryParams))` and tracked per endpoint |
| `post(string $endpoint, mixed $body)` | `array` | Invalidates tracked cache keys for `$endpoint`, JSON-encodes non-empty `$body` |
| `put(string $endpoint, mixed $body)` | `array` | Invalidates tracked cache keys for `$endpoint`, JSON-encodes non-empty `$body` |
| `delete(string $endpoint, array $queryParams = [])` | `array` | Invalidates tracked cache keys for `$endpoint`, sends DELETE with optional query params |
| `__injectTestHandler(MockHandler $mock)` | `void` | Injects Guzzle `MockHandler` for unit tests and resets cached `GuzzleHttp\Client` |

---

## 2. Endpoints & Responses

All endpoint classes live in `Turker\FigmaAPI\Endpoints\` and extend `BaseEndpoint`.
All response classes live in `Turker\FigmaAPI\Responses\...` and extend `BaseResponse` (`public static function build(array $data): static`).

### 2.1 `UsersEndpoint`

| Method | HTTP & Path | Return Type | Response Properties |
|---|---|---|---|
| `me()` | `GET me` | `UserResponse` | `public readonly UserType $user` |

### 2.2 `FilesEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchFileMetaData` | `fetchFileMetaData(string $key)` (`GET files/{key}/meta`) | `FileMetaResponse` | `public readonly FileMetaType $file` |
| `fetchFile` | `fetchFile(string $key, string\|array\|null $ids = null, int\|string\|null $depth = null, ?string $version = null, ?string $geometry = null, ?string $pluginData = null, bool $branchData = false)` (`GET files/{key}`) | `FilesResponse` | `public readonly FileType $file` |
| `fetchFileNodes` | `fetchFileNodes(string $key, string\|array $ids, int\|string\|null $depth = null, ?string $version = null, ?string $geometry = null, ?string $pluginData = null)` (`GET files/{key}/nodes`) | `FileNodesResponse` | `public readonly ?array $nodes` (`FileNodeType[]\|null`, key-preserved), `?string $name`, `?string $role`, `?string $lastModified`, `?string $thumbnailUrl`, `?string $version` |
| `fetchImages` | `fetchImages(string $key, string\|array $ids, int\|string\|null $scale = null, ?string $format = null, ?string $version = null, bool $useAbsoluteBounds = false)` (`GET images/{key}`) | `FileImagesResponse` | `public readonly ?array $images` (built from `$data['images']`) |
| `fetchImageFills` | `fetchImageFills(string $key)` (`GET files/{key}/images`) | `FileImagesResponse` | `public readonly ?array $images` (built from `$data['meta']['images']`) |

### 2.3 `CommentsEndpoint` (Comments & Reactions)

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchComments` | `fetchComments(string $fileKey, bool $asMd = false)` (`GET files/{fileKey}/comments`, sends query param `'as_md'`) | `GetCommentsResponse` | `public readonly ?array $comments` (`CommentType[]\|null`) |
| `storeComment` | `storeComment(string $fileKey, string $message, ?string $commentId = null, ?array $clientMeta = null)` (`POST files/{fileKey}/comments`) | `PostCommentsResponse` | `public readonly CommentType $comment` |
| `removeComment` | `removeComment(string $fileKey, string $commentId)` (`DELETE files/{fileKey}/comments/{commentId}`) | `DeleteCommentsResponse` | `public readonly ?bool $status` (`!Helper::makeBoolean($data['error'])`) |
| `fetchReactions` | `fetchReactions(string $fileKey, string $commentId, ?string $cursor = null)` (`GET files/{fileKey}/comments/{commentId}/reactions`) | `GetReactionsResponse` | `public readonly ?array $reactions` (`ReactionType[]\|null`), `public readonly ?PaginationType $pagination` |
| `storeReaction` | `storeReaction(string $fileKey, string $commentId, string $emoji)` (`POST files/{fileKey}/comments/{commentId}/reactions`) | `PostReactionsResponse` | `public readonly ?bool $status` (`!Helper::makeBoolean($data['error'])`) |
| `removeReaction` | `removeReaction(string $fileKey, string $commentId, string $emoji)` (`DELETE files/{fileKey}/comments/{commentId}/reactions`) | `DeleteReactionsResponse` | `public readonly ?bool $status` (`!Helper::makeBoolean($data['error'])`) |

### 2.4 `ComponentsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchTeamComponents` | `fetchTeamComponents(string $teamId, ?string $before = null, ?string $after = null, int $pageSize = 30)` (`GET teams/{teamId}/components`) | `TeamComponentsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'components' => ?ComponentType[]]`) |
| `fetchFileComponents` | `fetchFileComponents(string $fileKey)` (`GET files/{fileKey}/components`) | `FileComponentsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'components' => ?ComponentType[]]`) |
| `fetchComponent` | `fetchComponent(string $key)` (`GET components/{key}`) | `ComponentResponse` | `int\|float\|null $status`, `?bool $error`, `?ComponentType $meta` |

### 2.5 `ComponentSetsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchTeamComponentSets` | `fetchTeamComponentSets(string $teamId, ?string $before = null, ?string $after = null, int $pageSize = 30)` (`GET teams/{teamId}/component_sets`) | `TeamComponentSetsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'componentSets' => ?ComponentSetType[]]`) |
| `fetchFileComponentSets` | `fetchFileComponentSets(string $fileKey)` (`GET files/{fileKey}/component_sets`) | `FileComponentSetsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['componentSets' => ?ComponentSetType[]]`) |
| `fetchComponentSet` | `fetchComponentSet(string $key)` (`GET component_sets/{key}`) | `ComponentSetResponse` | `int\|float\|null $status`, `?bool $error`, `?ComponentSetType $meta` |

### 2.6 `StylesEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchTeamStyles` | `fetchTeamStyles(string $teamId, ?string $before = null, ?string $after = null, int $pageSize = 30)` (`GET teams/{teamId}/styles`) | `TeamStylesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'styles' => ?StyleType[]]`) |
| `fetchFileStyles` | `fetchFileStyles(string $fileKey)` (`GET files/{fileKey}/styles`) | `FileStylesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['styles' => ?StyleType[]]`) |
| `fetchStyle` | `fetchStyle(string $key)` (`GET styles/{key}`) | `StyleResponse` | `int\|float\|null $status`, `?bool $error`, `?StyleType $meta` |

### 2.7 `ProjectsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchProjects` | `fetchProjects(string $teamId)` (`GET teams/{teamId}/projects`) | `ProjectsResponse` | `string $name`, `?array $projects` (`ProjectType[]\|null`) |
| `fetchFiles` | `fetchFiles(string $projectId, bool $branchData = false)` (`GET projects/{projectId}/files`) | `ProjectFilesResponse` | `string $name`, `?array $files` (`ProjectFileType[]\|null`) |

### 2.8 `VersionHistoryEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchAll` | `fetchAll(string $fileKey, ?int $pageSize = null, ?string $before = null, ?string $after = null)` (`GET files/{fileKey}/versions`) | `VersionHistoryResponse` | `?array $versions` (`VersionHistoryType[]\|null`), `?PaginationType $pagination` |

---

## 3. Domain Types (`Turker\FigmaAPI\Types\`)

All concrete classes below accept `array $data` in `__construct` and expose `public readonly` properties:

- **Comment** (`Types\Comment\`): `ClientMetaType` (invokable), `CommentType`, `FrameOffsetRegionType`, `FrameOffsetType`, `ReactionType`, `RegionType`
- **Common** (`Types\Common\`): `CursorType`, `PaginationType`, `VectorType`
- **Component** (`Types\Component\`): `ComponentType`, `FrameInfoType`
- **ComponentSet** (`Types\ComponentSet\`): `ComponentSetType` (extends `Types\Component\ComponentType`)
- **Project** (`Types\Project\`): `ProjectFileType`, `ProjectType`
- **Style** (`Types\Style\`): `StyleType`
- **User** (`Types\User\`): `UserType`
- **VersionHistory** (`Types\VersionHistory\`): `VersionHistoryType`
- **File** (`Types\File\`):
  - **File Containers**: `FileType`, `FileMetaType`, `FileNodeType`
  - **Scene Nodes**: `DocumentNodeType`, `CanvasNodeType`, `SectionNodeType`, `FrameNodeType`, `GroupNodeType`, `ComponentNodeType`, `ComponentSetNodeType`, `InstanceNodeType`, `VectorNodeType`, `BooleanOperationNodeType`, `EllipseNodeType`, `LineNodeType`, `RectangleNodeType`, `RegularPolygonNodeType`, `StarNodeType`, `TextNodeType`, `WashiTapeNodeType`, `SliceNodeType`, `StickyNodeType`, `ShapeNodeType`, `ConnectorNodeType`, `TableNodeType`, `TableCellNodeType`
  - **Sub-Structures & Styling**: `ArcDataType`, `ColorStopType`, `ColorType`, `ComponentPropertyDefinitionType`, `ComponentPropertyType`, `ComponentSetType`, `ComponentType`, `ConnectorEndpointType`, `ConnectorTextBackgroundType`, `DevStatusType`, `EffectType`, `FlowStartingPointsType`, `HyperlinkType`, `ImageFiltersType`, `InstanceSwapPreferredValueType`, `LayoutConstraintType`, `LayoutGridType`, `MeasurementOffsetInnerType`, `MeasurementOffsetOuterType`, `MeasurementStartEndType`, `MeasurementType`, `OverridesType`, `PaintOverrideType`, `PaintType`, `PathType`, `PrototypeDeviceType`, `RectangleType`, `StrokeWeightsType`, `StyleType`, `TypeStyleType`, `VariableAliasType`
  - **Prototyping & Transitions**: `InteractionType`, `TriggerType`, `NavigationType`, `BackActionType`, `CloseActionType`, `NodeActionType`, `OpenUrlActionType`, `UpdateMediaRuntimeActionType`, `DirectionalTransitionType`, `SimpleTransitionType`, `EasingType`, `EasingFunctionCubicBezierType`, `EasingFunctionSpringType`

> **Note**: Both `Types\Component\ComponentType` / `Types\File\ComponentType`, `Types\ComponentSet\ComponentSetType` / `Types\File\ComponentSetType`, and `Types\Style\StyleType` / `Types\File\StyleType` exist as distinct classes for top-level endpoint responses vs. embedded file metadata maps.

---

## 4. Utilities, Exceptions & Enums

### `Turker\FigmaAPI\Exception\FigmaAPIException`
Extends `\Exception`. Maps HTTP status codes to descriptive messages:
- `400`: Invalid or malformed parameters / timeout from oversized request
- `403`: Refused action (missing permissions or non-HTTPS request)
- `404`: Requested file or resource not found
- `429`: Rate limited (per-user / OAuth token user)
- `500`: Internal server error

### `Turker\FigmaAPI\Util\ArrayCache` & `Turker\FigmaAPI\Util\Logger`
- `ArrayCache`: In-memory PSR-16 `CacheInterface` implementation (`set`, `get`, `has`, `delete`, `clear`, `setMultiple`, `getMultiple`, `deleteMultiple`; throws `InvalidArgumentException` on empty string keys or empty iterables).
- `Logger`: PSR-3 `LoggerInterface` wrapper around `Monolog\Logger('figma-api')` using `ErrorLogHandler(0, Level::Debug)`.

### `Turker\FigmaAPI\Enums\`
All enums are string-backed and use `EnumArrayTrait`:
- **Comment**: `CommentPinCornerEnum`
- **Style**: `StyleTypeEnum`
- **File**: `AxisAlignModeEnum`, `AxisSizingModeEnum`, `BlendModeEnum`, `ComponentPropertyTypeEnum`, `ComponentTypeEnum`, `ConnectorLineTypeEnum`, `ConnectorMagnetEnum`, `ConnectorStrokeCapEnum`, `DeviceTypeEnum`, `DevStatusTypeEnum`, `DirectionalTransitionTypeEnum`, `DirectionEnum`, `EasingTypeEnum`, `EffectTypeEnum`, `HyperlinkTypeEnum`, `LayoutAlignEnum`, `LayoutConstraintHorizontalEnum`, `LayoutConstraintVerticalEnum`, `LayoutGridAlignmentEnum`, `LayoutGridPatternEnum`, `LayoutModeEnum`, `LayoutSizingEnum`, `LayoutWrapEnum`, `LineHeightUnitEnum`, `LineTypesEnum`, `MaskTypeEnum`, `MediaActionTypeEnum`, `NavigationTypeEnum`, `OperationTypeEnum`, `OverflowDirectionEnum`, `PaintSolidScaleModeEnum`, `PaintTypeEnum`, `PositionEnum`, `PrototypeDeviceTypeEnum`, `RotationEnum`, `SemanticItalicEnum`, `SemanticWeightEnum`, `ShapeTypeEnum`, `SimpleTransitionTypeEnum`, `SizeEnum`, `StrokeAlignEnum`, `StrokeCapEnum`, `StrokeJoinEnum`, `TextAlignHorizontalEnum`, `TextAlignVerticalEnum`, `TextAutoResizeEnum`, `TextCaseEnum`, `TextDecorationEnum`, `TextTruncationEnum`, `TriggerTypeEnum`
