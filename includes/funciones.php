<?php

/*
* Funcion de Obtener Usuarios
*/
function obtener_usuarios() {
    try {
        // Importar las credenciales
        require 'database.php';

        // Consulta SQL
        $sql = "SELECT * FROM usuarios;";

        // Realizar la consulta
        $consulta = mysqli_query($db, $sql);

        return $consulta;
    } catch (\Throwable $th) {
        var_dump($th);
    }
}

/*
* Funcion de Insertar Usuario
*/
function insertar_usuario($datos) {
    try {
        // Importar las credenciales
        require 'database.php';

        // Consulta SQL
        $sql = "INSERT INTO usuarios(nombre, apellido, email, telefono, direccion, ciudad, pais, fecha_nacimiento, genero)
                VALUES
                ('$datos[nombre]','$datos[apellido]','$datos[email]','$datos[telefono]','$datos[direccion]','$datos[ciudad]','$datos[pais]','$datos[fecha]','$datos[genero]');";

        // Realizar la consulta
        $conexion = mysqli_query($db, $sql);
    } catch (\Throwable $th) {
        var_dump($th);
    }
}

function obtener_usuario_por_id($id) {
    require __DIR__ . '/database.php';

    $id = (int)$id;
    $sql = "SELECT * FROM usuarios WHERE id = $id LIMIT 1;";
    $res = mysqli_query($db, $sql);
    return mysqli_fetch_assoc($res);
}

function editar_usuario($datos) {
    try {
        require __DIR__ . '/database.php';

        $id = (int)($datos['id'] ?? 0);

        $nombre   = $datos['nombre'] ?? '';
        $apellido = $datos['apellido'] ?? '';
        $email    = $datos['email'] ?? '';
        $telefono = $datos['telefono'] ?? '';
        $direccion= $datos['direccion'] ?? '';
        $ciudad   = $datos['ciudad'] ?? '';
        $pais     = $datos['pais'] ?? '';
        $fecha    = $datos['fecha'] ?? '';
        $genero   = $datos['genero'] ?? '';

        $sql = "UPDATE usuarios SET
                nombre='$nombre',
                apellido='$apellido',
                email='$email',
                telefono='$telefono',
                direccion='$direccion',
                ciudad='$ciudad',
                pais='$pais',
                fecha_nacimiento='$fecha',
                genero='$genero'
                WHERE id=$id;";

        return mysqli_query($db, $sql);
    } catch (\Throwable $th) {
        var_dump($th);
        return false;
    }
}

function eliminar_usuario($datos) {
    try {
        require __DIR__ . '/database.php';

        // Puede venir como array ($_POST) o directo
        $id = is_array($datos) ? (int)($datos['id'] ?? 0) : (int)$datos;

        $sql = "DELETE FROM usuarios WHERE id=$id;";
        return mysqli_query($db, $sql);
    } catch (\Throwable $th) {
        var_dump($th);
        return false;
    }
}