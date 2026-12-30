<?php

if (!defined('RACINE')) {
    define('RACINE', dirname(__DIR__));
}

if (!defined('DB_FILE')) {
    define(
        'DB_FILE',
        getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite'
    );
}

define('NOM_APPLICATION', 'Gestion des équipements');
