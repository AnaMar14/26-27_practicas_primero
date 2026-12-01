<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
mysqli_report(MYSQLI_REPORT_OFF);

//datos basicos

$usuario=getenv("MYSQL_USER");
$contraseña=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$database=getenv("MYSQL_DATABASE");

$bd=@mysqli_connect($servidor,$usuario,$contraseña . "d",$database);

if(!$bd || $bd->connect_errno){

    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * FROM personas");
$filas=[];
while($fila = mysqli_fetch_assoc($consulta)){

    // $fila["enlace"]="<a href=\abrir.php?id={$fila["id_persona"]}\>" .
    //  "<img src=\"/imagenes/24c24/ver.png\" alt=\
}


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
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($f as $fila){
                echo "<tr>";
                echo "<td>"{$fila["nombre"]}"</td>";
                echo "<td>"{$fila["enlace"]}"</td>";
                echo "<tr>".PHP_EOL;

            }
            ?>
        </tbody>
    </table>

<?php




}


function rellenarOtras(){
    return "de 2 DAW";
}