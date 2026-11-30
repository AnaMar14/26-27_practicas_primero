<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

$barra=[
     [
       "TEXTO"=> "Inicio",
       "ENLACE" =>"/index.php",
     ],
       [ 
       "TEXTO"=> "Pruebas"   
     ],  
];

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("2DAW APLICACION", $barra);
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() {}
//vista
function cuerpo()
{
?>
    <br><br>
    Elemento de pruebas
    <br><br>
    <a href="basicas.php">Funcionamiento básico</a><br>
    <a href="pasopar.php">Comunicacion controlador-vista</a><br>
    <a href="array.php">Array</a><br>
    <a href="cadenas.php">Cadenas</a><br>
    <a href="expresiones_regulares.php">Expresiones regulares</a><br>
    <a href="index_funciones.php">Funciones</a><br>
    <a href="clases.php">Clases</a><br>
    <a href="pagformulario.php">Ejemplo de formulario</a><br>
    <a href="pruebaImagen.php">Prueba imagen</a><br>
    <a href="pruebaBD.php">Prueba Base de datos</a>
<?php
}