<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('artistas','ArtistasController::index');

//Agregar
$routes->post('agregar_artista','ArtistasController::agregarArtista');

//Eliminar
$routes->get('eliminar_artista/(:num)','ArtistasController::eliminarArtista/$1');

//Buscar
$routes->get('buscar_artista/(:num)','ArtistasController::buscarArtista/$1');

//Modificar
$routes->post('modificar_artista', 'ArtistasController::modificarArtista');