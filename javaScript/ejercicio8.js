//Escriba un programa que convierta grados Celsius a Fahrenheit y viceversa
 //console.log("Grados Celsius a Grados Fahrenheit:");
 //console.log("ºF = (ºC X 9 / 5) + 32");
 //console.log("Grados Fahrenheit a Grados Celcius:");
 //console.log("ºC = (ºF - 32) X 5 / 9");

 const Conversor = {
    grados: 10,

    CaF: function(){
        if(this.grados >= 0){
            let Fahrenheit = this.grados * 9 / 5 + 32;
            console.log("La conversion de:"+"º"+this.grados+" grados Celsius");
            console.log("a grados Fahrenheit es:" + " º" + Fahrenheit+ " grados Fahrenheit");
        }
        
    },
    FaC: function(){
        if(this.grados >= 0){
            let Celcius = this.grados -32 * 5 / 9;
            console.log("La conversion de:"+"º"+this.grados+" grados Fahrenheit");
            console.log("a grados Celsius es:" + " º" + Celcius+ " grados Celsius");
        }
        
    }

 }
 Conversor.CaF();
  Conversor.FaC();