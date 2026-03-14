<?php
/**
 * Configuración específica para producción
 */

// Entorno
define('ENVIRONMENT', 'production');

// Base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliot3_biblioteca_nueva');
define('DB_USER', 'bibliot3');
define('DB_PASS', '^j9M*NlU*R]Cy])3');

// URL base del sitio
define('BASE_URL', 'https://bibliotecba.com');

// Configuración de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

// Configuración de errores
ini_set('display_errors', 0);
ini_set('error_reporting', E_ALL & ~E_DEPRECATED & ~E_STRICT);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Zona horaria
date_default_timezone_set('America/La_Paz');

// Límite de memoria
ini_set('memory_limit', '256M');

// Tiempo máximo de ejecución
ini_set('max_execution_time', 300);

// Configuración de subida de archivos
ini_set('upload_max_filesize', '10M');
ini_set('post_max_size', '10M');
ini_set('max_file_uploads', 20);

// CORS (si es necesario)
header('Access-Control-Allow-Origin: https://bibliotecba.com');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Headers de seguridad
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

?>
