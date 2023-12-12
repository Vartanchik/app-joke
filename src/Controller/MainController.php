<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/')]
final class MainController extends AbstractController
{
    public function __invoke()
    {
        return $this->render('main.html.twig', [
            'joke' => 'My Title'
        ]);
    }
}