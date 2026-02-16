<?php
include 'estudiante.php';
include 'profesor.php';
include 'aula.php';

$estudiante1 = new Estudiante("Ana García", 101);
$estudiante2 = new Estudiante("Carlos López", 102);
$estudiante3 = new Estudiante("María Rodríguez", 103);
$profesor1 = new Profesor("Dr. Juan Martínez", "Matemáticas");
// Crear aulas
$aula1 = new Aula("A-101");
$aula2 = new Aula("A-102");
// Los estudiantes y profesores existen independientemente de las aulas
$aula1->asignarProfesor($profesor1);
$aula1->agregarEstudiante($estudiante1);
$aula1->agregarEstudiante($estudiante2);
// Un estudiante puede estar en múltiples aulas (compartido)
$aula2->asignarProfesor($profesor1); // Mismo profesor en ambas aulas
$aula2->agregarEstudiante($estudiante2); // Mismo estudiante en ambas aulas
$aula2->agregarEstudiante($estudiante3);
$aula1->mostrarInformacion();
$aula2->mostrarInformacion();
// Los objetos siguen existiendo aunque se destruya el aula
unset($aula1);
echo "El aula A-101 fue destruida, pero los estudiantes y profesor siguen
existiendo:\n";
echo "- {$estudiante1}\n";
echo "- {$estudiante2}\n";
echo "- {$profesor1}\n";
?>