<?php

//El proposito del archivo es conectar PHP con MySQL y ademas contiene las funciones
//Para trabajar con los datos (MODELO en MVC)
//Primero, definimos los datos de conexión:
$servidor = "localhost"; //Por default localhost es donde esta MySQL en el computador.
$database = "asistencia_xyz"; //Es el nombre que definimos a la base de datos en phpMyAdmin.
$usuario = "root"; //Usuario por defecto de XAMPP (el cual se puede modificar en phpMyAdmin).
$contraseña = ""; //Campo vacio por defecto de XAMPP.


//Procedemos a intentar la conexión, se utiliza la función
//"mysqli_connect();", la cual nos pide los 4 datos que definimos anteriormente:
$conexion = mysqli_connect($servidor, $usuario, $contraseña, $database);

//Luego, verificamos si la conexión fue exitosa, si la conexión tuvo error, 
//Utilizamos "die" la cual detiene el programa y muestra un mensaje:
if (!$conexion) {
        die("Error: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}

//Configuramos la conexion para que acepte caracteres especiales (Ñ, Tildes, etc.)
mysqli_set_charset($conexion, "utf8");

//A continuación, detallare las funciones para manejar las asistencias y los empleados
//-------MODELO--------
//Aqui es donde se interactua con la base de datos para guardar,
//editar, eliminar y recuperar información.

//Función para INSERTAR datos de registro de entrada y salida; aqui el ejemplo de entrada:
function registrarEntrada($conexion, $identificacion, $fecha, $hora)
{
        $sql = "INSERT INTO registro_asistencia (IDENTIFICACION, FECHA, HORA_ENTRADA) 
        VALUES ('$identificacion', '$fecha', '$hora')";

        //Se ejecuta la consulta con la función "mysqli_query();" 
        if (mysqli_query($conexion, $sql)) {
                return "Entrada registrada correctamente";
        } else {
                return "Error al registrar entrada: " . mysqli_error($conexion);
        }
}

//Función para INSERTAR un nuevo empleado:
function nuevoEmpleado($conexion, $nombre, $apellido, $identificacion)
{
        $sql = "INSERT INTO empleados (NOMBRE, APELLIDO, IDENTIFICACION)
        VALUES ('$nombre', '$apellido', '$identificacion')";
        if (mysqli_query($conexion, $sql)) {
                return "Empleado registrado exitosamente";
        } else {
                return "Error al registrar empleado: " . mysqli_error($conexion);
        }
}

//Función para EDITAR o actualizar la base de datos de un empleado:

function editarEmpleado($conexion, $id_empleado, $nuevo_nombre, $nuevo_apellido, $nueva_identificacion)
{
        $sql = "UPDATE empleados SET 
        NOMBRE = '$nuevo_nombre', 
        APELLIDO = '$nuevo_apellido',
        IDENTIFICACION = '$nueva_identificacion'
        WHERE ID = $id_empleado";
        //Utilizamos "WHERE" para apuntar donde se hará la modificacion, o si no, se modificaría toda la tabla.
        if (mysqli_query($conexion, $sql)) {
                return "Datos actualizados correctamente";
        } else {
                return "Error al actualizar datos " . mysqli_error($conexion);
        }
}

//Función para EDITAR (update) hora de salida:
function registrarSalida($conexion, $identificacion, $fecha, $hora)
{
        $sql = "UPDATE registro_asistencia SET HORA_SALIDA = '$hora'
        WHERE IDENTIFICACION = '$identificacion' AND FECHA = '$fecha'";
        if (mysqli_query($conexion, $sql)) {
                return "Salida registrada exitosamente";
        } else {
                return "Error al registrar la salida: " . mysqli_error($conexion);
        }
}

//Funciones de SELECT (buscar)
//En este caso, obtenemos las asistencias de un empleado:
function obtenerAsistencias($conexion, $id_empleado)
{
        $sql = "SELECT * from registro_asistencia WHERE ID = $id_empleado ORDER BY FECHA DESC";
        //Selecciona todas las asistencias de un empleado y las ordena por fecha en orden descendente.
        $resultado = mysqli_query($conexion, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
        //Guardamos en la variable "$resultado" las asistencias del empleado.
        //Utilizamos "mysqli_fetch_all" el cual obtiene todas las filas del resultado y las convierte
        //en un array, y "MYSQLI_ASSOC" hace que devuelva los datos como un array asociativo.
}

//A continuación, una función para eliminar (DELETE) un empleado de la tabla:
function eliminarEmpleado($conexion, $id_empleado)
{
        $sql = "DELETE FROM empleados WHERE ID = $id_empleado";
        if (mysqli_query($conexion, $sql)) {
                return "Empleado eliminado correctamente";
        } else {
                return "Error al eliminar empleado: " . mysqli_error($conexion);
        }
}


//Por ultimo, una funcion para generar un informe de asistencias:
function generarInforme($conexion, $fecha_inicio, $fecha_fin)
{
        $sql = "SELECT * FROM registro_asistencia 
            WHERE FECHA BETWEEN '$fecha_inicio' AND '$fecha_fin' 
            ORDER BY FECHA DESC";
        $resultado = mysqli_query($conexion, $sql);
        return mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}
