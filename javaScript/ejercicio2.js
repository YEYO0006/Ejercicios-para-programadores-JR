//hacer una funcion que reciba un array y devuelva solo los numeros pares
const numeros={
array:[1,2,3,4,4,1000],
pares: function(){
for(let i=0;i<this.array.length;i++){
       if(this.array[i]%2==0){
       console.log("Los numeros: " +this.array[i]+" son pares");
       }
}

}

}
numeros.pares();
