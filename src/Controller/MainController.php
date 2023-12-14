<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/')]
final class MainController extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('main.html.twig', [
            'joke' => 'Here will be a joke =)'
        ]);
    }
}
