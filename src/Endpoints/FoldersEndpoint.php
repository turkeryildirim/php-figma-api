<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\Folders\FolderFilesResponse;
use Turker\FigmaAPI\Responses\Folders\FolderMetaResponse;
use Turker\FigmaAPI\Responses\Folders\FolderResponse;
use Turker\FigmaAPI\Responses\Folders\TeamFoldersResponse;

/**
 * https://developers.figma.com/docs/rest-api/folders-endpoints/
 */
final class FoldersEndpoint extends BaseEndpoint
{
    public function createFolder(string $teamId, string $name, string $sharingAudienceControl): FolderResponse
    {
        $data = $this->client->post('teams/' . $teamId . '/folders', [
            'name'                     => $name,
            'sharing_audience_control' => $sharingAudienceControl,
        ]);
        return FolderResponse::build($data);
    }

    public function fetchTeamFolders(string $teamId): TeamFoldersResponse
    {
        $data = $this->client->get('v2/teams/' . $teamId . '/folders');
        return TeamFoldersResponse::build($data);
    }

    public function fetchSubfolders(string $folderId): TeamFoldersResponse
    {
        $data = $this->client->get('v2/folders/' . $folderId . '/folders');
        return TeamFoldersResponse::build($data);
    }

    public function fetchFiles(string $folderId, bool $branchData = false): FolderFilesResponse
    {
        $data = $this->client->get(
            'v2/folders/' . $folderId . '/files',
            $this->filterParams(['branch_data' => $branchData])
        );
        return FolderFilesResponse::build($data);
    }

    public function fetchMetaData(string $folderId): FolderMetaResponse
    {
        $data = $this->client->get('v2/folders/' . $folderId . '/meta');
        return FolderMetaResponse::build($data);
    }
}
