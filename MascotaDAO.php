<?php
require_once "ConexionBD.php";
require_once "Mascota.php";

class MascotaDAO extends ConexionBD {

    // GUARDAR
    public function guardarMascota(Mascota $mascota) {
        try {
            $sql = "INSERT INTO Mascotas 
                    (nombre, especie, raza, edad, peso_actual, color_senas, nombre_responsable, telefono_emergencia) 
                    VALUES (:nombre, :especie, :raza, :edad, :peso, :color, :responsable, :telefono)";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':nombre'      => $mascota->getNombre(),
                ':especie'     => $mascota->getEspecie(),
                ':raza'        => $mascota->getRaza(),
                ':edad'        => $mascota->getEdad(),
                ':peso'        => $mascota->getPesoActual(),
                ':color'       => $mascota->getColorSenas(),
                ':responsable' => $mascota->getNombreResponsable(),
                ':telefono'    => $mascota->getTelefonoEmergencia()
            ]);

            return [
                "exito" => true,
                "mensaje" => "¡Mascota registrada exitosamente!"
            ];

        } catch (PDOException $e) {

            return [
                "exito" => false,
                "mensaje" => "Error al guardar: " . $e->getMessage()
            ];
        }
    }


    // LISTAR
    public function obtenerMascotas() {
        try {
            $sql = "SELECT * FROM Mascotas ORDER BY id DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return [];
        }
    }


    // BUSCAR UNA MASCOTA POR ID
    public function obtenerMascotaPorId($id) {
        try {

            $sql = "SELECT * FROM Mascotas WHERE id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':id' => $id
            ]);

            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }


    // ACTUALIZAR
    public function actualizarMascota($id, $nombre, $especie, $raza, $edad, $peso, $color, $responsable, $telefono) {

        try {

            $sql = "UPDATE Mascotas SET
                    nombre = :nombre,
                    especie = :especie,
                    raza = :raza,
                    edad = :edad,
                    peso_actual = :peso,
                    color_senas = :color,
                    nombre_responsable = :responsable,
                    telefono_emergencia = :telefono
                    WHERE id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':id'          => $id,
                ':nombre'      => $nombre,
                ':especie'     => $especie,
                ':raza'        => $raza,
                ':edad'        => $edad,
                ':peso'        => $peso,
                ':color'       => $color,
                ':responsable' => $responsable,
                ':telefono'    => $telefono
            ]);

            return true;

        } catch (PDOException $e) {

            return false;
        }
    }


    // ELIMINAR
    public function eliminarMascota($id) {

        try {

            $sql = "DELETE FROM Mascotas WHERE id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':id' => $id
            ]);

            return true;

        } catch (PDOException $e) {

            return false;
        }
    }


    // TOTAL DE MASCOTAS
    public function obtenerTotalMascotas() {

        try {

            $sql = "SELECT COUNT(*) FROM Mascotas";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchColumn();

        } catch (PDOException $e) {

            return 0;
        }
    }


    // MASCOTAS PAGINADAS
    public function obtenerMascotasPaginadas($inicio, $limite) {

        try {

            $sql = "SELECT * FROM Mascotas 
                    ORDER BY id DESC 
                    LIMIT :inicio, :limite";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindValue(':inicio', (int)$inicio, PDO::PARAM_INT);
            $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            return [];
        }
    }
}
?>