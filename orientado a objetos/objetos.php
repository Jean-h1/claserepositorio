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
    } ?>
