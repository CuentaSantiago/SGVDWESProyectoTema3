<!DOCTYPE html>
<html lang="es">
    <!--
    Autor: Santiago González Vicente
    Fecha Modificacion: 2026-09-28
    Descripcion: Indice DAW2
    -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--       <link rel="shortcut icon" type="image/jpg" href="webroot/favicon/favicon.ico">--> 
        <link rel="stylesheet" type="text/css" href="webroot/css/estilos.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Santiago González Vicente</title>
    </head>
    <body>
        <header>
            <h1>UT3: CARACTERÍSTICAS DEL LENGUAJE PHP</h1>
        </header>
        <table>
            <thead>
                <tr>
                    <th>Nº Ejercicio</th>
                    <th>Enunciado</th>
                    <th>Ejecutar</th>
                    <th>Visualizar copdigo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>0</td>
                    <td>Hola mundo y phpinfo().</td>
                    <td><a href="codigoPHP/ejercicio00.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio00.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Inicializar variables de los distintos tipos de datos básicos(string, int, float, bool) y mostrar los datos por pantalla (echo, print, printf, print_r,var_dump).</td>
                    <td><a href="codigoPHP/ejercicio01.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio01.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Inicializar y mostrar una variable heredoc.</td>
                    <td><a href="codigoPHP/ejercicio02.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio02.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Mostrar en tu página index la fecha y hora actual formateada en castellano. (Utilizar cuando sea posible la clase DateTime)</td>
                    <td><a href="codigoPHP/ejercicio03.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio03.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Mostrar en tu página index la fecha y hora actual en Oporto formateada en portugués.</td>
                    <td><a href="codigoPHP/ejercicio04.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio04.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Inicializar y mostrar una variable que tiene una marca de tiempo (timestamp).</td>
                    <td><a href="codigoPHP/ejercicio05.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio05.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Operar con fechas: calcular la fecha y el día de la semana de dentro de 60 días.</td>
                    <td><a href="codigoPHP/ejercicio06.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio06.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Mostrar el nombre del fichero que se está ejecutando</td>
                    <td><a href="codigoPHP/ejercicio07.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio07.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Mostrar la dirección IP del equipo desde el que estás accediendo.</td>
                    <td><a href="codigoPHP/ejercicio08.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio08.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Mostrar el path donde se encuentra el fichero que se está ejecutando.</td>
                    <td><a href="codigoPHP/ejercicio09.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio09.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Mostrar el contenido del fichero que se está ejecutando</td>
                    <td><a href="codigoPHP/ejercicio10.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio10.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Mostrar el contenido de las variables superglobales (utilizando print_r() y foreach()).</td>
                    <td><a href="codigoPHP/ejercicio12.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio12.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Crear e inicializar un array con el sueldo percibido de lunes a domingo. Recorrer el array para calcular el sueldo percibido durante la semana. (Array asociativo con los nombres de los días de la semana).</td>
                    <td><a href="codigoPHP/ejercicio15.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio15.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Recorrer el array anterior utilizando funciones para obtener el mismo resultado.</td>
                    <td><a href="codigoPHP/ejercicio16.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio16.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Inicializar un array (bidimensional con dos índices numéricos) donde almacenamos el nombre de las personas que tienen reservado el
                    asiento en un teatro de 20 filas y 15 asientos por fila. (Inicializamos el array ocupando únicamente 5 asientos). Recorrer el array con
                    distintas técnicas (foreach(), while(), for()) para mostrar los asientos ocupados en cada fila y las personas que lo ocupan.</td>
                    <td><a href="codigoPHP/ejercicio17.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio17.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>21</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y enviarlo a una página Tratamiento.php para que muestre las preguntas y las respuestas recogidas.</td>
                    <td><a href="codigoPHP/ejercicio21.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio21.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>22</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y mostrar en la misma página las preguntas y las respuestas
                    recogidas.</td>
                    <td><a href="codigoPHP/ejercicio22.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio22.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>23</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y mostrar en la misma página las preguntas y 
                        las respuestas recogidas; en el caso de que alguna respuesta 
                        esté vacía o errónea volverá a salir el formulario con el mensaje correspondiente.</td>
                    <td><a href="codigoPHP/ejercicio23.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio23.php">Codigo</a></td>
                </tr>
                <tr>
                    <td>24</td>
                    <td>Construir un formulario para recoger un cuestionario realizado a una persona y mostrar en la misma página las preguntas y las respuestas
                        recogidas; en el caso de que alguna respuesta esté vacía o errónea volverá a salir el formulario con el mensaje correspondiente, pero las
                        respuestas que habíamos tecleado correctamente aparecerán en el formulario y no tendremos que volver a teclearlas.</td>
                    <td><a href="codigoPHP/ejercicio24.php">Ejecutar</a></td>
                    <td><a href="mostrarcodigo/muestraEjercicio24.php">Codigo</a></td>
                </tr>
            </tbody>
        </table>
        <footer>
            <p><time datetime="2026-09-14">2026-2027</time> IES LOS SAUCES. ©Todos los derechos reservados</p>
            <p>Santiago González Vicente. 14/09/2026</p>
            <a href="https://github.com/CuentaEducaSantiago/SGVDWESProyectoTema3" target="_blank" rel="noopener"><i class="fa fa-github" style="font-size:40px; margin-right: 15px;"></i></a>
            <a href="../SGVDWESProyectoDWES/indexProyectoDWES.php"><i class="fa fa-home" style="font-size:40px; margin-right: 15px;"></i></a>
        </footer>
    </body>
</html>
