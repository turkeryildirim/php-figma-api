<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\Teams\InviteTeamMembersResponse;
use Turker\FigmaAPI\Responses\Teams\TeamResponse;

/**
 * https://developers.figma.com/docs/rest-api/teams-endpoints/
 */
final class TeamsEndpoint extends BaseEndpoint
{
    public function createTeam(
        string $name,
        string $sharingAudienceControl,
        ?string $description = null,
        ?string $orgDiscoverability = null,
        ?string $workspaceId = null,
    ): TeamResponse {
        $body = $this->filterParams([
            'name' => $name,
            'sharing_audience_control' => $sharingAudienceControl,
            'description' => $description,
            'org_discoverability' => $orgDiscoverability,
            'workspace_id' => $workspaceId,
        ], false);
        $data = $this->client->post('teams', $body);
        return TeamResponse::build($data);
    }

    public function fetchTeam(string $teamId): TeamResponse
    {
        $data = $this->client->get('teams/' . $teamId);
        return TeamResponse::build($data);
    }

    /**
     * @param array<int, string> $emails
     */
    public function inviteMembers(string $teamId, array $emails, string $role): InviteTeamMembersResponse
    {
        $data = $this->client->post('teams/' . $teamId . '/invites', [
            'emails' => $emails,
            'role'   => $role,
        ]);
        return InviteTeamMembersResponse::build($data);
    }
}
