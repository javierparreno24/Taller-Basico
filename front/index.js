document.writeln("hola mundo en JS");

document.getElementById("mensaje").innerText = "Este es mi mensaje 1";
document.getElementById("mensaje2").innerText = "Este es mi mensaje 2";
document.getElementById("mensaje3").innerText = "Este es mi mensaje 3";

const MiFecha= new Date();
document.getElementById("fecha").innerText = MiFecha.toLocaleDateString();

//Saludo();
function Saludo()
{
    alert("HOLAAAAAAAAAAAAAAAAAAA");
}

function Adios()
{
    alert("adios");
}
document.getElementById("resultado").innerText =resultado;
var Numero1=65;
var Numero2=36;
var resultado= Numero1+Numero2;

//Adios();

let nombre="Javier";
let apellido1="Parreño";
var apellido2="Garrido";

const PI=3.14;
console.log(nombre); 
console.log(apellido1);
console.log(apellido2);
console.log(PI);

let frutas=["manzana", "pera", "platano", "sandía"]

console.log(frutas);

let alumno={
    nombre: "Javier",
    apellido1:"Parreño",
    apellido2: "Garrido",
    edad: 19
}

milog(alumno);

let oPersona= new persona("carlos");
oPersona.saludar();



document.writeln("Hola Mundo");

