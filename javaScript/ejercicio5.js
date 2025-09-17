//crear un temporizador que cuente 10 segundos y luego muestre "tiempo terminado"
let mensaje ="Tiempo terminado";

function temporizador() {
    console.log(mensaje);

}
const intervalo = setInterval(temporizador,10000);
setTimeout(()=>{
    clearInterval(intervalo);
},10000);