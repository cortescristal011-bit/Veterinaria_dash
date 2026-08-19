<?php

require_once "clases/MascotaDAO.php";

$dao = new MascotaDAO();

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $dao->eliminarMascota($id);
}

header("Location: index.php");
exit;

?>