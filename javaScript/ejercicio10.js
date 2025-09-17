
const numeroSecreto = Math.floor(Math.random() * 100) + 1;

function adivinar(numeroUsuario) {
  if (numeroUsuario < numeroSecreto) return "El numero que ingresaste es muy bajo";
  if (numeroUsuario > numeroSecreto) return "El numero que ingresaste es muy alto";
  return "¡Correcto!";
}


console.log(adivinar(50));
console.log(adivinar(75));
console.log(adivinar(63));
console.log(adivinar(85));
console.log(adivinar(93));
console.log("Número secreto:", numeroSecreto);
