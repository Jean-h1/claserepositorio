function jugar(eleccion) {
  let opciones = ["piedra", "papel", "tijera"];
  let numero = Math.floor(Math.random() * 3);
  let computadora = opciones[numero];
  let resultado = "";

  // Comparar elección
  if (eleccion === computadora) {
    resultado = "Empate";
  } else if (
    (eleccion === "piedra" && computadora === "tijera") ||
    (eleccion === "papel" && computadora === "piedra") ||
    (eleccion === "tijera" && computadora === "papel")
  ) {
    resultado = "Ganaste";
  } else {
    resultado = "Perdiste";
  }

  // Mostrar imagen de la elección del jugador
  if (eleccion === "piedra") {
    document.getElementById("imagen").src = "piedra.jpg";
  } else if (eleccion === "papel") {
    document.getElementById("imagen").src = "papel.jpg";
  } else if (eleccion === "tijera") {
    document.getElementById("imagen").src = "tijera.jpg";
  }

  // Mostrar imagen según el resultado
  if (resultado === "Ganaste") {
    document.getElementById("imagenResultado").src = "win.jpg";
  } else if (resultado === "Perdiste") {
    document.getElementById("imagenResultado").src = "perdiste.jpg";
  } else {
    document.getElementById("imagenResultado").src = ""; // en caso de empate, sin imagen
  }

  // Mostrar texto del resultado
  document.getElementById("resultado").innerHTML =
    `Tú elegiste ${eleccion}, la computadora eligió ${computadora}. ${resultado}`;
}


