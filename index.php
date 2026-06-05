<?php
/**
 * Point d'entrée unique - Routeur frontal
 */

// Si on utilise le serveur interne de PHP (php -S), on sert les fichiers statiques s'ils existent
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($path !== '/' && file_exists(__DIR__ . $path) && is_file(__DIR__ . $path)) {
        return false;
    }
}

session_start();

require_once __DIR__ . '/config/database.php';

// Core
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Router.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Auth.php';

// Models
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Category.php';
require_once ROOT_PATH . '/models/Budget.php';
require_once ROOT_PATH . '/models/BudgetMember.php';
require_once ROOT_PATH . '/models/Transaction.php';
require_once ROOT_PATH . '/models/Notification.php';

// Controllers
require_once ROOT_PATH . '/controllers/AuthController.php';
require_once ROOT_PATH . '/controllers/DashboardController.php';
require_once ROOT_PATH . '/controllers/TransactionController.php';
require_once ROOT_PATH . '/controllers/BudgetController.php';
require_once ROOT_PATH . '/controllers/CategoryController.php';
require_once ROOT_PATH . '/controllers/ProfileController.php';
require_once ROOT_PATH . '/controllers/AdminController.php';
require_once ROOT_PATH . '/controllers/NotificationController.php';

$router = new Router();

// ── Routes publiques ──────────────────────────────────────────
$router->get('/',          'AuthController@loginForm');
$router->get('/login',     'AuthController@loginForm');
$router->post('/login',    'AuthController@login');
$router->get('/register',  'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout',    'AuthController@logout');

// ── Tableau de bord ───────────────────────────────────────────
$router->get('/dashboard', 'DashboardController@index');

// ── Transactions ──────────────────────────────────────────────
$router->get( '/transactions',        'TransactionController@index');
$router->get( '/transactions/export', 'TransactionController@export');
$router->get( '/transactions/create', 'TransactionController@createForm');
$router->post('/transactions/create', 'TransactionController@create');
$router->get( '/transactions/edit',   'TransactionController@editForm');
$router->post('/transactions/edit',   'TransactionController@edit');
$router->post('/transactions/delete', 'TransactionController@delete');

// ── Budgets ───────────────────────────────────────────────────
$router->get( '/budgets',              'BudgetController@index');
$router->get( '/budgets/create',       'BudgetController@createForm');
$router->post('/budgets/create',       'BudgetController@create');
$router->get( '/budgets/show',         'BudgetController@show');
$router->get( '/budgets/edit',         'BudgetController@editForm');
$router->post('/budgets/edit',         'BudgetController@edit');
$router->post('/budgets/delete',       'BudgetController@delete');
$router->post('/budgets/invite',       'BudgetController@invite');
$router->post('/budgets/leave',        'BudgetController@leave');
$router->post('/budgets/accept-invite', 'BudgetController@acceptInvite');
$router->post('/budgets/refuse-invite', 'BudgetController@refuseInvite');
$router->post('/budgets/remove-member', 'BudgetController@removeMember');
$router->get('/budgets/remove-member',  'BudgetController@removeMember');

// ── Catégories ────────────────────────────────────────────────
$router->get( '/categories',        'CategoryController@index');
$router->post('/categories/create', 'CategoryController@create');
$router->post('/categories/edit',   'CategoryController@edit');
$router->post('/categories/delete', 'CategoryController@delete');

// ── Profil ────────────────────────────────────────────────────
$router->get( '/profile',          'ProfileController@index');
$router->post('/profile/update',   'ProfileController@update');
$router->post('/profile/avatar',   'ProfileController@uploadAvatar');
$router->post('/profile/password', 'ProfileController@changePassword');
$router->post('/profile/delete',   'ProfileController@requestDelete');

// ── Administration ────────────────────────────────────────────
$router->get( '/admin',            'AdminController@index');
$router->post('/admin/activate',   'AdminController@activate');
$router->post('/admin/suspend',    'AdminController@suspend');
$router->post('/admin/delete',     'AdminController@delete');
$router->post('/admin/role',       'AdminController@changeRole');
$router->get( '/admin/users',      'AdminController@users');
$router->post('/admin/users/add',  'AdminController@addUser');

// ── Notifications ─────────────────────────────────────────────
$router->get( '/notifications',          'NotificationController@index');
$router->get( '/api/notifications',      'NotificationController@api');
$router->post('/notifications/read',     'NotificationController@markRead');
$router->post('/notifications/read-all', 'NotificationController@markAllRead');

// ── API JSON (AJAX) ───────────────────────────────────────────
$router->get('/api/chart-data',    'DashboardController@apiChartData');
$router->get('/api/budget-status', 'BudgetController@apiStatus');

$router->dispatch();
