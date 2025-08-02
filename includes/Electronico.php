<?php
require_once 'Producto.php';

class Electronico extends Producto {
    private $marca;

    public function __construct($nombre, $precio, $stock, $marca) {
        parent::__construct($nombre, $precio, $stock);
        $this->marca = $marca;
    }

    public function mostrarInformacion() {
        echo "Electrónico: {$this->nombre}, Marca: {$this->marca}, Precio: {$this->precio}, Stock: {$this->stock}<br>";
    }
}
?>