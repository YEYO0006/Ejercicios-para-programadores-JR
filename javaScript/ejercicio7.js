//crear un objeto 'CuentaBancaria' con metodos depositar y retirar, validando saldo
const CuentaBancaria = {
saldo: 1,  
monto: 1,

valida: function(){
    if(this.saldo <= 0){
        console.log("Tu saldo actual es de:" + "$" + this.saldo);
    }
},

  depositar: function(){

    if(this.monto>0){
let actual = this.monto + this.saldo;
console.log ("Deposito de: " +"$"+ this.monto);
console.log ("Tu saldo actual es: " + "$"+actual);

    }else {
        console.log("verifique el monto ingresado");
    };
     //Andres me
  },
  retirar: function(){

if (this.monto <= this.saldo){
let actual2 = this.saldo - this.monto;
//console.log(actual2);
console.log ("Retiro de: " +"$"+ this.monto);
console.log ("Tu saldo actual es:"+"$"+actual2);

} else {
    console.log("Retiro de:"+"$"+this.saldo);
    console.log("saldo insufuciente:" +"$"+ this.saldo);
}
  },
}

//CuentaBancaria.retirar();
//CuentaBancaria.depositar();
