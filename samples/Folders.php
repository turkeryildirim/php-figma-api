<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\FoldersEndpoint;
use Turker\FigmaAPI\FigmaClient;

$teamId   = 'my-team-id';
$folderId = 'my-folder-id';

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new FoldersEndpoint($fc);

// List top-level folders in a team (v2).
$teamFolders = $endpoint->fetchTeamFolders($teamId);
$teamName    = $teamFolders->name;

foreach ($teamFolders->folders ?? [] as $folder) {
    $id             = $folder->id;
    $name           = $folder->name;
    $parentFolderId = $folder->parentFolderId;
}

// List subfolders inside a folder.
$subfolders = $endpoint->fetchSubfolders($folderId);

// List files inside a folder with optional branch metadata.
$folderFiles = $endpoint->fetchFiles($folderId, branchData: true);
foreach ($folderFiles->files ?? [] as $file) {
    $fileKey  = $file->key;
    $fileName = $file->name;
    $branches = $file->branches;
}

// Fetch folder metadata without listing files.
$meta      = $endpoint->fetchMetaData($folderId);
$fileCount = $meta->fileCount;

// Create a new folder inside an Enterprise team.
$createdFolder = $endpoint->createFolder($teamId, 'Design System', 'plan_view');
$newFolderId   = $createdFolder->folder->id;
