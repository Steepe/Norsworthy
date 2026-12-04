<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Public site: every page is a CMS page drawn from its blocks (slug "home" is the home page).
$routes->get('/', 'Home::index');
$routes->get('services/(:segment)', 'Site::service/$1');
$routes->get('projects/(:segment)', 'Site::project/$1');
$routes->get('news/(:segment)', 'Site::article/$1');
$routes->post('contact', 'Site::sendContact');
$routes->set404Override('App\Controllers\Site::notFound');

$routes->group('admin', static function ($routes) {
    $routes->get('login', 'Admin\\AuthController::login');
    $routes->post('login', 'Admin\\AuthController::attempt');
    $routes->get('invitation/(:segment)', 'Admin\\InvitationController::show/$1');
    $routes->post('invitation/(:segment)', 'Admin\\InvitationController::accept/$1');
    $routes->post('logout', 'Admin\\AuthController::logout', ['filter' => 'auth']);
    $routes->get('/', 'Admin\\DashboardController::index', ['filter' => 'auth']);

    $routes->get('pages', 'Admin\\PagesController::index', ['filter' => 'auth']);
    $routes->get('pages/new', 'Admin\\PagesController::form', ['filter' => 'auth']);
    $routes->get('pages/(:num)/edit', 'Admin\\PagesController::form/$1', ['filter' => 'auth']);
    $routes->post('pages/save', 'Admin\\PagesController::save', ['filter' => 'auth']);
    $routes->post('pages/(:num)/delete', 'Admin\\PagesController::delete/$1', ['filter' => 'auth']);

    $routes->get('content', 'Admin\\ContentController::index', ['filter' => 'auth']);
    $routes->get('content/new', 'Admin\\ContentController::form', ['filter' => 'auth']);
    $routes->get('content/(:num)/edit', 'Admin\\ContentController::form/$1', ['filter' => 'auth']);
    $routes->post('content/save', 'Admin\\ContentController::save', ['filter' => 'auth']);
    $routes->post('content/(:num)/delete', 'Admin\\ContentController::delete/$1', ['filter' => 'auth']);

    $routes->get('settings', 'Admin\\SettingsController::index', ['filter' => 'auth']);
    $routes->get('settings/(:segment)', 'Admin\\SettingsController::index/$1', ['filter' => 'auth']);
    $routes->post('settings/(:segment)', 'Admin\\SettingsController::save/$1', ['filter' => 'auth']);
    $routes->get('navigation', 'Admin\\NavigationController::index', ['filter' => 'auth']);
    $routes->post('navigation', 'Admin\\NavigationController::save', ['filter' => 'auth']);

    $routes->get('media', 'Admin\\MediaController::index', ['filter' => 'auth']);
    $routes->post('media', 'Admin\\MediaController::upload', ['filter' => 'auth']);
    $routes->post('media/(:num)/delete', 'Admin\\MediaController::delete/$1', ['filter' => 'auth']);

    $routes->get('inquiries', 'Admin\\InquiriesController::index', ['filter' => 'auth']);
    $routes->post('inquiries/(:num)/status', 'Admin\\InquiriesController::status/$1', ['filter' => 'auth']);
    $routes->get('profile', 'Admin\\ProfileController::edit', ['filter' => 'auth']);
    $routes->post('profile/password', 'Admin\\ProfileController::password', ['filter' => 'auth']);
    $routes->get('team', 'Admin\\TeamController::index', ['filter' => 'auth:super_admin']);
    $routes->post('team/create', 'Admin\\TeamController::create', ['filter' => 'auth:super_admin']);
    $routes->post('team/(:num)/role', 'Admin\\TeamController::role/$1', ['filter' => 'auth:super_admin']);
    $routes->post('team/(:num)/remove', 'Admin\\TeamController::remove/$1', ['filter' => 'auth:super_admin']);
});

// Every other address is a CMS page at its slug (about, services, projects, partnerships, news, contact, …).
$routes->get('(:segment)', 'Site::page/$1');
