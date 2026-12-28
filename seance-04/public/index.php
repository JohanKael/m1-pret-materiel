<?php

require_once __DIR__ . '/../src/config.php';

session_start();

require_once RACINE . '/src/db.php';
require_once RACINE . '/src/helpers.php';
require_once RACINE . '/src/actions.php';
require_once RACINE . '/src/router.php';

$methode = $_SERVER['REQUEST_METHOD'];
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$routes = require RACINE . '/src/routes.php';

repartir($methode, $chemin, $routes);