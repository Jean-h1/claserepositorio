let lado = parseFloat(prompt("Ingrese la medida de uno de los lados del cuadrado"));
let areaCuadrado = lado * lado;
console.log("El área del cuadrado es:", areaCuadrado);

let base = parseFloat(prompt("Ingresa la base del triángulo"));
let altura = parseFloat(prompt("Ingresa la altura del triángulo"));
let areaTriangulo = (base * altura) / 2;
console.log("El área del triángulo es:", areaTriangulo);

let radio = parseFloat(prompt("Ingresa el radio de la circunferencia"));
let areaCircunferencia = 3.1416 * Math.pow(radio, 2);
console.log("El área de la circunferencia es:", areaCircunferencia);