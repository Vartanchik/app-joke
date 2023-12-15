<?php

namespace App\Service;

interface JokeRepositoryInterface
{
    public function getJoke(): string;
}
