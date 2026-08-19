<?php

require_once "clases/MascotaDAO.php";

$dao = new MascotaDAO();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$mascota = $dao->obtenerMascotaPorId($id);

if (!$mascota) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $peso = $_POST['peso'];
    $color = $_POST['color'];
    $responsable = $_POST['responsable'];
    $telefono = $_POST['telefono'];

    $dao->actualizarMascota(
        $id,
        $nombre,
        $especie,
        $raza,
        $edad,
        $peso,
        $color,
        $responsable,
        $telefono
    );

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mascota</title>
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
            <div class="brand-subtitle">Editar paciente</div>
        </div>
    </div>

    <nav class="main-nav" aria-label="Menú principal">
        <a href="index.php"><i class="fa fa-house"></i> Inicio</a>
        <a href="index.php#registro-pacientes"><i class="fa fa-plus"></i> Registro</a>
        <a href="index.php#lista-pacientes"><i class="fa fa-list"></i> Pacientes</a>
    </nav>

    <a href="index.php" class="nav-cta"><i class="fa fa-arrow-left"></i> Volver</a>
</header>

<main class="dashboard-shell">
    <section class="panel-grid single-panel">
        <article class="panel panel-form">
            <div class="panel-header">
                <div>
                    <span class="eyebrow">Actualización</span>
                    <h2>Editar ficha del paciente</h2>
                </div>
                <span class="status-badge"><i class="fa fa-pen-to-square"></i> Modificación</span>
            </div>

            <form method="POST" class="form-shell">
                <div class="form-grid">
                    <div class="field">
                        <label>Nombre</label>
                        <input class="custom-input" type="text" name="nombre" value="<?php echo htmlspecialchars($mascota['nombre']); ?>" required>
                    </div>
                    <div class="field">
                        <label>Especie</label>
                        <input class="custom-input" type="text" name="especie" value="<?php echo htmlspecialchars($mascota['especie']); ?>" required>
                    </div>
                    <div class="field">
                        <label>Raza</label>
                        <input class="custom-input" type="text" name="raza" value="<?php echo htmlspecialchars($mascota['raza']); ?>" required>
                    </div>
                    <div class="field">
                        <label>Edad</label>
                        <input class="custom-input" type="number" min="0" name="edad" value="<?php echo htmlspecialchars($mascota['edad']); ?>" required>
                    </div>
                    <div class="field">
                        <label>Peso (Kg)</label>
                        <input class="custom-input" type="number" step="0.01" name="peso" value="<?php echo htmlspecialchars($mascota['peso_actual']); ?>" required>
                    </div>
                    <div class="field">
                        <label>DNI del propietario</label>
                        <input class="custom-input" type="text" name="responsable" value="<?php echo htmlspecialchars($mascota['nombre_responsable']); ?>">
                    </div>
                    <div class="field">
                        <label>Teléfono del propietario</label>
                        <input class="custom-input" type="tel" name="telefono" value="<?php echo htmlspecialchars($mascota['telefono_emergencia']); ?>">
                    </div>
                    <div class="field">
                        <label>Alergias / señas</label>
                        <input class="custom-input" type="text" name="color" value="<?php echo htmlspecialchars($mascota['color_senas']); ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Cancelar</a>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Guardar cambios</button>
                </div>
            </form>
        </article>
    </section>
</main>

</body>
</html>