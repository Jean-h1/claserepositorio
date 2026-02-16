   <?php
   include "objetos.php";

   if ($_SERVER ["REQUEST_METHOD"]== "POST")
   
   if (isset($_POST['crear'])) {
    try {
        // Validar que los datos POST existan
        if (!isset($_POST['marca']) || !isset($_POST['modelo']) || !isset($_POST['color'])) {
            throw new Exception("Faltan datos requeridos (marca, modelo o color)");
        }
        // Validar que no estén vacíos
        if (empty(trim($_POST['marca'])) || empty(trim($_POST['modelo'])) || empty(trim($_POST['color']))) {
            throw new Exception("Los campos marca, modelo y color no pueden estar vacíos");
        }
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