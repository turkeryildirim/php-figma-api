<?php

declare(strict_types=1);

namespace Turker\FigmaAPI\Tests\Endpoints;

use Turker\FigmaAPI\Endpoints\PaymentsEndpoint;
use Turker\FigmaAPI\Exception\FigmaAPIException;
use Turker\FigmaAPI\Responses\Payments\PaymentsResponse;
use Turker\FigmaAPI\Tests\AbstractBaseTestCase;
use Turker\FigmaAPI\Types\Payment\PaymentInformationType;
use TypeError;

final class PaymentsTest extends AbstractBaseTestCase
{
    public function testFetchPaymentsHappyPath(): void
    {
        $json = '{"status":200,"error":false,"meta":{"user_id":"u1","resource_id":"r1","resource_type":"PLUGIN","payment_status":{"type":"PAID"},"date_of_purchase":"2026-01-01T00:00:00Z"}}';
        $this->successResponse($json);

        $endpoint = new PaymentsEndpoint($this->httpClient);
        $res      = $endpoint->fetchPayments('tok-1', 'u1', null, 'r1');

        $this->assertInstanceOf(PaymentsResponse::class, $res);
        $this->assertSame('/v1/payments', $this->mock->getLastRequest()?->getUri()->getPath());
        $this->assertSame('plugin_payment_token=tok-1&user_id=u1&plugin_id=r1', $this->mock->getLastRequest()?->getUri()->getQuery());
        $this->assertSame(200, $res->status);
        $this->assertFalse($res->error);
        $this->assertInstanceOf(PaymentInformationType::class, $res->meta);
        $this->assertSame('PAID', $res->meta->paymentStatus);
        $this->assertSame('PLUGIN', $res->meta->resourceType);
    }

    public function testSadPathsEmptyAndException(): void
    {
        $empty = PaymentsResponse::build([]);
        $this->assertNull($empty->meta);

        $noStatus = new PaymentInformationType(['user_id' => 'u1']);
        $this->assertNull($noStatus->paymentStatus);

        $this->errorResponse();
        $this->expectException(FigmaAPIException::class);
        (new PaymentsEndpoint($this->httpClient))->fetchPayments();
    }

    public function testInvalidPaymentStatusThrowsTypeError(): void
    {
        $this->expectException(TypeError::class);
        new PaymentInformationType(['payment_status' => 'PAID']);
    }
}
