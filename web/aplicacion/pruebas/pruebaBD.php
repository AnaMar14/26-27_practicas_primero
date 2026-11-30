<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
mysqli_report(MYSQLI_REPORT_OFF);

//datos basicos

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor="localhost:3307";
$database=getenv("MYSQL_DATABASE");

$bd=mysqli_connect($servidor,$usuario,$contraseña,$database);

if($bd->connect_errno){

    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * FROM personas");
$fila = mysqli_fetch_assoc($consulta);

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PASO PARAMETROs");
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
     <?php   



}

//vista
function cuerpo()
{
?>
    <br><br>

<?php




}


function rellenarOtras(){
    return "de 2 DAW";
}