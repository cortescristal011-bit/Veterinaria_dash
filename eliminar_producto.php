<?php
require_once __DIR__ . '/datosproductos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $producto = new datosProductos();
    $producto->set_codproducto((int) $_POST['id']);
    $producto->eliminarproducto();
}

header('Location: inventario.php');
exit;
