<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route(path: '/joke', methods: ['GET'])]
final class JokeController extends AbstractController
{
    public function __construct(
        private readonly HttpClientInterface $client,
    ) {
    }
    public function __invoke(): JsonResponse
    {
        $response = $this->client->request(
            'GET',
            'https://api.api-ninjas.com/v1/jokes?limit=1',
            [
                'headers' => [
                    'X-Api-Key' => $this->getParameter('ninja_key')
                ]
            ]
        );

        $randomJoke = json_decode($response->getContent(), true)[0];

        return $this->json($randomJoke);
    }
}
