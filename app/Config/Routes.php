<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Visiteur
$routes->get('voirlesplantes/(:alphanum)', 'Visiteur::voirLesPlantes/$1');
$routes->get('voirlesplantes', 'Visiteur::voirLesPlantes');
$routes->get('voirlesregions/(:alphanum)', 'Visiteur::voirLesRegions/$1');
$routes->get('voirlesregions', 'Visiteur::voirLesRegions');
$routes->match(['get', 'post'],'seconnecter', 'Visiteur::seConnecter');
$routes->match(['get', 'post'],'sedeconnecter', 'Visiteur::seDeconnecter');

//Administrateur
$routes->match(['get', 'post'], 'ajouterplante', 'Administrateur::ajouterPlante', ["filter"=> "filtreadmin"]);