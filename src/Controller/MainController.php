<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/')]
final class MainController
{
    public function __invoke()
    {
        return new Response('Yes!');
    }
}