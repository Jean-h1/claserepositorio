<?php
class Profesor {
private $nombre;
private $especialidad;
public function __construct($nombre, $especialidad) {
$this->nombre = $nombre;
$this->especialidad = $especialidad;
}
public function getNombre() {
return $this->nombre;
}
public function getEspecialidad() {
return $this->especialidad;
}
public function __toString() {

DANIEL JESÚS CASTILLO BOTERO

return "Prof. {$this->nombre} ({$this->especialidad})";
}
}
?>