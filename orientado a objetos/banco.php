<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuenta Bancaria</title>


      
</head>

<body>

    <?php
    class CuentaBancaria {
        // Propiedades privadas
        private $numeroCuenta;
        private $saldo;
        private $propietario;
        
        // Constructor
        public function __construct($propietario, $saldoInicial = 0) {
            $this->propietario = $propietario;
            $this->saldo = $saldoInicial;
            $this->numeroCuenta = $this->generarNumeroCuenta();
        }

        // Método privado para generar número de cuenta
        private function generarNumeroCuenta() {
            // En un caso real, esto sería un algoritmo más complejo
            return "CTA-" . rand(10000, 99999);
        }

        // Método para depositar dinero
        public function depositar($monto) {
            if ($monto <= 0) {
                echo "Error: El monto debe ser positivo<br>";
                return false;
            }
            $this->saldo += $monto;
            echo "Depósito de $monto realizado. Nuevo saldo: {$this->saldo}<br>";
            return true;
        }

        // Método para retirar dinero
        public function retirar($monto) {
            if ($monto <= 0) {
                echo "Error: El monto debe ser positivo<br>";
                return false;
            }

            if ($monto > $this->saldo) {
                echo "Error: Fondos insuficientes<br>";
                return false;
            }

            $this->saldo -= $monto;
            echo "Retiro de $monto realizado. Nuevo saldo: {$this->saldo}<br>";
            return true;
        }

        // Método para consultar saldo
        public function obtenerSaldo() {
            return $this->saldo;
        }

        // Método para mostrar información de la cuenta
        public function mostrarInfo() {
            echo "Propietario: {$this->propietario}<br>";
            echo "Número de cuenta: {$this->numeroCuenta}<br>";
            echo "Saldo actual: {$this->saldo}<br>";
        }
    }

    // Ejemplo de uso
    $cuenta = new CuentaBancaria("Juan Pérez", 1000);
    $cuenta->mostrarInfo();
    $cuenta->depositar(500);
    $cuenta->retirar(200);
    $cuenta->retirar(2000);
    ?>
</body>
</html>
