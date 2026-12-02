<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Conecta a tu archivo empleados.db y crea la tabla si no existe
$conexionBD = new PDO("sqlite:empleados.db");
$conexionBD->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conexionBD->exec("CREATE TABLE IF NOT EXISTS empleados (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    correo TEXT NOT NULL
)");

// Consulta un registro por ID
if (isset($_GET["consultar"])) {
    $stmt = $conexionBD->prepare("SELECT * FROM empleados WHERE id = ?");
    $stmt->execute([$_GET["consultar"]]);
    $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($empleados) > 0) {
        echo json_encode($empleados);
    } else {
        echo json_encode(["success" => 0]);
    }
    exit();
}

// Borra un registro por ID
if (isset($_GET["borrar"])) {
    $stmt = $conexionBD->prepare("DELETE FROM empleados WHERE id = ?");
    $resultado = $stmt->execute([$_GET["borrar"]]);
    if ($resultado) {
        echo json_encode(["success" => 1]);
    } else {
        echo json_encode(["success" => 0]);
    }
    exit();
}

// Inserta un nuevo registro
if (isset($_GET["insertar"])) {
    $data = json_decode(file_get_contents("php://input"));
    $nombre = $data->nombre ?? "";
    $correo = $data->correo ?? "";
    if ($correo != "" && $nombre != "") {
        $stmt = $conexionBD->prepare("INSERT INTO empleados(nombre, correo) VALUES(?, ?)");
        $stmt->execute([$nombre, $correo]);
        echo json_encode(["success" => 1]);
    } else {
        echo json_encode(["success" => 0]);
    }
    exit();
}

// Actualiza un registro
if (isset($_GET["actualizar"])) {
    $data = json_decode(file_get_contents("php://input"));
    $id = isset($data->id) ? $data->id : $_GET["actualizar"];
    $nombre = $data->nombre ?? "";
    $correo = $data->correo ?? "";
    
    $stmt = $conexionBD->prepare("UPDATE empleados SET nombre = ?, correo = ? WHERE id = ?");
    $stmt->execute([$nombre, $correo, $id]);
    echo json_encode(["success" => 1]);
    exit();
}

// Consulta todos los registros
$stmt = $conexionBD->query("SELECT * FROM empleados");
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (count($empleados) > 0) {
    echo json_encode($empleados);
} else {
    echo json_encode([["success" => 0]]);
}
?>
