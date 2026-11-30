<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\FoldersEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\Folders\FolderFilesResponse;
use Turker\FigmaAPI\Responses\Folders\FolderMetaResponse;
use Turker\FigmaAPI\Responses\Folders\FolderResponse;
use Turker\FigmaAPI\Responses\Folders\TeamFoldersResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use TypeError;

final class FoldersTest extends AbstractBaseTestCase
{
    public function testCreateAndFetchFoldersHappyPaths(): void
    {
        $folderJson = '{"id":"f-1","name":"UI Kit","parent_folder_id":null,"sharing_audience_control":"plan_view","created_at":"2026-01-01T00:00:00Z"}';
        $this->successResponse($folderJson);

        $endpoint = new FoldersEndpoint($this->httpClient);
        $created  = $endpoint->createFolder('team-1', 'UI Kit', 'plan_view');

        $this->assertInstanceOf(FolderResponse::class, $created);
        $this->assertSame('/v1/teams/team-1/folders', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('f-1', $created->folder->id);
        $this->assertNull($created->folder->parentFolderId);
        $this->assertSame('plan_view', $created->folder->sharingAudienceControl);

        $this->successResponse('{"name":"Design Team","folders":[' . $folderJson . ']}');
        $teamFolders = $endpoint->fetchTeamFolders('team-1');

        $this->assertInstanceOf(TeamFoldersResponse::class, $teamFolders);
        $this->assertSame('/v2/teams/team-1/folders', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('Design Team', $teamFolders->name);
        $this->assertCount(1, $teamFolders->folders);

        $this->successResponse('{"name":"UI Kit","folders":[{"id":"f-2","name":"Icons","parent_folder_id":"f-1"}]}');
        $subfolders = $endpoint->fetchSubfolders('f-1');
        $this->assertSame('/v2/folders/f-1/folders', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('f-1', $subfolders->folders[0]->parentFolderId);
    }

    public function testFetchFilesAndMetaDataHappyAndSadPaths(): void
    {
        $endpoint = new FoldersEndpoint($this->httpClient);

        $this->successResponse('{"name":"UI Kit","files":[{"key":"file-1","name":"Tokens","last_modified":"2026-01-01"}]}');
        $files = $endpoint->fetchFiles('f-1', true);

        $this->assertInstanceOf(FolderFilesResponse::class, $files);
        $this->assertSame('/v2/folders/f-1/files', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('branch_data=true', $this->mock->getLastRequest()?->getUri()->getQuery());
        $this->assertCount(1, $files->files);

        $this->successResponse('{"id":"f-1","name":"UI Kit","thumbnail_url":"https://img","file_count":4,"updated_at":"2026-01-02","created_at":"2026-01-01"}');
        $meta = $endpoint->fetchMetaData('f-1');

        $this->assertInstanceOf(FolderMetaResponse::class, $meta);
        $this->assertSame('/v2/folders/f-1/meta', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame(4, $meta->fileCount);

        $this->successResponse('{}');
        $empty = $endpoint->fetchSubfolders('f-empty');
        $this->assertNull($empty->folders);
    }

    public function testInvalidFolderThrowsTypeErrorAndServerErrorThrowsException(): void
    {
        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new FoldersEndpoint($this->httpClient))->fetchMetaData('missing');
    }

    public function testInvalidFolderDtoThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        FolderResponse::build(['id' => 'f-1', 'parent_folder_id' => 99]);
    }
}
