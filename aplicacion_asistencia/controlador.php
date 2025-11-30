<?php

//El proposito del archivo es recibir las solicitudes y llamar al modelo 
//CONTROLADOR en MVC
//Primero, incluimos el archivo del modelo para llamar sus funciones:
require_once 'conexion_modelo.php';

//Despues, verificamos si se envió algun accion desde el formulario y la guarda en la variable "$accion"
//Nos aseguramos también de darle un valor por defecto para evitar errores.
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];
} else {
    $accion = "";
}

/*Luego, segun la accion recibida, ejecutamos la funcion correspondiente, nos apoyamos
de la estructura de control "switch", la cual permite ejecutar distintos tipos de codigo
dependiendo del valor de una expresion o variable, la cual tiene varios valores posibles:*/
switch ($accion) {
    case 'registrar_entrada':
        //Recibimos los datos del formulario:
        $identificacion = $_POST['identificacion'];
        $fecha = date('Y-m-d'); //Fecha actual
        $hora = date('H:i:s'); //Hora actual
        //Llamamos a la funcion del modelo:
        $mensaje = registrarEntrada($conexion, $identificacion, $fecha, $hora);
        //Muestra los datos al usuario:
        echo $mensaje;
        break;

    case 'registrar_salida':
        $identificacion = $_POST['identificacion'];
        $fecha = date('Y-m-d');
        $hora = date('H:i:s');
        $mensaje = registrarSalida($conexion, $identificacion, $fecha, $hora);
        echo $mensaje;
        break;

    case 'nuevo_empleado':
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $identificacion = $_POST['identificacion'];
        $mensaje = nuevoEmpleado($conexion, $nombre, $apellido, $identificacion);
        echo $mensaje;
        break;

    case 'editar_empleado':
        $id_empleado = $_POST['id_empleado'];
        $nuevo_nombre = $_POST['nuevo_nombre'];
        $nuevo_apellido = $_POST['nuevo_apellido'];
        $nueva_identificacion = $_POST['nueva_identificacion'];
        $mensaje = editarEmpleado(
            $conexion,
            $id_empleado,
            $nuevo_nombre,
            $nuevo_apellido,
            $nueva_identificacion
        );
        echo $mensaje;
        break;

    case 'eliminar_empleado':
        $id_empleado = $_POST['id_empleado'];
        $mensaje = eliminarEmpleado($conexion, $id_empleado);
        echo $mensaje;
        break;

    case 'ver_asistencias':
        $id_empleado = $_POST['id_empleado'];
        $asistencias = obtenerAsistencias($conexion, $id_empleado);
        //Verificamos que hayan asistencias y las mostramos:
        if (count($asistencias) > 0) {
            echo "Asistencias del empleado ID: " . $id_empleado . "<br>";

            foreach ($asistencias as $asistencia) {
                echo $asistencia['FECHA'] . "<br>";
                echo $asistencia['HORA_ENTRADA'] . "<br>";
                echo $asistencia['HORA_SALIDA'] . "<br>";
            }
        } else {
            echo "No hay registros de asistencia";
        }
        break;
    default:
        echo "Accion no reconocida";
        break;

    case 'generar_informe':
        $fecha_inicio = $_POST['fecha_inicio'];
        $fecha_fin = $_POST['fecha_fin'];
        $informe = generarInforme($conexion, $fecha_inicio, $fecha_fin);

        if (count($informe) > 0) {
            echo "<h3>Informe de Asistencias</h3>";
            echo "Período: $fecha_inicio a $fecha_fin<br><br>";

            foreach ($informe as $registro) {
                echo "Identificación: " . $registro['IDENTIFICACION'] . "<br>";
                echo "Fecha: " . $registro['FECHA'] . "<br>";
                echo "Entrada: " . $registro['HORA_ENTRADA'] . "<br>";
                echo "Salida: " . $registro['HORA_SALIDA'] . "<br>";
                echo "---<br>";
            }
        } else {
            echo "No hay registros en ese período";
        }
        break;
}

echo "<br><br>";
echo "<a href='vista.html' style='
    display: inline-block;
    padding: 10px 20px;
    background: #4283caff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
'>← Volver al Menu principal</a>";
