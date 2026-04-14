<?php

// index.php - point d'entree principal de l'application NESDA Recouvrement


// Supprimer tout buffer de sortie existant
if (ob_get_level()) {
    ob_end_clean();
}
ob_start();


// charger la configuration et les fonctions communes
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// démarrer la session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Charge un contrôleur et retourne une instance.
 *
 * @param string $controllerFile Nom du fichier dans CONTROLLER_PATH (ex: 'AuthController.php')
 * @param string $controllerClass Nom de la classe (ex: 'AuthController' ou '\AuthController')
 * @return object
 */
function controller(string $controllerFile, string $controllerClass)
{
    require_once CONTROLLER_PATH . $controllerFile;
    $fqcn = '\\' . ltrim($controllerClass, '\\');
    return new $fqcn();
}

// Définir la page d'accueil par défaut
$pageRaw = filter_input(INPUT_GET, 'page', FILTER_UNSAFE_RAW);
$page = is_string($pageRaw) ? trim($pageRaw) : 'accueil';
if ($page === '') {
    $page = 'accueil';
}
// Empêche les valeurs exotiques (ex: ../../, espaces, caractères spéciaux)
if (!preg_match('/^[a-z0-9-]+$/i', $page)) {
    $page = '404';
}

// --- TRAITER LE LOGOUT IMMÉDIATEMENT ---
if ($page === 'logout') {
    $controller = controller('AuthController.php', 'AuthController');
    $controller->logout(); // Utilisation de la méthode logout si elle existe, sinon garder le code existant
    exit();
}

// Pages publiques
$publicPages = ['accueil', 'login', 'auth', 'forgot-password', 'reset-password'];

// Vérifier l'authentification
if (!isset($_SESSION['user_id']) && !in_array($page, $publicPages)) {
    header('Location: index.php?page=login');
    exit();
}

// Routage
switch ($page) {
    case 'accueil':
        include VIEW_PATH . 'accueil.php';
        break;

    case 'login':
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?page=dashboard');
            exit();
        }
        include VIEW_PATH . 'auth/login.php';
        break;

    case 'auth':
        $controller = controller('AuthController.php', 'AuthController');
        $controller->loginPage();
        break;

    case 'forgot-password':
        include VIEW_PATH . 'auth/forgot-password.php';
        break;

    case 'reset-password':
        include VIEW_PATH . 'auth/reset-password.php';
        break;

    case 'dashboard':
        $controller = controller('DashboardController.php', 'DashboardController');
       
           if (isset($_GET['action']) && $_GET['action'] === 'search') {
        $controller->search();
    } else {
        $controller->index();
    }
   
        break;

    case 'search':
        $controller = controller('DashboardController.php', 'DashboardController');
        $controller->search();
        break;

    case 'promoteurs':
    case 'promoteurs-modern':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->index();
        break;

    case 'promoteur-create':
    case 'promoteur-edit':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->form();
        break;

    case 'promoteur-view':
    case 'promoteur-detail':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->view();
        break;

    case 'promoteur-search':
    case 'search-promoteurs':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->index();
        break;



    case 'promoteur-ajax-create-all':
    case 'promoteurs-ajax-create':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->ajaxCreateAllTables();
        break;

    case 'promoteur-ajax-import':
    case 'promoteurs-import':
    case 'promoteurs-import-ajax':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->ajaxImportData();
        break;
           
        
    case 'promoteurs-refresh':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->refresh();
        break;

    case 'promoteur-export':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->exportCSV();
        break;

    case 'promoteurs-statistiques':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->statistiques();
        break;

    case 'promoteurs-statistiques-export':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->exportStats();
        break;   


    case 'dossiers':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->index();
        break;

    case 'dossiers-modern':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->indexModern();
        break;

    case 'dossier-ajax-create':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->ajaxCreateTable();
        break;

    case 'dossiers-import':
        if (!checkCsrfToken($_GET['csrf_token'] ?? null)) {
            setFlashMessage('error', 'Token de sécurité invalide.');
            redirect('dossiers');
            return;
        }
        $controller = controller('DossierController.php', 'DossierController');
        $controller->import();
        break;

    case 'dossier-form':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->form();
        break;

    case 'dossier-view':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->view();
        break;



    case 'dossier-upload':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->uploadDocument();
        break;

    case 'dossier-delete-doc':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->deleteDocument();
        break;


    case 'dossier-ajax-create-all':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->ajaxCreateAllTables();
        break;
    
    case 'dossier-ajax-import':
        $controller = controller('DossierController.php', 'DossierController');
        $controller->ajaxImportData();
        break;



    case 'dossiers-statistiques':
        $controller = controller('DossierController.php', 'DossierController');
        
        $controller->statistiques();
        break;
    case 'dossiers-export-stats':
        $controller = controller('DossierController.php', 'DossierController');
        
        $controller->exportStats();
        break;    
        
    case 'import':
        $controller = controller('ImportController.php', 'ImportController');
        $controller->index();
        break;

    case 'import-process':
        $controller = controller('ImportController.php', 'ImportController');
        $controller->import();
        break;

    case 'portefeuille':
        $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
        $controller->index();
        break;

    case 'portefeuille-details':
        $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
        $controller->details();
        break;

    case 'portefeuille-init-tables':
        $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
        $controller->initTables();
        break;

    case 'portefeuille-ajax-create-table':
        $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
        $controller->ajaxCreateTable();
        break;

    case 'portefeuille-import-data':
        $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
        $controller->importData();
        break;

case 'portefeuille-export':
    $controller = controller('PortefeuilleController.php', 'PortefeuilleController');
    $controller->export();
    break;        

    case 'recouvrement':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->index();
        break;

    case 'recouvrement-import-ajax':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->importAjax();
        break;

    case 'Recouvrement-init-tables':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->initTables();
        break;    

    case 'recouvrement-ajax-create-table':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->ajaxCreateTable();
        break;
    case 'recouvrement-send-sms':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->sendRelanceSms();
        break;

    case 'recouvrement-send-email':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->sendRelanceEmail();
        break;

    case 'recouvrement-generate-lettre':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->generateRelanceLettre();
        break;

    case 'recouvrement-actions':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');


        $controller->actions();
        break;

    case 'recouvrement-create':
        $controller = controller('RecouvrementController.php', 'RecouvrementController');
        $controller->create();
        break;

    case 'contentieux':
        $controller = controller('ContentieuxController.php', 'ContentieuxController');
        $controller->index();
        break;

    case 'contentieux-gestion':
        $controller = controller('ContentieuxController.php', 'ContentieuxController');
        $controller->gestion();
        break;

    case 'contentieux-create':
        $controller = controller('ContentieuxController.php', 'ContentieuxController');
        $controller->create();
        break;

    case 'contentieux-update':
        $controller = controller('ContentieuxController.php', 'ContentieuxController');
        $controller->update();
        break;

    case 'reporting':
        $controller = controller('ReportingController.php', 'ReportingController');
        $controller->index();
        break;

    case 'reporting-charts':
        $controller = controller('ReportingController.php', 'ReportingController');
        $controller->graphiques();
        break;

    case 'reporting-export':
        $controller = controller('ReportingController.php', 'ReportingController');
        $controller->export();
        break;

    case 'rechelonnement':
        $controller = controller('RechelonnementController.php', 'RechelonnementController');
        $controller->index();
        break;

    case 'rechelonnement-process':
        $controller = controller('RechelonnementController.php', 'RechelonnementController');
        $controller->process();
        break;

    case 'users':
        $controller = controller('UserController.php', 'UserController');
        $controller->index();
        break;

    case 'user-create':
        $controller = controller('UserController.php', 'UserController');
        $controller->create();
        break;

    case 'user-update':
        $controller = controller('UserController.php', 'UserController');
        $controller->update();
        break;

    case 'alertes':
        $controller = controller('AlerteController.php', 'AlerteController');
        $controller->index();
        break;

    case 'alertes-mark-read':
        $controller = controller('AlerteController.php', 'AlerteController');
        $controller->ajaxMarkAsRead();
        break;

    case 'alertes-init-tables':
        $controller = controller('AlerteController.php', 'AlerteController');
        $controller->initTables();
        break;

    case 'alertes-ajax-create-table':
        $controller = controller('AlerteController.php', 'AlerteController');
        $controller->ajaxCreateTable();
        break;

    // --- Notifications ---
    case 'notifications':
        $controller = controller('NotificationController.php', 'NotificationController');
        $controller->index();
        break;

    case 'notifications-mark-read':
        $controller = controller('NotificationController.php', 'NotificationController');
        $controller->ajaxMarkAsRead();
        break;

    case 'notifications-init-tables':
        $controller = controller('NotificationController.php', 'NotificationController');
        $controller->initTables();
        break;

    case 'notifications-ajax-create-table':
        $controller = controller('NotificationController.php', 'NotificationController');
        $controller->ajaxCreateTable();
        break;

    // --- Paramètres ---
    case 'parametres':
        $controller = controller('ParametreController.php', 'ParametreController');
        $controller->index();
        break;

    case 'parametres-update':
        $controller = controller('ParametreController.php', 'ParametreController');
        $controller->update();
        break;

    case 'parametres-init-tables':
        $controller = controller('ParametreController.php', 'ParametreController');
        $controller->initTables();
        break;

    case 'parametres-ajax-create-table':
        $controller = controller('ParametreController.php', 'ParametreController');
        $controller->ajaxCreateTable();
        break;

    // --- Système ---
    case 'system-init-all':
        $controller = controller('SystemController.php', 'SystemController');
        $controller->initAll();
        break;

    case 'about':
        $controller = controller('SystemController.php', 'SystemController');
        $controller->about();
        break;

    case 'profile':
        $controller = controller('UserController.php', 'UserController');
        $controller->profile();
        break;

    case 'help':
        $controller = controller('HelpController.php', 'HelpController');
        $controller->index();
        break;

    case '403':
        // Page d'erreur 403 - Accès interdit
        http_response_code(403);
        include VIEW_PATH . 'errors/403.php';
        break;

    case '500':
        // Page d'erreur 500 - Erreur serveur
        http_response_code(500);
        include VIEW_PATH . 'errors/500.php';
        break;

    case 'promoteur-print':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->view();
        break;

    case 'promoteur-delete':
        $controller = controller('PromoteurController.php', 'PromoteurController');
        $controller->delete();
        break;

    default:
        http_response_code(404);
        include VIEW_PATH . 'errors/404.php';
        break;
}