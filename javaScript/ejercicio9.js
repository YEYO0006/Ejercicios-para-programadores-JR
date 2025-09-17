let array1 = [1, 2, 3, 4];
let valorInicial = 0;

let suma = array1.reduce(
  (acumulador, valorActual) => acumulador + valorActual,
  valorInicial,
);

console.log(suma);