<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('ctverec', 'Home::ctverec');
$routes->get('obdelnik', 'Home::obdelnik');
$routes->get('kruh', 'Home::kruh');
$routes->get('lichobeznik', 'Home::lichobeznik');
$routes->get('rovnobeznik', 'Home::rovnobeznik');
$routes->get('kosoctverec', 'Home::kosoctverec');
$routes->get('pravidelnyMnohouhelnik', 'Home::pravidelnyMnohouhelnik');
$routes->get('krychle', 'Home::krychle');
$routes->get('obdelnikovyRovnobeznosten', 'Home::obdelnikovyRovnobeznosten');
$routes->get('valec', 'Home::valec');
$routes->get('kuzel', 'Home::kuzel');
$routes->get('koule', 'Home::koule');
$routes->get('jehlan', 'Home::jehlan');
$routes->get('hranol', 'Home::hranol');