<?php
require_once 'Producto.php';
require_once 'iPerecedero.php';

class Alimento extends Producto implements iPerecedero {
    private $fechaCaducidad;

    public function __construct($nombre, $precio, $stock, $fechaCaducidad) {
        parent::__construct($nombre, $precio, $stock);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    public function mostrarInformacion() {
        echo "Alimento: {$this->nombre}, Caduca: {$this->fechaCaducidad}, Precio: {$this->precio}, Stock: {$this->stock}<br>";
    }

    public function verificarCaducidad($fecha) {
        return strtotime($this->fechaCaducidad) < strtotime($fecha) ? "Caducado" : "Vigente";
    }
}
?>