//implementar una funcion que reciba un array y devuelva el mayor y menor valor

let numeros = [1,2,3,4];
let valormax = numeros[0];
let valormin = numeros[0];


function evaluar(){
    for(let numero of numeros){
        if(valormax < numero){
            valormax = numero;
            
        }if(valormin > numero){
            valormin = numero;
            
        }
    }
    console.log(valormax);
    console.log(valormin);
}

evaluar();


//let valorMaximo = Math.max(...numeros);

//console.log(valorMaximo); // Salida: 20
