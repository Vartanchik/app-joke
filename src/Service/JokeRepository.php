<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class JokeRepository implements JokeRepositoryInterface
{
    public function __construct(
        private readonly HttpClientInterface $ninjasApiClient
    ) {
    }

    public function getJoke(): string
    {
        $response = $this->ninjasApiClient->request('GET', 'jokes?limit=1');

        return $response->toArray()[0]['joke'];
    }
}
