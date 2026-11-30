<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\CommentsEndpoint;
use Turker\FigmaAPI\Responses\Comments\DeleteReactionsResponse;
use Turker\FigmaAPI\Responses\Comments\GetReactionsResponse;
use Turker\FigmaAPI\Responses\Comments\PostReactionsResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Tests\ResponseMockData;

final class ReactionsTest extends AbstractBaseTestCase
{
    public function testFetchReactions(): void
    {
        $this->successResponse(ResponseMockData::GET_REACTION);
        $response = new CommentsEndpoint($this->httpClient);
        $data     = $response->fetchReactions('fileKey', 'commentid');

        $this->assertInstanceOf(CommentsEndpoint::class, $response);
        $this->assertInstanceOf(GetReactionsResponse::class, $data);
        $this->assertIsArray($data->reactions);
        $this->assertEquals(':heart:', $data->reactions[0]->emoji);
        $this->assertEquals('created_at', $data->reactions[0]->createdAt);

        $this->assertNull($data->reactions[0]->user->email);
        $this->assertEquals('id', $data->reactions[0]->user->id);
        $this->assertEquals('handle', $data->reactions[0]->user->handle);
        $this->assertEquals('img_url', $data->reactions[0]->user->imgUrl);
    }

    public function testFetchReactionsWithPaginationCursor(): void
    {
        $json = '{"reactions":[{"emoji":":+1:","created_at":"2026-01-01","user":{"id":"u1","handle":"h1","img_url":"img"}}],"pagination":{"next_page":"next","prev_page":"prev"}}';
        $this->successResponse($json);
        $response = new CommentsEndpoint($this->httpClient);
        $data     = $response->fetchReactions('fileKey', 'commentid', 'cursor-1');

        $this->assertNotNull($data->pagination);
        $this->assertSame('next', $data->pagination->nextPage);
        $this->assertSame('prev', $data->pagination->prevPage);
        $this->assertSame('cursor=cursor-1', $this->mock->getLastRequest()?->getUri()->getQuery());
    }

    public function testStoreReaction(): void
    {
        $this->successResponse(ResponseMockData::POST_REACTION);
        $response = new CommentsEndpoint($this->httpClient);
        $data     = $response->storeReaction('file_key', 'message', 'emoji');

        $this->assertInstanceOf(CommentsEndpoint::class, $response);
        $this->assertInstanceOf(PostReactionsResponse::class, $data);
        $this->assertTrue($data->status);
    }

    public function testRemoveReaction(): void
    {
        $this->successResponse(ResponseMockData::DELETE_REACTION);
        $response = new CommentsEndpoint($this->httpClient);
        $data     = $response->removeReaction('file_key', 'comment_id', 'emoji');

        $this->assertInstanceOf(CommentsEndpoint::class, $response);
        $this->assertInstanceOf(DeleteReactionsResponse::class, $data);
        $this->assertTrue($data->status);
    }
}
