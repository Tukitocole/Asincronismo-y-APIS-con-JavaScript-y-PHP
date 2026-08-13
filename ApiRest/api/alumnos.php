<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexion.php";

$metodo = $_SERVER["REQUEST_METHOD"];

if ($metodo === "GET") {

    if (isset($_GET["id"])) {
        $id = intval($_GET["id"]);
        $resultado = $conn->query("SELECT * FROM alumnos WHERE id = $id");

        if ($resultado && $resultado->num_rows > 0) {
            echo json_encode(["ok" => true, "alumno" => $resultado->fetch_assoc()]);
        } else {
            http_response_code(404);
            echo json_encode(["ok" => false, "mensaje" => "Alumno no encontrado"]);
        }

    } else {
        $resultado = $conn->query("SELECT * FROM alumnos");
        $alumnos = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $alumnos[] = $fila;
            }
        }

        echo json_encode(["ok" => true, "alumnos" => $alumnos]);
    }

} elseif ($metodo === "POST") {

    $datos = json_decode(file_get_contents("php://input"), true);

    if (!isset($datos["nombre"], $datos["apellido"], $datos["dni"], $datos["curso"])) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Faltan datos obligatorios"]);
        exit;
    }

    $nombre = $conn->real_escape_string($datos["nombre"]);
    $apellido = $conn->real_escape_string($datos["apellido"]);
    $dni = $conn->real_escape_string($datos["dni"]);
    $curso = $conn->real_escape_string($datos["curso"]);
    $asistencia = isset($datos["asistencia"]) ? floatval($datos["asistencia"]) : 100.00;

    $sql = "INSERT INTO alumnos (nombre, apellido, dni, curso, asistencia)
            VALUES ('$nombre', '$apellido', '$dni', '$curso', $asistencia)";

    if ($conn->query($sql)) {
        http_response_code(201);
        echo json_encode([
            "ok" => true,
            "mensaje" => "Alumno creado correctamente",
            "id" => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["ok" => false, "mensaje" => "Error al crear alumno", "error" => $conn->error]);
    }

} elseif ($metodo === "PUT") {

    if (!isset($_GET["id"])) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Debe indicar el ID del alumno"]);
        exit;
    }

    $id = intval($_GET["id"]);
    $datos = json_decode(file_get_contents("php://input"), true);

    if (!$datos) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Datos inválidos"]);
        exit;
    }

    $campos = [];

    if (isset($datos["nombre"])) {
        $campos[] = "nombre = '" . $conn->real_escape_string($datos["nombre"]) . "'";
    }

    if (isset($datos["apellido"])) {
        $campos[] = "apellido = '" . $conn->real_escape_string($datos["apellido"]) . "'";
    }

    if (isset($datos["dni"])) {
        $campos[] = "dni = '" . $conn->real_escape_string($datos["dni"]) . "'";
    }

    if (isset($datos["curso"])) {
        $campos[] = "curso = '" . $conn->real_escape_string($datos["curso"]) . "'";
    }

    if (isset($datos["asistencia"])) {
        $campos[] = "asistencia = " . floatval($datos["asistencia"]);
    }

    if (count($campos) === 0) {
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "No hay datos para modificar"]);
        exit;
    }

    $sql = "UPDATE alumnos SET " . implode(", ", $campos) . " WHERE id = $id";

    if ($conn->query($sql)) {
        echo json_encode(["ok" => true, "mensaje" => "Alumno actualizado correctamente"]);
    } else {
        http_response_code(500);
        echo json_encode(["ok" => false, "mensaje" => "Error al actualizar alumno", "error" => $conn->error]);
    }

} else {
    http_response_code(405);
    echo json_encode(["ok" => false, "mensaje" => "Método HTTP no permitido"]);
}

$conn->close();
