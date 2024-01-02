<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class JokeRepository implements JokeRepositoryInterface
{
    public function __construct(
        private readonly HttpClientInterface $ninjasApiClient,
        private readonly LoggerInterface $logger
    ) {
    }

    public function getJoke(): string
    {
        $response = $this->ninjasApiClient->request('GET', 'jokes?limit=1');
        $this->logger->error('some info');
        return $response->toArray()[0]['joke'];
    }
}
