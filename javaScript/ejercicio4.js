let cadena = "AAAA";
let contador = 0;
let vocales = ["a", "e", "i", "o", "u","A", "E", "I", "O", "U"];
function contarVocales(cadena) {
    for (let i = 0;i < cadena.length; i++) {
        if (vocales.includes(cadena[i])) {
            contador++;
        }
    }
    return contador;
}

console.log("La palabra:", cadena , "tiene:",contarVocales(cadena),"vocales");
