<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/joke', methods: ['GET'])]
final class JokeController extends AbstractController
{
    public function __invoke(): JsonResponse
    {
        $randomJoke = 'Новий рандомний текст';

        return $this->json(['joke' => $randomJoke]);
    }
}
