<?php
require_once "clases/MascotaDAO.php";
require_once "clases/Mascota.php";

function limpiarEntrada($datos) {
    $datos = trim($datos);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}

$mensajeAlerta = "";
$dao = new MascotaDAO();

// Guardar mascota al presionar el botón
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_guardar'])) {
    try {
        // Campos requeridos por el usuario
        $nombre          = limpiarEntrada($_POST['nombre']);
        $especie         = limpiarEntrada($_POST['especie']);
        $raza            = limpiarEntrada($_POST['raza']);
        $edad            = (int)limpiarEntrada($_POST['edad']);
        $peso            = (float)limpiarEntrada($_POST['peso']);
        $dni_propietario = limpiarEntrada($_POST['dni_propietario']);
        $telefono_dueno  = limpiarEntrada($_POST['telefono_dueno']);
        $alergias        = limpiarEntrada($_POST['alergias']);
        $observaciones   = limpiarEntrada($_POST['observaciones']);

        // Mapeo seguro para mantener compatibilidad con tu clase Mascota actual sin romper la BD:
        $color       = !empty($alergias) ? "Alergias: " . $alergias : "Sin alergias";
        $responsable = "DNI: " . $dni_propietario;
        $telefono    = !empty($telefono_dueno) ? $telefono_dueno : "N/A";

        $nuevaMascota = new Mascota($nombre, $especie, $raza, $edad, $peso, $color, $responsable, $telefono);
        $resultado    = $dao->guardarMascota($nuevaMascota);

        if ($resultado['exito']) {
            $mensajeAlerta = '<div class="w3-panel w3-green w3-padding-16 w3-round">' . $resultado['mensaje'] . '</div>';
        } else {
            $mensajeAlerta = '<div class="w3-panel w3-red w3-padding-16 w3-round">' . $resultado['mensaje'] . '</div>';
        }
    } catch (Exception $e) {
        $mensajeAlerta = '<div class="w3-panel w3-amber w3-padding-16 w3-round">Error de Validación: ' . $e->getMessage() . '</div>';
    }
}

// LÓGICA DE PAGINACIÓN
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) { 
    $pagina = 1; 
}
$cantRegistros = 5;
$inicio = ($pagina > 1) ? (($pagina * $cantRegistros) - $cantRegistros) : 0;

$totalMascotas  = $dao->obtenerTotalMascotas();
$listaMascotas  = $dao->obtenerMascotasPaginadas($inicio, $cantRegistros);
$numeroPaginas  = ceil($totalMascotas / $cantRegistros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria Crystal Cortes</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="w3.css">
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
        <a href="#registro-pacientes"><i class="fa fa-plus"></i> Registro</a>
        <a href="#lista-pacientes"><i class="fa fa-list"></i> Pacientes</a>
        <a href="inventario.php"><i class="fa fa-boxes-stacked"></i> Inventario</a>
        <a href="#"><i class="fa fa-calendar-check"></i> Agenda</a>
    </nav>

    <a href="#registro-pacientes" class="nav-cta"><i class="fa fa-stethoscope"></i> Nuevo ingreso</a>
</header>

<main class="dashboard-shell">
    <?php if (!empty($mensajeAlerta)): ?>
        <?php echo $mensajeAlerta; ?>
    <?php endif; ?>

    <section class="panel-grid">
        <article id="registro-pacientes" class="panel panel-form">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Registro</span>
                    <h2>Datos del paciente</h2>
                </div>
                <span class="status-badge"><i class="fa fa-heartbeat"></i> En consulta</span>
            </div>

            <form class="form-shell" method="POST" action="">
                <div class="form-grid">
                    <div class="field">
                        <label>Nombre de la mascota</label>
                        <input class="custom-input" type="text" name="nombre" required>
                    </div>
                    <div class="field">
                        <label>Especie</label>
                        <input class="custom-input" type="text" name="especie" required>
                    </div>
                    <div class="field">
                        <label>Raza</label>
                        <input class="custom-input" type="text" name="raza" required>
                    </div>
                    <div class="field">
                        <label>Edad</label>
                        <input class="custom-input" type="number" min="0" name="edad" required>
                    </div>
                    <div class="field">
                        <label>Peso (Kg)</label>
                        <input class="custom-input" type="number" step="0.01" name="peso" required>
                    </div>
                    <div class="field">
                        <label>DNI del propietario</label>
                        <input class="custom-input" type="text" name="dni_propietario" required>
                    </div>
                    <div class="field">
                        <label>Teléfono del propietario</label>
                        <input class="custom-input" type="tel" name="telefono_dueno" required>
                    </div>
                    <div class="field">
                        <label>Alergias</label>
                        <input class="custom-input" type="text" name="alergias">
                    </div>
                    <div class="field full-width">
                        <label>Observaciones</label>
                        <textarea class="custom-input textarea-input" name="observaciones" rows="3"></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary"><i class="fa fa-eraser"></i> Limpiar</button>
                    <button type="submit" name="btn_guardar" class="btn btn-primary"><i class="fa fa-save"></i> Guardar mascota</button>
                </div>
            </form>
        </article>

        <article id="lista-pacientes" class="panel panel-table">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Listado</span>
                    <h2>Pacientes registrados</h2>
                </div>
                <span class="status-badge cta"><i class="fa fa-file-lines"></i> Historial</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Especie</th>
                            <th>Raza</th>
                            <th>Peso</th>
                            <th>DNI</th>
                            <th>Alergias</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($listaMascotas)): ?>
                            <tr>
                                <td colspan="7" class="empty-state">No hay mascotas registradas aún.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($listaMascotas as $m): ?>
                                <tr>
                                    <td><strong><?php echo $m['nombre']; ?></strong></td>
                                    <td><?php echo $m['especie']; ?></td>
                                    <td><?php echo $m['raza']; ?></td>
                                    <td><?php echo $m['peso_actual']; ?> Kg</td>
                                    <td><?php echo $m['nombre_responsable']; ?></td>
                                    <td><?php echo $m['color_senas']; ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="editar_mascota.php?id=<?php echo $m['id']; ?>" class="mini-btn edit-btn">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="eliminar_mascota.php?id=<?php echo $m['id']; ?>" class="mini-btn delete-btn" onclick="return confirm('¿Está seguro de eliminar esta mascota?');">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                <div class="w3-bar">
                    <?php if ($pagina == 1): ?>
                        <a href="#" class="w3-bar-item w3-button w3-border w3-disabled">&laquo;</a>
                    <?php else: ?>
                        <a href="index.php?pagina=<?php echo $pagina - 1; ?>" class="w3-bar-item w3-button w3-border">&laquo;</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $numeroPaginas; $i++): ?>
                        <?php if ($pagina == $i): ?>
                            <a href="index.php?pagina=<?php echo $i; ?>" class="w3-bar-item w3-button w3-border active-page"><?php echo $i; ?></a>
                        <?php else: ?>
                            <a href="index.php?pagina=<?php echo $i; ?>" class="w3-bar-item w3-button w3-border"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagina == $numeroPaginas || $numeroPaginas == 0): ?>
                        <a href="#" class="w3-bar-item w3-button w3-border w3-disabled">&raquo;</a>
                    <?php else: ?>
                        <a href="index.php?pagina=<?php echo $pagina + 1; ?>" class="w3-bar-item w3-button w3-border">&raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    </section>
</main>

</body>
</html>