//escribir un programa que imprima los numeros del 1 al 100 pero los multiplos de 3 mustren "fizz" y los multiplos de 5
const numeros={
  multiplos: function(){
    for(let i=1;i<101;i++){
      console.log("Numero:\n"+i);
      if(i%3===0){
        console.log("El numero: "+i+" es Fizz");
      }
      if(i%5===0){
        console.log("El numero: "+i+" es Buzz");
      }
    }
  }
} 
numeros.multiplos();
