<?php

use Dotenv\Dotenv;

require __DIR__ . "/../../vendor/autoload.php";

// Buat Ngeload ENV
$dotenv = Dotenv::createImmutable(dirname(dirname(__DIR__)));
$dotenv->safeLoad();

session_start();

// Helper auth & CSRF
require __DIR__ . "/auth.php";

// Ngambil Router
require __DIR__ . "/router.php";
