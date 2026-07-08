<?php
// RUTA EXACTA: public/index.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../app/controllers/ProductoController.php';
require_once __DIR__ . '/../app/controllers/ContactoController.php';

// EL TRUCO: Si Apache borra la URL, lo buscamos dentro del POST invisible
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : 'inicio');

$productoController = new ProductoController();
$contactoController = new ContactoController();

switch ($action) {
    case 'inicio':
        $productoController->home();
        break;
    case 'nosotros':
        $productoController->nosotros();
        break;
    case 'productos':
        $productoController->catalogo();
        break;
        
    // PROCESAMIENTO EXPLICITO DEL FORMULARIO DE CONTACTO
    case 'contacto-enviar':
        $contactoController->guardarMensaje();
        break;
        
    // ACCESO ADMINISTRATIVO
    case 'login':
        $productoController->login();
        break;
    case 'logout':
        $productoController->logout();
        break;

    // CARRITO DE COMPRAS
    case 'carrito-ver':
        $productoController->verCarrito();
        break;
    case 'carrito-agregar':
        $productoController->agregarAlCarrito();
        break;
    case 'carrito-eliminar':
        $productoController->eliminarDelCarrito();
        break;
    case 'carrito-pagar':
        $productoController->pagarCarrito();
        break;
        
    // CRUD ADMINISTRATIVO
    case 'admin-productos':
        $productoController->listarAdmin();
        break;
    case 'admin-crear':
        $productoController->crearProducto();
        break;
    case 'admin-editar':
        $productoController->editarProducto();
        break;
    case 'admin-eliminar':
        $productoController->eliminarProducto();
        break;
    default:
        header("Location: index.php?action=inicio");
        exit;
}