//simular un semaforo con cambios de color cada 2 segundos usando setInterval
//setInterval() llama a una funcion o ejecuta un fragmento de codigo en un intervalo especifico 
//la funcion se detiene con clearInterval()
let verde="verde";
let amarillo="amarillo";
let rojo="rojo";

function color1() {
  console.log(verde);
}
function color2() {
  console.log(amarillo);
}
function color3() {
  console.log(rojo);
}

const intervalo1 = setInterval(color1,2000); 
const intervalo2 = setInterval(color2,4000); 
const intervalo3 = setInterval(color3,6000); 

// Llama a saludar cada segundo

// Para detenerlo después de 5 segundos (o cuando sea necesario)
setTimeout(() => {
   clearInterval(intervalo1);
 }, 2000);
 setTimeout(() => {
   clearInterval(intervalo2);
 }, 4000);
 setTimeout(() => {
   clearInterval(intervalo3);
 }, 6000);