<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\TeamsEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\Teams\InviteTeamMembersResponse;
use Turker\FigmaAPI\Responses\Teams\TeamResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use TypeError;

final class TeamsTest extends AbstractBaseTestCase
{
    public function testFetchAndCreateTeamHappyPaths(): void
    {
        $teamJson = '{"id":"t-1","name":"Design","description":"Core","sharing_audience_control":"org_view","org_discoverability":"discoverable","workspace_id":"ws-1","owner_user_id":"u-1","created_at":"2026-01-01T00:00:00Z"}';
        $this->successResponse($teamJson);

        $endpoint = new TeamsEndpoint($this->httpClient);
        $fetched  = $endpoint->fetchTeam('t-1');

        $this->assertInstanceOf(TeamResponse::class, $fetched);
        $this->assertSame('/v1/teams/t-1', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('t-1', $fetched->team->id);
        $this->assertSame('Design', $fetched->team->name);
        $this->assertSame('Core', $fetched->team->description);
        $this->assertSame('org_view', $fetched->team->sharingAudienceControl);
        $this->assertSame('discoverable', $fetched->team->orgDiscoverability);
        $this->assertSame('ws-1', $fetched->team->workspaceId);
        $this->assertSame('u-1', $fetched->team->ownerUserId);
        $this->assertSame('2026-01-01T00:00:00Z', $fetched->team->createdAt);

        $this->successResponse($teamJson);
        $created = $endpoint->createTeam('Design', 'invite_only', 'Core', 'hidden', 'ws-1');
        $this->assertSame('/v1/teams', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame(
            '{"name":"Design","sharing_audience_control":"invite_only","description":"Core","org_discoverability":"hidden","workspace_id":"ws-1"}',
            (string) $this->mock->getLastRequest()?->getBody()
        );
        $this->assertSame('t-1', $created->team->id);
    }

    public function testInviteMembersHappyAndEmptySadPaths(): void
    {
        $this->successResponse('{"invites":[{"email":"a@b.com","role":"editor"}],"errors":[{"email":"bad@b.com","error":"Unable to invite"}]}');
        $endpoint = new TeamsEndpoint($this->httpClient);
        $res      = $endpoint->inviteMembers('t-1', ['a@b.com', 'bad@b.com'], 'editor');

        $this->assertInstanceOf(InviteTeamMembersResponse::class, $res);
        $this->assertSame('/v1/teams/t-1/invites', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertCount(1, $res->invites);
        $this->assertCount(1, $res->errors);

        $this->successResponse('{}');
        $empty = $endpoint->inviteMembers('t-1', ['a@b.com'], 'viewer');
        $this->assertNull($empty->invites);
        $this->assertNull($empty->errors);
    }

    public function testInvalidTeamIdThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        TeamResponse::build(['id' => 123]);
    }

    public function testApiErrorThrowsException(): void
    {
        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new TeamsEndpoint($this->httpClient))->fetchTeam('t-1');
    }
}
