<?php

namespace App\Http\Interfaces;

use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;

interface KinopoiskApiServiceInterface
{
    public function getImage(string $movieName): ?string;

    public function storeAndGetPath(string $image): string;
}
