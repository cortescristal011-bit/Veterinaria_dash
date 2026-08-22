<?php
require_once __DIR__ . '/datosproductos.php';

function escaparProducto($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$registros = $id > 0 ? datosProductos::consultarProductoCod($id) : [];
$producto = $registros[0] ?? null;
$mensajeAlerta = '';

if (!$producto) {
    header('Location: inventario.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_actualizar_producto'])) {
    $productoEditado = new datosProductos();
    $productoEditado->set_codproducto($id);
    $productoEditado->set_nombre_mascota(trim((string) ($_POST['nombre_mascota'] ?? '')));
    $productoEditado->set_costoproducto((float) ($_POST['costo'] ?? 0));
    $productoEditado->set_porc_ventapro((float) ($_POST['porc_venta'] ?? 0));
    $productoEditado->set_precio_ventapro((float) ($_POST['precio_venta'] ?? 0));
    $productoEditado->set_imagenpro($producto['Imagen'] ?? '');
    $fecha = trim((string) ($_POST['fecha'] ?? ''));
    $productoEditado->set_fechapro($fecha === '' ? null : $fecha);
    $productoEditado->set_stockpro((int) ($_POST['stock'] ?? 0));

    if ($productoEditado->get_nombre_mascota() === '' || $productoEditado->get_costoproducto() < 0 ||
        $productoEditado->get_porc_ventapro() < 0 || $productoEditado->get_precio_ventapro() < 0 ||
        $productoEditado->get_stockpro() < 0) {
        $mensajeAlerta = '<div class="alert alert-error">Completa los datos con valores válidos.</div>';
        $producto = [
            'nombre_mascota' => $productoEditado->get_nombre_mascota(),
            'costo' => $productoEditado->get_costoproducto(),
            'porc_venta' => $productoEditado->get_porc_ventapro(),
            'precio_venta' => $productoEditado->get_precio_ventapro(),
            'Imagen' => $productoEditado->get_imagenpro(),
            'Fecha' => $productoEditado->get_fechapro(),
            'stock' => $productoEditado->get_stockpro()
        ];
    } elseif ($productoEditado->actualizarProducto()) {
        header('Location: inventario.php');
        exit;
    } else {
        $mensajeAlerta = '<div class="alert alert-error">No fue posible actualizar el producto.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto | Veterinaria Crystal Cortes</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="w3.css">
    <style>
        .alert { padding: 16px; margin-bottom: 20px; border-radius: 14px; font-weight: 700; }
        .alert-error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand-wrap">
        <div class="brand-mark"><i class="fa fa-paw"></i></div>
        <div>
            <div class="brand-name">Veterinaria Crystal Cortes</div>
            <div class="brand-subtitle">Atención veterinaria integral</div>
        </div>
    </div>
    <nav class="main-nav" aria-label="Menú principal">
        <a href="index.php"><i class="fa fa-house"></i> Inicio</a>
        <a href="inventario.php"><i class="fa fa-boxes-stacked"></i> Inventario</a>
    </nav>
    <a href="inventario.php" class="nav-cta"><i class="fa fa-arrow-left"></i> Volver</a>
</header>

<main class="dashboard-shell">
    <?php echo $mensajeAlerta; ?>
    <section class="panel-grid single-panel">
        <article class="panel panel-form">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Inventario</span>
                    <h2>Editar producto</h2>
                </div>
                <span class="status-badge"><i class="fa fa-pen-to-square"></i> Modificación</span>
            </div>
            <form method="POST" class="form-shell">
                <div class="form-grid">
                    <div class="field full-width">
                        <label for="nombre_mascota">Nombre de la mascota</label>
                        <input id="nombre_mascota" class="custom-input" type="text" name="nombre_mascota" maxlength="100" value="<?php echo escaparProducto($producto['nombre_mascota']); ?>" required>
                    </div>
                    <div class="field">
                        <label for="costo">Costo</label>
                        <input id="costo" class="custom-input" type="number" name="costo" min="0" step="0.01" value="<?php echo escaparProducto($producto['costo']); ?>" required>
                    </div>
                    <div class="field">
                        <label for="porc_venta">Porcentaje de venta</label>
                        <input id="porc_venta" class="custom-input" type="number" name="porc_venta" min="0" step="0.01" value="<?php echo escaparProducto($producto['porc_venta']); ?>" required>
                    </div>
                    <div class="field">
                        <label for="precio_venta">Precio de venta</label>
                        <input id="precio_venta" class="custom-input" type="number" name="precio_venta" min="0" step="0.01" value="<?php echo escaparProducto($producto['precio_venta']); ?>" required>
                    </div>
                    <div class="field">
                        <label for="stock">Stock</label>
                        <input id="stock" class="custom-input" type="number" name="stock" min="0" step="1" value="<?php echo (int) $producto['stock']; ?>" required>
                    </div>
                    <div class="field">
                        <label for="fecha">Fecha</label>
                        <input id="fecha" class="custom-input" type="date" name="fecha" value="<?php echo escaparProducto($producto['Fecha'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-actions">
                    <a href="inventario.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Cancelar</a>
                    <button type="submit" name="btn_actualizar_producto" class="btn btn-primary"><i class="fa fa-save"></i> Actualizar producto</button>
                </div>
            </form>
        </article>
    </section>
</main>
</body>
</html>
