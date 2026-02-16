<?php
include "index.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['crear'])) {
        try {
         
            if (
                !isset($_POST['identificacion']) ||
                !isset($_POST['nombre']) ||
                !isset($_POST['apellido']) ||
                !isset($_POST['licencia'])
            ) {
                throw new Exception("Faltan datos requeridos");
            }

        
            if (
                empty(trim($_POST['identificacion'])) ||
                empty(trim($_POST['nombre'])) ||
                empty(trim($_POST['apellido'])) ||
                empty(trim($_POST['licencia']))
            ) {
                throw new Exception("Los campos identificación, nombre, apellido o licencia no pueden estar vacíos");
            }

            $identificacion = $_POST['identificacion'];
            $nombre = $_POST['nombre'];
            $apellido = $_POST['apellido'];
            $licencia = $_POST['licencia'];

       
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['conductor'] = new datos($identificacion, $nombre, $apellido, $licencia);

            echo "Conductor creado exitosamente";

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>
