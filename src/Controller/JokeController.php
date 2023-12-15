<?php

namespace App\Controller;

use App\Service\JokeRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/joke', methods: ['GET'])]
final class JokeController extends AbstractController
{
    public function __construct(
        private readonly JokeRepositoryInterface $jokeRepository,
    ) {
    }
    public function __invoke(): JsonResponse
    {
        $joke = $this->jokeRepository->getJoke();

        return $this->json(['joke' => $joke]);
    }
}
