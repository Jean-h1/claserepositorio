<?php
class Aula {
private $numeroAula;
private $estudiantes = [];
private $profesor;
public function __construct($numeroAula) {
$this->numeroAula = $numeroAula;
}
// Agregar estudiante existente al aula
public function agregarEstudiante(Estudiante $estudiante) {
$this->estudiantes[] = $estudiante;
echo "Estudiante {$estudiante->getNombre()} agregado al aula {$this-
>numeroAula}\n";
}
// Asignar profesor existente al aula
public function asignarProfesor(Profesor $profesor) {
$this->profesor = $profesor;
echo "Profesor {$profesor->getNombre()} asignado al aula {$this-
>numeroAula}\n";
}
public function removerEstudiante($idEstudiante) {
foreach ($this->estudiantes as $index => $estudiante) {
if ($estudiante->getId() == $idEstudiante) {
$nombreEstudiante = $estudiante->getNombre();
unset($this->estudiantes[$index]);
echo "Estudiante {$nombreEstudiante} removido del aula {$this-
>numeroAula}\n";
return;
}
}
}
public function mostrarInformacion() {
echo "\n=== Aula {$this->numeroAula} ===\n";
echo "Profesor: " . ($this->profesor ? $this->profesor : "Sin asignar")
. "\n";
echo "Estudiantes (" . count($this->estudiantes) . "):\n";
foreach ($this->estudiantes as $estudiante) {
echo " - {$estudiante}\n";
}
echo "\n";
}
}
?>