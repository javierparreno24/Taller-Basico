<?php
/*
○ Define variables de distintos tipos: un entero, un flotante, una cadena y un
booleano. Luego imprime el valor y tipo de cada variable utilizando la función
var_dump().
○ Crea un array asociativo que contenga información de una persona (nombre,
edad, ciudad).
○ Define una constante llamada NOMBRE_CURSO con el valor "Programación
PHP" y muestra su valor en pantalla.
○ Crea una función que reciba un array de números y devuelva la suma de
todos sus elementos. Llámala con un array de ejemplo y muestra el
resultado.
○ Declara una variable con el valor null y utiliza la función is_null() para
verificar si la variable tiene valor null.
*/
$nombre="Carlos";
$apellido1="Basulto";
$apellido2="Pardo";
$edad=45;
$altura=1.79;
$soltero=false;

echo "<br></br>";
echo "<br></br>";
var_dump($nombre, $apellido1, $apellido2);
echo "<br></br>";
echo "<br></br>";
var_dump($edad);
echo "<br></br>";
echo "<br></br>";

$aPersona=["nombre"=>"Carlos", "apellido1"=>"Basulto","apellido2"=>"Pardo",  "edad"=>45, "altura"=>1.79, "soltero"=>false];
var_dump($aPersona);

define ("NOMBRE_CURSO", "Programación PHP");
echo NOMBRE_CURSO;

$color= null;
if(is_null($color)) {
    echo "es nulo";
}


$numero1=5;
$numero2=6;
$resultado= $numero1 + $numero2;
$resultado= 5+3*2;
echo $resultado;
echo "El resultado es $resultado";

$a = 10;
$b = 3;
/*
echo $a + $b; // Imprime 13
echo $a - $b; // Imprime 7
echo $a * $b; // Imprime 30
echo $a / $b; // Imprime 3.3333
echo $a % $b; // Imprime 1 (resto de la división)
echo $a ** $b; // Imprime 1000 (10 elevado a la potencia de 3)
*/
//$a+=5;
/*
$miNombre="Carlos";
$miNombre+="Basulto Pardo";
echo $miNombre;
*/
/*
$miNombre="Carlos ";
//$miNombre="miNombre " . "misApellidos";
$miNombre.="Basulto Pardo";
//echo $miNombre;


    $a=3.0;
    $b=3;
echo $a==$b;
//var_dump($a, $b);
if($a==$b){
    echo "Es igual";
}else
echo "No es igual";
*/

$esMayorDeEdad= ($b>=18) ? true: false;
echo $esMayorDeEdad;
var_dump ($esMayorDeEdad);

echo "<br></br>";
echo "<br></br>";
echo "<br></br>";

$x=5; echo "<br></br>";
echo ++$x; echo "<br></br>";
echo $x; echo "<br></br>";
echo $x++; echo "<br></br>";
echo $x;
echo "<br></br>";

/*
Operadores: && || ! and or
*/


/*
1. Crea un archivo PHP que:
○ Defina dos variables con valores numéricos y realice operaciones aritméticas
básicas (suma, resta, multiplicación, división, módulo).
○ Use operadores de comparación para verificar si una variable es mayor,
menor o igual que la otra.
○ Usa un operador ternario para determinar si una variable es par o impar.
○ Aplica operadores lógicos para verificar si ambas variables son mayores de
10 y muestra un mensaje dependiendo del resultado.
○ Implementa operadores de incremento y decremento y muestra cómo
cambian los valores de las variables.
*/
$r=10;
$s=5;
$resultado= $r + $s;
echo $resultado;
echo "<br></br>";
$resultado= $r - $s;
echo $resultado;
echo "<br></br>";
$resultado= $r * $s;
echo $resultado;
echo "<br></br>";
$resultado= $r / $s;
echo $resultado;
echo "<br></br>";
$resultado= $r % $s;
echo $resultado;
echo "<br></br>";

if ($r>= $s){
    echo "El valor r es mayor o igual que s";
}else
echo "El valor r es menor que s";

($r % 2 || $s % 2) ? par: impar;
?>

/*
○ Utilice una estructura condicional if-else para verificar si un número es
positivo, negativo o cero.
○ Utilice un bucle for para imprimir los números del 1 al 10.

○ Utilice un bucle while que sume los números del 1 al 100 y muestre el
resultado.
○ Utilice switch para mostrar el día de la semana basado en un número (1-7).
○ Cree un array de nombres y use foreach para imprimir cada nombre.
*/

<?php
$numero=-1;
if($numero>0){
    echo "El numero es positivo";
}elseif ($numero<0){
    echo "El numero es negativo";
}else($numero=0){
    echo "El numero es 0";
} 
?>