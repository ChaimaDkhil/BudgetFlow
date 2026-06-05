<?php
// ============================================================
// Configuration de la base de données
// ============================================================
define('DB_HOST', 'sql102.infinityfree.com');

define('DB_NAME', 'if0_42104887_budgetflow');

define('DB_USER', 'if0_42104887');

define('DB_PASS', 'Chaima01102024'); 

define('DB_CHARSET', 'utf8mb4');

// URL de base
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script   = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$base     = str_replace('\\', '/', dirname($script));
if ($base === '/') $base = '';
define('BASE_URL', $protocol . '://' . $host . $base);

// Chemin racine
define('ROOT_PATH', dirname(__DIR__));

// Timezone
date_default_timezone_set('Africa/Casablanca');