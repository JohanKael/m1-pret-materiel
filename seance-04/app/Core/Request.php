<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(): string
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}