<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes con POO</title>
</head>
<body>

<h1>Formulario de Estudiante</h1>

<form action="" method="post">
    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <input type="number" name="edad" placeholder="Edad" required><br><br>
    <input type="number" name="nota1" placeholder="Nota 1" required><br><br>
    <input type="number" name="nota2" placeholder="Nota 2" required><br><br>
    <input type="number" name="nota3" placeholder="Nota 3" required><br><br>
    <button type="submit">Enviar</button>
</form>

<?php

class Estudiante {
   
    public $nombre;
    public $edad;
    public $calificaciones;

  
    public function __construct($nombre, $edad, $calificaciones) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->calificaciones = $calificaciones;
    }

    public function calcularPromedio() {
        return array_sum($this->calificaciones) / count($this->calificaciones);
    }

    public function mostrarInformacion() {
        echo "<h2>Información del Estudiante</h2>";
        echo "Nombre: " . $this->nombre . "<br>";
        echo "Edad: " . $this->edad . " años<br>";
        echo "Promedio: " . $this->calcularPromedio() . "<br>";
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $nota1 = $_POST['nota1'];
    $nota2 = $_POST['nota2'];
    $nota3 = $_POST['nota3'];

    $estudiante = new Estudiante($nombre, $edad, [$nota1, $nota2, $nota3]);
    $estudiante->mostrarInformacion();
}

?>

</body>
</html>
