<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// AUTHENTIFICATION & ACCÈS GÉNÉRAL
// ==========================================
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login/attempt', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');
$routes->get('dashboard', 'DashboardController::index');

$routes->get('changer-mot-de-passe-initial', 'FirstLoginController::index');
$routes->post('changer-mot-de-passe-initial/update', 'FirstLoginController::update');
$routes->get('audit-logs', 'AuditLogController::index');
$routes->get('parametres', 'ParametreController::index');
$routes->post('parametres/update', 'ParametreController::update');


// ==========================================
// GESTION DES UTILISATEURS (Admin global)
// ==========================================
$routes->get('utilisateurs', 'UserController::index');
$routes->get('utilisateurs/create', 'UserController::create');
$routes->post('utilisateurs/store', 'UserController::store');
$routes->get('utilisateurs/toggle/(:any)', 'UserController::toggleStatus/$1');
$routes->get('utilisateurs/edit/(:any)', 'UserController::edit/$1');
$routes->post('utilisateurs/update/(:any)', 'UserController::update/$1');


// ==========================================
// GESTION DES CENTRES (Admin global)
// ==========================================
$routes->get('centres', 'CentreController::index');
$routes->get('centres/create', 'CentreController::create');
$routes->post('centres/store', 'CentreController::store');
$routes->get('centres/toggle/(:any)', 'CentreController::toggleStatus/$1');
$routes->get('centres/edit/(:any)', 'CentreController::edit/$1');
$routes->post('centres/update/(:any)', 'CentreController::update/$1');


// ==========================================
// GESTIONNAIRE CENTRAL (Unifié sous le préfixe 'gestionnaire/')
// ==========================================
$routes->group('gestionnaire', function($routes) {
    $routes->get('dashboard', 'CentralDashboardController::index');
    $routes->get('centres', 'CentralCentreController::index');
    $routes->get('centres/(:any)', 'CentralCentreController::show/$1');
    $routes->get('eleves/dossier/(:segment)', 'CentralCentreController::showEleve/$1');

    // Module Formateurs
    $routes->get('formateurs', 'CentralFormateurController::index');
    $routes->get('formateurs/create', 'CentralFormateurController::create');
    $routes->post('formateurs/store', 'CentralFormateurController::store');
    $routes->post('formateurs/toggle/(:segment)', 'CentralFormateurController::toggleStatus/$1');

    // Profil Gestionnaire Central
    $routes->get('profile', 'CentralProfileController::index');
    $routes->post('profile/update', 'CentralProfileController::update');

    // Gestion des comptes Gestionnaires de Centre
    $routes->get('utilisateurs', 'CentralUtilisateurController::index');
    $routes->get('utilisateurs/create', 'CentralUtilisateurController::create');
    $routes->post('utilisateurs/store', 'CentralUtilisateurController::store');
    $routes->get('utilisateurs/toggle/(:any)', 'CentralUtilisateurController::toggleStatus/$1');
});


// ==========================================
// MÉTADONNÉES (Réservé à l'Admin)
// ==========================================
$routes->get('admin/profile', 'AdminProfileController::index');
$routes->post('admin/profile/update', 'AdminProfileController::update');
$routes->get('admin/referentiel', 'Admin\ReferentielController::index');

// 1. Directions
$routes->get('admin/directions', 'Admin\DirectionController::index');
$routes->get('admin/directions/toggle/(:segment)', 'Admin\DirectionController::toggleStatus/$1');

// 2. Centres Régionaux
$routes->get('admin/centres', 'Admin\CentreController::index');
$routes->get('admin/centres/toggle/(:segment)', 'Admin\CentreController::toggleStatus/$1');
$routes->post('admin/centres/update-sections/(:segment)', 'Admin\CentreController::updateSections/$1');

// 3. Sections de formation
$routes->get('admin/sections', 'Admin\SectionController::index');
$routes->get('admin/sections/toggle/(:segment)', 'Admin\SectionController::toggleStatus/$1');

// 4. Unité d'Enseignement & Éléments Constitutifs
$routes->get('admin/ues', 'Admin\UeEcController::index');
$routes->get('admin/ues/toggle/(:segment)', 'Admin\UeEcController::toggleStatus/$1');
$routes->get('admin/ues-ecs', 'Admin\UeEcController::index');
$routes->get('admin/ues-ecs/toggle/(:segment)', 'Admin\UeEcController::toggleStatus/$1');


// ==========================================
// ESPACE GESTIONNAIRE DE CENTRE (routes en 'centre/')
// ==========================================
$routes->get('centre/profile', 'GestionnaireCentre\ProfilController::index');
$routes->post('centre/profile/update', 'GestionnaireCentre\ProfilController::update');
$routes->get('centre/dashboard', 'GestionnaireCentre\DashboardCentreController::index');

// Responsables
$routes->get('centre/responsables', 'GestionnaireCentre\ResponsableController::index');
$routes->get('centre/responsables/create', 'GestionnaireCentre\ResponsableController::create');
$routes->post('centre/responsables/store', 'GestionnaireCentre\ResponsableController::store');
$routes->get('centre/responsables/toggle/(:any)', 'GestionnaireCentre\ResponsableController::toggleStatus/$1');
$routes->get('centre/responsables/delete/(:any)', 'GestionnaireCentre\ResponsableController::delete/$1');

// Formateurs de centre
$routes->get('centre/formateurs', 'GestionnaireCentre\FormateurCentreController::index');
$routes->get('gestionnaire/formateurs/edit/(:segment)', 'CentralFormateurController::edit/$1');
$routes->post('gestionnaire/formateurs/update/(:segment)', 'CentralFormateurController::update/$1');

// Élèves
$routes->get('centre/eleves', 'GestionnaireCentre\EleveCentreController::index');
$routes->get('centre/eleves/create', 'GestionnaireCentre\EleveCentreController::create');
$routes->post('centre/eleves/store', 'GestionnaireCentre\EleveCentreController::store');
$routes->get('centre/eleves/edit/(:any)', 'GestionnaireCentre\EleveCentreController::edit/$1');
$routes->post('centre/eleves/update/(:any)', 'GestionnaireCentre\EleveCentreController::update/$1');
$routes->get('centre/eleves/toggle/(:any)', 'GestionnaireCentre\EleveCentreController::toggleStatus/$1');
$routes->get('centre/eleves/delete/(:any)', 'GestionnaireCentre\EleveCentreController::delete/$1');

// Classes
$routes->get('centre/classes', 'GestionnaireCentre\ClasseController::index');
$routes->get('centre/classes/create', 'GestionnaireCentre\ClasseController::create');
$routes->post('centre/classes/store', 'GestionnaireCentre\ClasseController::store');
$routes->get('centre/classes/edit/(:any)', 'GestionnaireCentre\ClasseController::edit/$1');
$routes->post('centre/classes/update/(:any)', 'GestionnaireCentre\ClasseController::update/$1');
$routes->get('centre/classes/eleves/(:any)', 'GestionnaireCentre\ClasseController::eleves/$1');

// Séances & Emploi du temps
$routes->get('centre/seances', 'GestionnaireCentre\SeanceController::index');
$routes->get('centre/seances/create', 'GestionnaireCentre\SeanceController::create');
$routes->post('centre/seances/store', 'GestionnaireCentre\SeanceController::store');
$routes->get('centre/seances/edit/(:num)', 'GestionnaireCentre\SeanceController::edit/$1');
$routes->post('centre/seances/update/(:num)', 'GestionnaireCentre\SeanceController::update/$1');
$routes->get('centre/seances/delete/(:num)', 'GestionnaireCentre\SeanceController::delete/$1');
$routes->get('centre/seances/ecs-by-classe/(:any)', 'GestionnaireCentre\SeanceController::ecsByClasse/$1');
$routes->get('centre/seances/export-pdf', 'GestionnaireCentre\SeanceController::exportPdf');

// Notes
$routes->get('centre/notes', 'GestionnaireCentre\NoteCentreController::index');
$routes->get('centre/notes/create', 'GestionnaireCentre\NoteCentreController::create');
$routes->post('centre/notes/store', 'GestionnaireCentre\NoteCentreController::store');
$routes->get('centre/notes/edit/(:any)/(:any)', 'GestionnaireCentre\NoteCentreController::edit/$1/$2');
$routes->post('centre/notes/update/(:any)/(:any)', 'GestionnaireCentre\NoteCentreController::update/$1/$2');
$routes->get('centre/notes/delete/(:any)/(:any)', 'GestionnaireCentre\NoteCentreController::delete/$1/$2');
$routes->get('centre/notes/admis', 'GestionnaireCentre\NoteCentreController::admis');
$routes->post('centre/notes/save-grid', 'GestionnaireCentre\NoteCentreController::saveGrid');
$routes->get('centre/eleves/notes/(:any)', 'GestionnaireCentre\EleveCentreController::notes/$1');
$routes->get('centre/eleves/notes/(:any)/pdf', 'GestionnaireCentre\EleveCentreController::pdf/$1');

// ==========================================
// ESPACE RESPONSABLE DE CENTRE (routes en 'responsable/')
// ==========================================
$routes->group('responsable', function($routes) {
    $routes->get('dashboard', 'Centre\DashboardController::index');

    // Formateurs (consultation)
    $routes->get('formateurs', 'Centre\FormateursController::index');

    // Élèves-Maîtres
    $routes->get('eleves', 'Centre\ElevesController::index');
    $routes->get('eleves/create', 'Centre\ElevesController::create');
    $routes->post('eleves/store', 'Centre\ElevesController::store');
    $routes->get('eleves/edit/(:any)', 'Centre\ElevesController::edit/$1');
    $routes->post('eleves/update/(:any)', 'Centre\ElevesController::update/$1');
    $routes->get('eleves/toggle/(:any)', 'Centre\ElevesController::toggleStatus/$1');
    $routes->get('eleves/delete/(:any)', 'Centre\ElevesController::delete/$1');

    // Notes & Admis
    $routes->get('notes', 'Centre\NoteCentreController::index');
    $routes->post('notes/save-grid', 'Centre\NoteCentreController::saveGrid');
    $routes->get('notes/create', 'Centre\NoteCentreController::create');
    $routes->post('notes/store', 'Centre\NoteCentreController::store');
    $routes->get('notes/edit/(:any)/(:any)', 'Centre\NoteCentreController::edit/$1/$2');
    $routes->post('notes/update/(:any)/(:any)', 'Centre\NoteCentreController::update/$1/$2');
    $routes->get('notes/delete/(:any)/(:any)', 'Centre\NoteCentreController::delete/$1/$2');
    $routes->get('notes/admis', 'Centre\NoteCentreController::admis');

    // Profil Responsable
    $routes->get('profile', 'Centre\ProfilController::index');
    $routes->post('profile/update', 'Centre\ProfilController::update');

    // Délivrance de certificats
    $routes->get('certificats', 'Centre\CertificatController::index');
    $routes->post('certificats/delivrer', 'Centre\CertificatController::delivrer');
    $routes->post('certificats/delivrer-lot', 'Centre\CertificatController::delivrerLot');
});