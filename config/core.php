<?php

require_once(__DIR__ . '/config.php');

header('Content-Type: text/html; charset=utf-8');

if (ENV === 'dev') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
}

