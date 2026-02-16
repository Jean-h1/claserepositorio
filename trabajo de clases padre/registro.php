<!DOCTYPE html>
<html>
<head>
    <title>Registrar Trabajador</title>
</head>
<body>

<h2>Formulario para Registrar Trabajador</h2>

<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br><br>

    <label>Apellido:</label>
    <input type="text" name="apellido" required><br><br>

    <label>Edad:</label>
    <input type="number" name="edad" required><br><br>

    <label>Cargo:</label>
    <input type="text" name="cargo" required><br><br>

    <label>Salario:</label>
    <input type="number" name="salario" required><br><br>

    <button type="submit">Registrar</button>
</form>

<hr><br>

<?php


if (!$_POST) {
    return;
}


// Clase padre: Personas

class Personas {
    protected $nombre;
    protected $apellido;
    protected $edad;

    public function __construct($nombre, $apellido, $edad) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->edad = $edad;
    }
}



class Trabajadores extends Personas {
    private $cargo;
    private $salario;

    public function __construct($nombre, $apellido, $edad, $cargo, $salario) {
        parent::__construct($nombre, $apellido, $edad);
        $this->cargo = $cargo;
        $this->salario = $salario;
    }

    public function mostrarInfo() {
        echo "<h2>Datos Registrados</h2>";
        echo "Nombre: {$this->nombre}<br>";
        echo "Apellido: {$this->apellido}<br>";
        echo "Edad: {$this->edad}<br>";
        echo "Cargo: {$this->cargo}<br>";
        echo "Salario: {$this->salario}<br>";
    }
}


$trabajador = new Trabajadores(
    $_POST["nombre"],
    $_POST["apellido"],
    $_POST["edad"],
    $_POST["cargo"],
    $_POST["salario"]
);


$trabajador->mostrarInfo();

?>

</body>
</html>
