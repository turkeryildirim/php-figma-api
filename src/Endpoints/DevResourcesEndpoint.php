<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Endpoints;

use Turker\FigmaAPI\Responses\DevResources\CreateDevResourcesResponse;
use Turker\FigmaAPI\Responses\DevResources\DeleteDevResourceResponse;
use Turker\FigmaAPI\Responses\DevResources\DevResourcesResponse;
use Turker\FigmaAPI\Responses\DevResources\UpdateDevResourcesResponse;

/**
 * https://developers.figma.com/docs/rest-api/dev-resources-endpoints/
 */
final class DevResourcesEndpoint extends BaseEndpoint
{
    /**
     * @param string|array<string>|null $nodeIds
     */
    public function fetchDevResources(string $fileKey, string|array|null $nodeIds = null): DevResourcesResponse
    {
        $params = $this->filterParams([
            'node_ids' => $this->joinList($nodeIds),
        ]);
        $data   = $this->client->get('files/' . $fileKey . '/dev_resources', $params);
        return DevResourcesResponse::build($data);
    }

    /**
     * @param array<int, array<string, string>> $devResources
     */
    public function createDevResources(array $devResources): CreateDevResourcesResponse
    {
        $data = $this->client->post('dev_resources', ['dev_resources' => $devResources]);
        return CreateDevResourcesResponse::build($data);
    }

    /**
     * @param array<int, array<string, string>> $devResources
     */
    public function updateDevResources(array $devResources): UpdateDevResourcesResponse
    {
        $data = $this->client->put('dev_resources', ['dev_resources' => $devResources]);
        return UpdateDevResourcesResponse::build($data);
    }

    public function deleteDevResource(string $fileKey, string $devResourceId): DeleteDevResourceResponse
    {
        $data = $this->client->delete('files/' . $fileKey . '/dev_resources/' . $devResourceId);
        return DeleteDevResourceResponse::build($data);
    }
}
