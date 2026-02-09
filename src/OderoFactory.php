<?php

namespace Aftandilmmd\OderoPayment;

use Aftandilmmd\OderoPayment\Contracts\OderoServiceInterface;
use Aftandilmmd\OderoPayment\Services\OderoService;
use Aftandilmmd\OderoPayment\Services\SignatureGenerator;
use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;

class OderoFactory
{
    /**
     * Create a new OderoService instance.
     *
     * @param  array{
     *     api_key: string,
     *     secret_key: string,
     *     sandbox?: bool,
     *     region?: string,
     *     base_urls?: array<string, array{sandbox: string, live: string}>,
     *     auth_version?: string,
     *     timeout?: int,
     *     retry?: array{times?: int, sleep?: int},
     *     logging?: array{enabled?: bool},
     * }  $config
     */
    public static function create(
        array $config,
        ?Client $client = null,
        ?LoggerInterface $logger = null,
    ): OderoServiceInterface {
        $config = array_merge([
            'sandbox' => true,
            'region' => 'az',
            'auth_version' => 'V1',
            'timeout' => 30,
            'retry' => ['times' => 3, 'sleep' => 100],
            'logging' => ['enabled' => false],
            'base_urls' => [
                'tr' => [
                    'sandbox' => 'https://sandbox-api-gateway.oderopay.com.tr',
                    'live' => 'https://api-gateway.oderopay.com.tr',
                ],
                'az' => [
                    'sandbox' => 'https://sbx-api-gateway.odero.az',
                    'live' => 'https://api-gateway.odero.az',
                ],
            ],
        ], $config);

        $signatureGenerator = new SignatureGenerator(
            $config['api_key'],
            $config['secret_key'],
        );

        return new OderoService($config, $signatureGenerator, $client, $logger);
    }
}
