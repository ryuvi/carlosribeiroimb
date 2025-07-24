<?php

// ENV
define('ENV', 'dev');

// DATABASE
define('DB_HOST', ENV === 'dev' ? 'db' : 'localhost');
define('DB_NAME', ENV === 'dev' ? 'carlosribeiroimb' : 'carlosri_carlosribeiroimb');
define('DB_USER', ENV === 'dev' ? 'root' : 'carlosri_main');
define('DB_PASS', ENV === 'dev' ? 'root' : 'carlosi%#123');
define('DB_CHARSET', 'utf8mb4');

// PROJECT
define('SITE_NAME', 'Carlos Ribeiro - Negócios Imobiliários');
define('BASE_URL', '');
define('SITE_LOGO', '/public/assets/img/logo.webp');
define('OG_IMAGE', BASE_URL . SITE_LOGO);

define('PRIMARY_COLOR', '#0c3827');
define('FONT_PRIMARY', '#001d12');
define('SECONDARY_COLOR', '#d5ab65');
define('FONT_SECONDARY', '#fff4e0' );

// Configs
date_default_timezone_set('America/Sao_Paulo');

// mb_internal_encoding("UTF-8");
// mb_http_output("UTF-8");
// mb_regex_encoding("UTF-8");

setlocale(LC_ALL, 'pt_BR.UTF-8');

ini_set('default_charset', 'UTF-8');

