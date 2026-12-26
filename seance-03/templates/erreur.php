<?php

function erreur(int $code, string $message): void
{
    http_response_code($code);
    echo $message;
}