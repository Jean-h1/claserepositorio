<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div class="icon">🚗</div>
    <h2>Crear Automóvil</h2>
    <form method="post">
        <label>Marca:</label>
        <input type="text" name="marca" required>

        <label>Modelo:</label>
        <input type="text" name="modelo" required>

        <label>Color:</label>
        <input type="color" name="color" required>

        <button style="width: 30%;" name="crear">Crear Automóvil</button>
    </form>

    <?php
    session_start();

    class Automovil {
        public $marca;
        public $modelo;
        public $color;
        public $velocidad = 0;

        public function __construct($marca, $modelo, $color) {
            $this->marca = $marca;
            $this->modelo = $modelo;
            $this->color = $color;
        }

        public function arrancar() {
            return "El {$this->marca} {$this->modelo} ha arrancado ";
        }

        public function acelerar($incremento) {
            $this->velocidad += $incremento;
            return "Acelerando... Velocidad actual: {$this->velocidad} km/h ";
        }

        public function frenar($decremento) {
            if ($this->velocidad - $decremento < 0) {
                $this->velocidad = 0;
            } else {
                $this->velocidad -= $decremento;
            }
            return "Frenando... Velocidad actual: {$this->velocidad} km/h ";
        }
    }

    if (isset($_POST['crear'])) {
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $color = $_POST['color'];

        $_SESSION['carro'] = new Automovil($marca, $modelo, $color);
    }

    $miCarro = $_SESSION['carro'] ?? null;
    $mensaje = "";

    if ($miCarro) {
        if (isset($_POST['arrancar'])) {
            $mensaje = $miCarro->arrancar();
        }
        if (isset($_POST['acelerar'])) {
            $mensaje = $miCarro->acelerar(10);
        }
        if (isset($_POST['frenar'])) {
            $mensaje = $miCarro->frenar(10);
        }
    }

   
    if (!empty($mensaje)) {
        echo "<p class='mensaje'>$mensaje</p>";
    }

    if ($miCarro):

    ?>
        <div class="info">
            
            <h3>Automóvil creado</h3>

            <p><strong>Marca:</strong> <?= $miCarro->marca ?></p>

            <p><strong>Modelo:</strong> <?= $miCarro->modelo ?></p>

            <p><strong>Color:</strong> <?= $miCarro->color ?></p>

            <p><strong>Velocidad actual:</strong> <?= $miCarro->velocidad ?> km/h</p>
        </div>

        <form method="post" class="controls">

            <button name="arrancar">Arrancar</button>

            <button name="acelerar">Acelerar +10</button>

            <button name="frenar">Frenar -10</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
</body>
</html>