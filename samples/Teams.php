<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\TeamsEndpoint;
use Turker\FigmaAPI\FigmaClient;

$teamId = 'my-team-id';

$fc       = FigmaClient::factory()->getWithApiKey('my-api-key');
$endpoint = new TeamsEndpoint($fc);

// Fetch team metadata.
$teamResponse = $endpoint->fetchTeam($teamId);
$team         = $teamResponse->team;
$teamName     = $team->name;
$audience     = $team->sharingAudienceControl;

// Create a team (Enterprise plan).
$created   = $endpoint->createTeam(
    name: 'Platform Design',
    sharingAudienceControl: 'org_view',
    description: 'Core product design team',
    workspaceId: 'workspace-id'
);
$newTeamId = $created->team->id;

// Invite members to the team.
$inviteResult = $endpoint->inviteMembers($teamId, ['designer@example.com'], 'editor');
$invites      = $inviteResult->invites;
$errors       = $inviteResult->errors;
