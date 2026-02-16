let base = parseFloat(prompt("Ingrese la medida de la base del rectángulo:"));
let altura = parseFloat(prompt("Ingrese la medida de la altura del rectángulo:"));
let perimetro = 2 * (base + altura);
console.log("El perímetro del rectángulo es:", perimetro);

let n1 = parseFloat(prompt("Ingresa el primer número"));
let n2 = parseFloat(prompt("Ingresa el segundo número"));
let n3 = parseFloat(prompt("Ingresa el tercer número"));
let n4 = parseFloat(prompt("Ingresa el cuarto número"));
let promedio = (n1 + n2 + n3 + n4) / 4;
console.log("El promedio es:", promedio);

let edad = parseInt(prompt("Ingresa tu edad"));
if (edad >= 18) {
    console.log("Es mayor de edad, tiene", edad, "años");
} else {
    console.log("Es menor de edad, tiene", edad, "años");
}

let temp = parseFloat(prompt("Ingresa la temperatura"));
if (temp < 18) {
    console.log("Está haciendo frío");
} else if (temp > 30) {
    console.log("Está haciendo calor");
} else {
    console.log("Está haciendo buen clima");
}

let A = parseInt(prompt("Ingresa el primer número"));
let B = parseInt(prompt("Ingresa el segundo número"));
if (A > B) {
    console.log("El número", A, "es mayor que", B);
} else {
    console.log("El número", B, "es mayor que", A);
}
if (A < 0 || A > 100) {
    console.log("El primer número que ingresaste es negativo o tiene tres o más cifras");
}