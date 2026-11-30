<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Turker\FigmaAPI\Endpoints\PaymentsEndpoint;
use Turker\FigmaAPI\FigmaClient;

$fc       = FigmaClient::factory()->getWithApiKey('my-personal-access-token');
$endpoint = new PaymentsEndpoint($fc);

$response = $endpoint->fetchPayments(
    pluginPaymentToken: 'token-from-figma-payments-api',
    pluginId: 'my-plugin-id'
);

$paymentInfo    = $response->meta;
$paymentStatus  = $paymentInfo?->paymentStatus;
$dateOfPurchase = $paymentInfo?->dateOfPurchase;
