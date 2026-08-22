<?php
require_once __DIR__ . '/datosproductos.php';

function limpiarProducto($valor)
{
    return htmlspecialchars(trim((string) $valor), ENT_QUOTES, 'UTF-8');
}

$mensajeAlerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_guardar_producto'])) {
    $producto = new datosProductos();
    $producto->set_nombre_mascota(limpiarProducto($_POST['nombre_mascota'] ?? ''));
    $producto->set_costoproducto((float) ($_POST['costo'] ?? 0));
    $producto->set_porc_ventapro((float) ($_POST['porc_venta'] ?? 0));
    $producto->set_precio_ventapro((float) ($_POST['precio_venta'] ?? 0));
    $producto->set_imagenpro(limpiarProducto($_POST['imagen'] ?? ''));
    $fecha = trim((string) ($_POST['fecha'] ?? ''));
    $producto->set_fechapro($fecha === '' ? null : $fecha);
    $producto->set_stockpro((int) ($_POST['stock'] ?? 0));

    if ($producto->get_nombre_mascota() === '' || $producto->get_costoproducto() < 0 ||
        $producto->get_porc_ventapro() < 0 || $producto->get_precio_ventapro() < 0 ||
        $producto->get_stockpro() < 0) {
        $mensajeAlerta = '<div class="alert alert-error">Completa los datos con valores válidos.</div>';
    } elseif ($producto->guardarproducto()) {
        $mensajeAlerta = '<div class="alert alert-success">Producto registrado correctamente.</div>';
    } else {
        $mensajeAlerta = '<div class="alert alert-error">No fue posible registrar el producto.</div>';
    }
}

$productos = datosProductos::listarProductos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario | Veterinaria Crystal Cortes</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="w3.css">
    <style>
        .alert { padding: 16px; margin-bottom: 20px; border-radius: 14px; font-weight: 700; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .inventory-panel { grid-column: auto; }
        .product-image { width: 42px; height: 42px; object-fit: cover; border-radius: 10px; border: 1px solid var(--line); }
        .product-placeholder { color: var(--muted); font-size: 0.8rem; }
        @media (max-width: 700px) {
            .topbar { padding: 16px 20px; }
            .brand-subtitle { display: none; }
            .main-nav { gap: 2px; }
            .main-nav a { padding: 8px; font-size: 0.82rem; }
            .nav-cta { display: none; }
        }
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
        <a href="index.php#registro-pacientes"><i class="fa fa-plus"></i> Registro</a>
        <a href="index.php#lista-pacientes"><i class="fa fa-list"></i> Pacientes</a>
        <a href="inventario.php" aria-current="page"><i class="fa fa-boxes-stacked"></i> Inventario</a>
        <a href="#"><i class="fa fa-calendar-check"></i> Agenda</a>
    </nav>

    <a href="index.php" class="nav-cta"><i class="fa fa-arrow-left"></i> Volver</a>
</header>

<main class="dashboard-shell">
    <?php echo $mensajeAlerta; ?>

    <section class="panel-grid">
        <article class="panel panel-form">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Inventario</span>
                    <h2>Registrar producto</h2>
                </div>
                <span class="status-badge"><i class="fa fa-box-open"></i> Nuevo producto</span>
            </div>

            <form class="form-shell" method="POST" action="inventario.php">
                <div class="form-grid">
                    <div class="field full-width">
                        <label for="nombre_mascota">Nombre de la mascota</label>
                        <input id="nombre_mascota" class="custom-input" type="text" name="nombre_mascota" maxlength="100" required>
                    </div>
                    <div class="field">
                        <label for="costo">Costo</label>
                        <input id="costo" class="custom-input" type="number" name="costo" min="0" step="0.01" required>
                    </div>
                    <div class="field">
                        <label for="porc_venta">Porcentaje de venta</label>
                        <input id="porc_venta" class="custom-input" type="number" name="porc_venta" min="0" step="0.01" required>
                    </div>
                    <div class="field">
                        <label for="precio_venta">Precio de venta</label>
                        <input id="precio_venta" class="custom-input" type="number" name="precio_venta" min="0" step="0.01" required>
                    </div>
                    <div class="field">
                        <label for="stock">Stock inicial</label>
                        <input id="stock" class="custom-input" type="number" name="stock" min="0" step="1" required>
                    </div>
                    <div class="field">
                        <label for="fecha">Fecha</label>
                        <input id="fecha" class="custom-input" type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary"><i class="fa fa-eraser"></i> Limpiar</button>
                    <button type="submit" name="btn_guardar_producto" class="btn btn-primary"><i class="fa fa-save"></i> Guardar producto</button>
                </div>
            </form>
        </article>

        <article class="panel panel-table inventory-panel">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Listado</span>
                    <h2>Productos registrados</h2>
                </div>
                <span class="status-badge cta"><i class="fa fa-boxes-stacked"></i> Inventario</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nombre de la mascota</th>
                            <th>Costo</th>
                            <th>Precio venta</th>
                            <th>Stock</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productos)): ?>
                            <tr><td colspan="6" class="empty-state">No hay productos registrados aún.</td></tr>
                        <?php else: ?>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><strong><?php echo limpiarProducto($producto['nombre_mascota']); ?></strong></td>
                                    <td><?php echo number_format((float) $producto['costo'], 2); ?></td>
                                    <td><?php echo number_format((float) $producto['precio_venta'], 2); ?></td>
                                    <td><?php echo (int) $producto['stock']; ?></td>
                                    <td><?php echo limpiarProducto($producto['Fecha'] ?? ''); ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="editar_producto.php?id=<?php echo (int) $producto['codigo']; ?>" class="mini-btn edit-btn" title="Editar producto" aria-label="Editar producto">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form method="POST" action="eliminar_producto.php" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                                <input type="hidden" name="id" value="<?php echo (int) $producto['codigo']; ?>">
                                                <button type="submit" class="mini-btn delete-btn" title="Eliminar producto" aria-label="Eliminar producto">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</main>
</body>
</html>
