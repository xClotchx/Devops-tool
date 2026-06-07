<?php
// Enrutador principal de la aplicación

// Importamos el controlador
require_once "controllers/ScriptController.php";

$controller = new ScriptController();

// Evaluamos qué acción quiere realizar el usuario a través de la URL
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {
    case 'index':
        // Carga la lista de todos tus scripts guardados
        $controller->index();
        break;
        
    case 'create':
        // Carga el formulario para agregar un nuevo script
        require_once "views/create.php";
        break;
        
    case 'store':
        // Procesa los datos enviados desde el formulario y los guarda en MariaDB
        $controller->store();
        break;
        
    default:
        // Si la ruta no existe, volvemos al inicio
        $controller->index();
        break;
}