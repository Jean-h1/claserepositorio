<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes</title>
</head>
<body>

<h1>Datos del Estudiante</h1>

<form action="" method="post">

    <input type="text" name="nombre" placeholder="Nombre"><br><br>

    <input type="number" name="edad" placeholder="Edad"><br><br>

    <input type="number" name="nota1" placeholder="Nota 1"><br><br>

    <input type="number" name="nota2" placeholder="Nota 2"><br><br>

    <input type="number" name="nota3" placeholder="Nota 3"><br><br>
    
    <button type="submit">Enviar</button>
  
</form> 

<?php

function crearEstudiante($nombre, $edad, $calificaciones) {
    return [
        'nombre' => $nombre,
        'edad' => $edad,
        'calificaciones' => $calificaciones
    ];
}

function calcularPromedio($calificaciones) {
    $suma = array_sum($calificaciones);
    $cantidad = count($calificaciones);
    return $suma / $cantidad;
}

function mostrarInformacion($estudiante) {
    echo "<h2>Información del Estudiante</h2>";
    echo "Nombre: " . $estudiante['nombre'] . "<br>";
    echo "Edad: " . $estudiante['edad'] . " años<br>";
    echo "Promedio: " . calcularPromedio($estudiante['calificaciones']) . "<br>";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $nota1 = $_POST['nota1'];
    $nota2 = $_POST['nota2'];
    $nota3 = $_POST['nota3'];

    $estudiante = crearEstudiante($nombre, $edad, [$nota1, $nota2, $nota3]);
    mostrarInformacion($estudiante);
}
?>

</body>
</html>
