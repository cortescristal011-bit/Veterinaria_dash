<?php

require_once __DIR__ . '/ConexionBD.php';

class datosProductos extends ConexionBD
{
	private const TABLA = 'inventario';

	private $codproducto = null;
	private $nombre_mascota = '';
	private $costoproducto = 0.00;
	private $porc_ventapro = 0;
	private $precio_ventapro = 0.00;
	private $imagenpro = '';
	private $stockpro = 0;
	private $fechapro = null;

	public function get_codproducto()
	{
		return $this->codproducto;
	}

	public function get_nombre_mascota()
	{
		return $this->nombre_mascota;
	}

	public function get_costoproducto()
	{
		return $this->costoproducto;
	}

	public function get_porc_ventapro()
	{
		return $this->porc_ventapro;
	}

	public function get_precio_ventapro()
	{
		return $this->precio_ventapro;
	}

	public function get_imagenpro()
	{
		return $this->imagenpro;
	}

	public function get_stockpro()
	{
		return $this->stockpro;
	}

	public function get_fechapro()
	{
		return $this->fechapro;
	}

	public function set_codproducto($codproducto)
	{
		$this->codproducto = $codproducto;
	}

	public function set_nombre_mascota($nombre_mascota)
	{
		$this->nombre_mascota = $nombre_mascota;
	}

	public function set_costoproducto($costoproducto)
	{
		$this->costoproducto = $costoproducto;
	}

	public function set_porc_ventapro($porc_ventapro)
	{
		$this->porc_ventapro = $porc_ventapro;
	}

	public function set_precio_ventapro($precio_ventapro)
	{
		$this->precio_ventapro = $precio_ventapro;
	}

	public function set_imagenpro($imagenpro)
	{
		$this->imagenpro = $imagenpro;
	}

	public function set_stockpro($stockpro)
	{
		$this->stockpro = $stockpro;
	}

	public function set_fechapro($fechapro)
	{
		$this->fechapro = $fechapro;
	}

	public function guardarproducto()
	{
		try {
			$consulta = $this->conn->prepare(
				'INSERT INTO ' . self::TABLA .
				' (nombre_mascota, costo, porc_venta, precio_venta, Imagen, Fecha, stock)
				 VALUES (:producto, :pcosto, :pporc_venta, :pprecio_venta, :pImagen, :pFecha, :pStock)'
			);

			return $consulta->execute([
				':producto' => $this->nombre_mascota,
				':pcosto' => $this->costoproducto,
				':pporc_venta' => $this->porc_ventapro,
				':pprecio_venta' => $this->precio_ventapro,
				':pImagen' => $this->imagenpro,
				':pFecha' => $this->fechapro,
				':pStock' => $this->stockpro
			]);
		} catch (PDOException $e) {
			return false;
		}
	}

	public function actualizarProducto()
	{
		try {
			$consulta = $this->conn->prepare(
				'UPDATE ' . self::TABLA .
				' SET nombre_mascota = :producto,
				costo = :pcosto,
				porc_venta = :pporc_venta,
				precio_venta = :pprecio_venta,
				Imagen = :pImagen,
				Fecha = :pFecha,
				stock = :pStock
				WHERE codigo = :codpro'
			);

			return $consulta->execute([
				':producto' => $this->nombre_mascota,
				':pcosto' => $this->costoproducto,
				':pporc_venta' => $this->porc_ventapro,
				':pprecio_venta' => $this->precio_ventapro,
				':pImagen' => $this->imagenpro,
				':pFecha' => $this->fechapro,
				':pStock' => $this->stockpro,
				':codpro' => $this->codproducto
			]);
		} catch (PDOException $e) {
			return false;
		}
	}

	public static function actualizarStock($v_idpro, $canstock, $nuevacant)
	{
		if (!isset($v_idpro, $canstock, $nuevacant)) {
			return false;
		}

		try {
			$conexion = new self();
			$consulta = $conexion->conn->prepare(
				'UPDATE ' . self::TABLA .
				' SET stock = :p_stock WHERE codigo = :codpro'
			);

			return $consulta->execute([
				':p_stock' => (int) $canstock + (int) $nuevacant,
				':codpro' => (int) $v_idpro
			]);
		} catch (PDOException $e) {
			return false;
		}
	}

	public static function todosProductos()
	{
		try {
			$conexion = new self();
			$consulta = $conexion->conn->query('SELECT COUNT(*) FROM ' . self::TABLA);
			return $consulta->fetchColumn();
		} catch (PDOException $e) {
			return 0;
		}
	}

	public static function consultarProductoCod($codproducto)
	{
		try {
			$conexion = new self();
			$consulta = $conexion->conn->prepare(
				'SELECT * FROM ' . self::TABLA . ' WHERE codigo = :codpro'
			);
			$consulta->execute([':codpro' => $codproducto]);
			return $consulta->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			return [];
		}
	}

	public static function listarProductos()
	{
		try {
			$conexion = new self();
			$consulta = $conexion->conn->query(
				'SELECT * FROM ' . self::TABLA . ' ORDER BY codigo DESC'
			);
			return $consulta->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			return [];
		}
	}

	public function eliminarproducto()
	{
		try {
			$consulta = $this->conn->prepare(
				'DELETE FROM ' . self::TABLA . ' WHERE codigo = :codpro'
			);
			return $consulta->execute([':codpro' => $this->codproducto]);
		} catch (PDOException $e) {
			return false;
		}
	}
}
