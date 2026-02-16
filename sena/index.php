<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formularios</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .contenedor {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: #ffffff;
            width: 300px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: .2s;
        }

        input:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 8px rgba(76, 175, 80, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #43a047;
        }

        .resultado {
            margin-top: 30px;
            padding: 20px;
            background: #fff;
            width: 90%;
            max-width: 600px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>


<?php
// ------------------------ PROCESAMIENTO PHP ------------------------
if (isset($_GET['enviar'])) {

    try {

        if (
            !isset($_GET['nombre']) ||
            !isset($_GET['id']) ||
            !isset($_GET['nombreprofe']) ||
            !isset($_GET['especialidad']) ||
            !isset($_GET['aula'])
        ) {
            throw new Exception("Faltan datos requeridos (nombre, id, nombreprofe, especialidad, aula)");
        }

        if (
            empty($_GET['nombre']) ||
            empty($_GET['id']) ||
            empty($_GET['nombreprofe']) ||
            empty($_GET['especialidad']) ||
            empty($_GET['aula'])
        ) {
            throw new Exception("Los campos no pueden estar vacíos");
        }

        $nombre       = $_GET['nombre'];
        $id           = $_GET['id'];
        $nombreprofe  = $_GET['nombreprofe'];
        $especialidad = $_GET['especialidad'];
        $aula         = $_GET['aula'];

        echo "<div class='resultado'>
                <h2>Datos Recibidos</h2>
                <p><strong>Nombre Estudiante:</strong> $nombre</p>
                <p><strong>ID Estudiante:</strong> $id</p>
                <p><strong>Profesor:</strong> $nombreprofe</p>
                <p><strong>Especialidad:</strong> $especialidad</p>
                <p><strong>Aula:</strong> $aula</p>
              </div>";

    } catch (Exception $e) {
        echo "<div class='resultado'>
                <strong>Error:</strong> " . $e->getMessage() . "
              </div>";
    }
}
?>


<div class="contenedor">

    <!-- FORMULARIO ESTUDIANTE -->
    <div class="card">
        <h2>Registrar Estudiante</h2>

        <form method="GET">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>ID:</label>
            <input type="number" name="id" required>

            <!-- Campos ocultos -->
            <input type="hidden" name="nombreprofe" value="">
            <input type="hidden" name="especialidad" value="">
            <input type="hidden" name="aula" value="">

            <button type="submit" name="enviar">Enviar</button>
        </form>
    </div>


    <!-- FORMULARIO PROFESOR -->
    <div class="card">
        <h2>Registrar Profesor</h2>

        <form method="GET">
            <label>Nombre del Profesor:</label>
            <input type="text" name="nombreprofe" required>

            <label>Especialidad:</label>
            <input type="text" name="especialidad" required>

            <!-- Campos ocultos -->
            <input type="hidden" name="nombre" value="">
            <input type="hidden" name="id" value="">
            <input type="hidden" name="aula" value="">

            <button type="submit" name="enviar">Enviar</button>
        </form>
    </div>


    <!-- FORMULARIO AULA -->
    <div class="card">
        <h2>Registrar Aula</h2>

        <form method="GET">
            <label>Número de Aula:</label>
            <input type="text" name="aula" required>

            <!-- Campos ocultos -->
            <input type="hidden" name="nombre" value="">
            <input type="hidden" name="id" value="">
            <input type="hidden" name="nombreprofe" value="">
            <input type="hidden" name="especialidad" value="">

            <button type="submit" name="enviar">Enviar</button>
        </form>
    </div>

</div>

</body>
</html>
