<?php
// File : config.php

// Base de donnees
if (!defined('DB_HOST'))    define('DB_HOST',    'localhost');
if (!defined('DB_NAME'))    define('DB_NAME',    'memoires_db');
if (!defined('DB_USER'))    define('DB_USER',    'root');
if (!defined('DB_PASS'))    define('DB_PASS',    '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Application
if (!defined('APP_NAME')) define('APP_NAME', 'Plateforme Memoires');
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__));

// BASE_URL dynamique pour un déploiement en racine ou en sous-dossier.
if (!defined('BASE_URL')) {
    if (php_sapi_name() !== 'cli' && isset($_SERVER['HTTP_HOST'])) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') == 443 ? 'https' : 'http';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        if ($scriptDir === '/' || $scriptDir === '\\') {
            $scriptDir = '';
        }
        define('BASE_URL', $scheme . '://' . $_SERVER['HTTP_HOST'] . $scriptDir);
    } else {
        define('BASE_URL', 'http://localhost');
    }
}

// Stockage PDF (hors public)
if (!defined('STORAGE_PATH')) define('STORAGE_PATH', ROOT_PATH . '/storage/memoires/');

// Upload
if (!defined('MAX_UPLOAD_SIZE')) define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10 Mo
if (!defined('ALLOWED_MIME'))    define('ALLOWED_MIME',    'application/pdf');
