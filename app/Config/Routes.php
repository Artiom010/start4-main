<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Frontend\Home::index');

$routes->get(ADM_CONTROLLER.'/', 'Backend\Auth::index');
$routes->get(ADM_CONTROLLER.'/login', 'Backend\Auth::login');
$routes->post(ADM_CONTROLLER.'/login', 'Backend\Auth::login');
$routes->get(ADM_CONTROLLER.'/logout', 'Backend\Auth::logout');

$routes->post(ADM_CONTROLLER.'/checkbox', 'Backend\Dashboard::checkbox');
$routes->post(ADM_CONTROLLER.'/col', 'Backend\Dashboard::col');

$routes->get(ADM_CONTROLLER.'/constants', 'Backend\Constants::index');
$routes->post(ADM_CONTROLLER.'/constants', 'Backend\Constants::index');

$routes->get(ADM_CONTROLLER.'/admin', 'Backend\Admin::index');
$routes->post(ADM_CONTROLLER.'/admin/put', 'Backend\Admin::put');
$routes->post(ADM_CONTROLLER.'/admin/order', 'Backend\Admin::order');
$routes->add(ADM_CONTROLLER.'/admin/item/(:num)', 'Backend\Admin::item/$1');
$routes->get(ADM_CONTROLLER.'/admin/delete/(:num)', 'Backend\Admin::delete/$1');

$routes->get(ADM_CONTROLLER.'/menu', 'Backend\Menu::index');
$routes->post(ADM_CONTROLLER.'/menu/put', 'Backend\Menu::put');
$routes->post(ADM_CONTROLLER.'/menu/order', 'Backend\Menu::order');
$routes->add(ADM_CONTROLLER.'/menu/item/(:num)', 'Backend\Menu::item/$1');
$routes->get(ADM_CONTROLLER.'/menu/delete/(:num)', 'Backend\Menu::delete/$1');


$routes->get(ADM_CONTROLLER.'/constants', 'Backend\Constants::index');
$routes->post(ADM_CONTROLLER.'/constants', 'Backend\Constants::index');