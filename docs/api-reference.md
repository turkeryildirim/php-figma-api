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
| `fetchImages` | `fetchImages(string $key, string\|array $ids, int\|float\|string\|null $scale = null, ?string $format = null, ?string $version = null, bool $useAbsoluteBounds = false, ?bool $svgOutlineText = null, ?bool $svgIncludeId = null, ?bool $svgIncludeNodeId = null, ?bool $svgSimplifyStroke = null, ?bool $contentsOnly = null)` (`GET images/{key}`) | `FileImagesResponse` | `public readonly ?array $images` (built from `$data['images']`) |
| `fetchImageFills` | `fetchImageFills(string $key)` (`GET files/{key}/images`) | `FileImagesResponse` | `public readonly ?array $images` (built from `$data['meta']['images']`) |
| `duplicateFile` | `duplicateFile(string $fileKey, string $folderId)` (`POST files/{fileKey}/duplicate`) | `DuplicateFileResponse` | `?string $fileKey`, `?string $name`, `?string $folderId`, `?string $editorType`, `?string $createdAt` |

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
| `fetchTeamComponents` | `fetchTeamComponents(string $teamId, int\|float\|string\|null $before = null, int\|float\|string\|null $after = null, int $pageSize = 30)` (`GET teams/{teamId}/components`) | `TeamComponentsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'components' => ?ComponentType[]]`) |
| `fetchFileComponents` | `fetchFileComponents(string $fileKey)` (`GET files/{fileKey}/components`) | `FileComponentsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'components' => ?ComponentType[]]`) |
| `fetchComponent` | `fetchComponent(string $key)` (`GET components/{key}`) | `ComponentResponse` | `int\|float\|null $status`, `?bool $error`, `?ComponentType $meta` |

### 2.5 `ComponentSetsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchTeamComponentSets` | `fetchTeamComponentSets(string $teamId, int\|float\|string\|null $before = null, int\|float\|string\|null $after = null, int $pageSize = 30)` (`GET teams/{teamId}/component_sets`) | `TeamComponentSetsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'componentSets' => ?ComponentSetType[]]`) |
| `fetchFileComponentSets` | `fetchFileComponentSets(string $fileKey)` (`GET files/{fileKey}/component_sets`) | `FileComponentSetsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['componentSets' => ?ComponentSetType[]]`) |
| `fetchComponentSet` | `fetchComponentSet(string $key)` (`GET component_sets/{key}`) | `ComponentSetResponse` | `int\|float\|null $status`, `?bool $error`, `?ComponentSetType $meta` |

### 2.6 `StylesEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchTeamStyles` | `fetchTeamStyles(string $teamId, int\|float\|string\|null $before = null, int\|float\|string\|null $after = null, int $pageSize = 30)` (`GET teams/{teamId}/styles`) | `TeamStylesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['cursor' => ?CursorType, 'styles' => ?StyleType[]]`) |
| `fetchFileStyles` | `fetchFileStyles(string $fileKey)` (`GET files/{fileKey}/styles`) | `FileStylesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $meta` (`['styles' => ?StyleType[]]`) |
| `fetchStyle` | `fetchStyle(string $key)` (`GET styles/{key}`) | `StyleResponse` | `int\|float\|null $status`, `?bool $error`, `?StyleType $meta` |

### 2.7 `FoldersEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `createFolder` | `createFolder(string $teamId, string $name, string $sharingAudienceControl)` (`POST teams/{teamId}/folders`) | `FolderResponse` | `FolderType $folder` |
| `fetchTeamFolders` | `fetchTeamFolders(string $teamId)` (`GET v2/teams/{teamId}/folders`) | `TeamFoldersResponse` | `?string $name`, `?array $folders` (`FolderType[]\|null`) |
| `fetchSubfolders` | `fetchSubfolders(string $folderId)` (`GET v2/folders/{folderId}/folders`) | `TeamFoldersResponse` | `?string $name`, `?array $folders` (`FolderType[]\|null`) |
| `fetchFiles` | `fetchFiles(string $folderId, bool $branchData = false)` (`GET v2/folders/{folderId}/files`) | `FolderFilesResponse` | `?string $name`, `?array $files` (`ProjectFileType[]\|null`) |
| `fetchMetaData` | `fetchMetaData(string $folderId)` (`GET v2/folders/{folderId}/meta`) | `FolderMetaResponse` | `?string $id`, `?string $name`, `?string $thumbnailUrl`, `int\|float\|null $fileCount`, `?string $updatedAt`, `?string $createdAt` |

### 2.8 `TeamsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `createTeam` | `createTeam(string $name, string $sharingAudienceControl, ?string $description = null, ?string $orgDiscoverability = null, ?string $workspaceId = null)` (`POST teams`) | `TeamResponse` | `TeamType $team` |
| `fetchTeam` | `fetchTeam(string $teamId)` (`GET teams/{teamId}`) | `TeamResponse` | `TeamType $team` |
| `inviteMembers` | `inviteMembers(string $teamId, array $emails, string $role)` (`POST teams/{teamId}/invites`) | `InviteTeamMembersResponse` | `?array $invites`, `?array $errors` |

### 2.9 `ProjectsEndpoint` *(Deprecated — use `FoldersEndpoint`)*

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchProjects` | `fetchProjects(string $teamId)` (`GET teams/{teamId}/projects`) | `ProjectsResponse` | `string $name`, `?array $projects` (`ProjectType[]\|null`) |
| `fetchFiles` | `fetchFiles(string $projectId, bool $branchData = false)` (`GET projects/{projectId}/files`) | `ProjectFilesResponse` | `string $name`, `?array $files` (`ProjectFileType[]\|null`) |

### 2.10 `VersionHistoryEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchAll` | `fetchAll(string $fileKey, ?int $pageSize = null, ?string $before = null, ?string $after = null)` (`GET files/{fileKey}/versions`) | `VersionHistoryResponse` | `?array $versions` (`VersionHistoryType[]\|null`), `?PaginationType $pagination` |

### 2.11 `WebhooksEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchWebhooks` | `fetchWebhooks(?string $context = null, ?string $contextId = null, ?string $planApiId = null, ?string $cursor = null)` (`GET v2/webhooks`) | `WebhooksResponse` | `?array $webhooks` (`WebhookType[]\|null`), `?PaginationType $pagination` |
| `createWebhook` | `createWebhook(string $eventType, string $endpoint, string $passcode, ?string $context = null, ?string $contextId = null, ?string $teamId = null, ?string $status = null, ?string $description = null)` (`POST v2/webhooks`) | `WebhookResponse` | `WebhookType $webhook` |
| `fetchWebhook` | `fetchWebhook(string $webhookId)` (`GET v2/webhooks/{webhookId}`) | `WebhookResponse` | `WebhookType $webhook` |
| `updateWebhook` | `updateWebhook(string $webhookId, ?string $eventType = null, ?string $endpoint = null, ?string $passcode = null, ?string $status = null, ?string $description = null)` (`PUT v2/webhooks/{webhookId}`) | `WebhookResponse` | `WebhookType $webhook` |
| `deleteWebhook` | `deleteWebhook(string $webhookId)` (`DELETE v2/webhooks/{webhookId}`) | `WebhookResponse` | `WebhookType $webhook` |
| `fetchWebhookRequests` | `fetchWebhookRequests(string $webhookId)` (`GET v2/webhooks/{webhookId}/requests`) | `WebhookRequestsResponse` | `?array $requests` (`WebhookRequestType[]\|null`) |

### 2.12 `VariablesEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchLocalVariables` | `fetchLocalVariables(string $fileKey)` (`GET files/{fileKey}/variables/local`) | `VariablesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $variables`, `?array $variableCollections` |
| `fetchPublishedVariables` | `fetchPublishedVariables(string $fileKey)` (`GET files/{fileKey}/variables/published`) | `VariablesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $variables`, `?array $variableCollections` |
| `modifyVariables` | `modifyVariables(string $fileKey, array $payload)` (`POST files/{fileKey}/variables`) | `PostVariablesResponse` | `int\|float\|null $status`, `?bool $error`, `?array $tempIdToRealId` |

### 2.13 `DevResourcesEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchDevResources` | `fetchDevResources(string $fileKey, string\|array\|null $nodeIds = null)` (`GET files/{fileKey}/dev_resources`) | `DevResourcesResponse` | `?array $devResources` (`DevResourceType[]\|null`) |
| `createDevResources` | `createDevResources(array $devResources)` (`POST dev_resources`) | `CreateDevResourcesResponse` | `?array $linksCreated` (`DevResourceType[]\|null`), `?array $errors` |
| `updateDevResources` | `updateDevResources(array $devResources)` (`PUT dev_resources`) | `UpdateDevResourcesResponse` | `?array $linksUpdated` (`DevResourceType[]\|null`), `?array $errors` |
| `deleteDevResource` | `deleteDevResource(string $fileKey, string $devResourceId)` (`DELETE files/{fileKey}/dev_resources/{devResourceId}`) | `DeleteDevResourceResponse` | `?bool $status` |

### 2.14 `LibraryAnalyticsEndpoint`

| Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `fetchComponentActions` | `fetchComponentActions(string $fileKey, ?string $cursor = null, ?string $groupBy = null, ?string $startDate = null, ?string $endDate = null)` (`GET analytics/libraries/{fileKey}/component/actions`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |
| `fetchComponentUsages` | `fetchComponentUsages(string $fileKey, ?string $cursor = null, ?string $groupBy = null)` (`GET analytics/libraries/{fileKey}/component/usages`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |
| `fetchStyleActions` | `fetchStyleActions(string $fileKey, ?string $cursor = null, ?string $groupBy = null, ?string $startDate = null, ?string $endDate = null)` (`GET analytics/libraries/{fileKey}/style/actions`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |
| `fetchStyleUsages` | `fetchStyleUsages(string $fileKey, ?string $cursor = null, ?string $groupBy = null)` (`GET analytics/libraries/{fileKey}/style/usages`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |
| `fetchVariableActions` | `fetchVariableActions(string $fileKey, ?string $cursor = null, ?string $groupBy = null, ?string $startDate = null, ?string $endDate = null)` (`GET analytics/libraries/{fileKey}/variable/actions`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |
| `fetchVariableUsages` | `fetchVariableUsages(string $fileKey, ?string $cursor = null, ?string $groupBy = null)` (`GET analytics/libraries/{fileKey}/variable/usages`) | `LibraryAnalyticsResponse` | `?array $rows`, `?bool $nextPage`, `?string $cursor` |

### 2.15 `ActivityLogsEndpoint`, `DeveloperLogsEndpoint`, `AiUsageEndpoint`, `PaymentsEndpoint`, `OEmbedEndpoint`

| Endpoint & Method | Signature & HTTP | Return Type | Response Properties |
|---|---|---|---|
| `ActivityLogsEndpoint::fetchActivityLogs` | `(string\|array\|null $events = null, ?int $startTime = null, ?int $endTime = null, ?int $limit = null, ?string $order = null, ?string $cursor = null)` (`GET activity_logs`) | `ActivityLogsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $activityLogs`, `?string $cursor`, `?bool $nextPage` |
| `DeveloperLogsEndpoint::fetchDeveloperLogs` | `(?string $tokenType = null, ?string $token = null, ?string $tokenName = null, ?string $userEmail = null, ?string $ipAddress = null, ?string $eventSource = null, string $dateRange = 'last_30d', int $limit = 25, ?string $cursor = null)` (`POST developer_logs`) | `DeveloperLogsResponse` | `int\|float\|null $status`, `?bool $error`, `?array $items`, `?string $cursor`, `?bool $hasMore` |
| `AiUsageEndpoint::fetchDailyUsage` | `(string $startDate, string $endDate, ?string $userEmail = null, ?int $limit = null, ?string $cursor = null)` (`GET ai_usage/daily`) | `AiUsageDailyResponse` | `?array $rows` (`AiUsageDailyRowType[]\|null`), `?string $nextCursor`, `?bool $hasNextPage` |
| `PaymentsEndpoint::fetchPayments` | `(?string $pluginPaymentToken = null, ?string $userId = null, ?string $communityFileId = null, ?string $pluginId = null, ?string $widgetId = null)` (`GET payments`) | `PaymentsResponse` | `int\|float\|null $status`, `?bool $error`, `?PaymentInformationType $meta` |
| `OEmbedEndpoint::fetchOEmbed` | `(string $url, ?int $maxWidth = null, ?int $maxHeight = null)` (`GET oembed`) | `OEmbedResponse` | `?string $version`, `?string $type`, `?string $title`, `?string $key`, `?string $url`, `?string $providerName`, `?string $providerUrl`, `int\|float\|null $cacheAge`, `int\|float\|null $width`, `int\|float\|null $height`, `?string $html`, `?bool $isPublishedSite`, `?string $folderName`, `?string $thumbnailUrl`, `int\|float\|null $thumbnailWidth`, `int\|float\|null $thumbnailHeight` |

---

## 3. Domain Types (`Turker\FigmaAPI\Types\`)

All concrete classes below accept `array $data` in `__construct` and expose `public readonly` properties:

- **ActivityLog** (`Types\ActivityLog\`): `ActivityLogType`
- **AiUsage** (`Types\AiUsage\`): `AiUsageDailyRowType`
- **Comment** (`Types\Comment\`): `ClientMetaType` (invokable), `CommentType`, `FrameOffsetRegionType`, `FrameOffsetType`, `ReactionType`, `RegionType`
- **Common** (`Types\Common\`): `CursorType`, `PaginationType`, `VectorType`
- **Component** (`Types\Component\`): `ComponentType`, `FrameInfoType`
- **ComponentSet** (`Types\ComponentSet\`): `ComponentSetType` (extends `Types\Component\ComponentType`)
- **DeveloperLog** (`Types\DeveloperLog\`): `DeveloperLogType`
- **DevResource** (`Types\DevResource\`): `DevResourceType`
- **Folder** (`Types\Folder\`): `FolderType`
- **Payment** (`Types\Payment\`): `PaymentInformationType`
- **Project** (`Types\Project\`): `ProjectFileType`, `ProjectType`
- **Style** (`Types\Style\`): `StyleType`
- **Team** (`Types\Team\`): `TeamType`
- **User** (`Types\User\`): `UserType`
- **Variable** (`Types\Variable\`): `VariableCollectionType`, `VariableType`
- **VersionHistory** (`Types\VersionHistory\`): `VersionHistoryType`
- **Webhook** (`Types\Webhook\`): `WebhookRequestType`, `WebhookType`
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
- **Webhook**: `WebhookEventEnum`, `WebhookStatusEnum`
- **File**: `AxisAlignModeEnum`, `AxisSizingModeEnum`, `BlendModeEnum`, `ComponentPropertyTypeEnum`, `ComponentTypeEnum`, `ConnectorLineTypeEnum`, `ConnectorMagnetEnum`, `ConnectorStrokeCapEnum`, `DeviceTypeEnum`, `DevStatusTypeEnum`, `DirectionalTransitionTypeEnum`, `DirectionEnum`, `EasingTypeEnum`, `EffectTypeEnum`, `HyperlinkTypeEnum`, `LayoutAlignEnum`, `LayoutConstraintHorizontalEnum`, `LayoutConstraintVerticalEnum`, `LayoutGridAlignmentEnum`, `LayoutGridPatternEnum`, `LayoutModeEnum`, `LayoutSizingEnum`, `LayoutWrapEnum`, `LineHeightUnitEnum`, `LineTypesEnum`, `MaskTypeEnum`, `MediaActionTypeEnum`, `NavigationTypeEnum`, `OperationTypeEnum`, `OverflowDirectionEnum`, `PaintSolidScaleModeEnum`, `PaintTypeEnum`, `PositionEnum`, `PrototypeDeviceTypeEnum`, `RotationEnum`, `SemanticItalicEnum`, `SemanticWeightEnum`, `ShapeTypeEnum`, `SimpleTransitionTypeEnum`, `SizeEnum`, `StrokeAlignEnum`, `StrokeCapEnum`, `StrokeJoinEnum`, `TextAlignHorizontalEnum`, `TextAlignVerticalEnum`, `TextAutoResizeEnum`, `TextCaseEnum`, `TextDecorationEnum`, `TextTruncationEnum`, `TriggerTypeEnum`
