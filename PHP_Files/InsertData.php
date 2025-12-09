<?php
header('Content-Type: application/json');

// Credenciales
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'example_tf');

$response = [
    "success" => false,
    "message" => "Ocurrió un error desconocido.",
    "Players" => [],
    "Items" => []
];

$data = json_decode(file_get_contents("php://input"), true);

// Player
$idPlayer = $data['ID_Player'] ?? null;
$nombre = $data['Nombre'] ?? null;
$correo = $data['Correo'] ?? null;
$nivel = $data['Nivel_Cuenta'] ?? null;
$partidas = $data['PartidasJugadas'] ?? null;
$victorias = $data['Victorias'] ?? null;

// Item
$idItem = $data['ID_Item'] ?? null;
$nombreItem = $data['Nombre_Item'] ?? null;
$rarezaItem = $data['Rareza_Item'] ?? null;
$itemConsumible = $data['Item_Consumible'] ?? null;

// Create connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if ($conn->connect_error) {
    $response["message"] = "Error de conexión a la BD: " . $conn->connect_error;
    echo json_encode($response);
    exit;
}

// Insertar player solo si hay datos
if ($idPlayer && $nombre) {
    $sql = "INSERT INTO player (ID_Player, Nombre, Correo, Nivel_Cuenta, PartidasJugadas, Victorias) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $response["message"] .= " Error al preparar la consulta de jugador: " . $conn->error;
    } else {
        $stmt->bind_param("ssssss", $idPlayer, $nombre, $correo, $nivel, $partidas, $victorias);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Jugador '{$nombre}' insertado correctamente.";
            $response["Players"][] = [
                "ID_Player" => $idPlayer,
                "Nombre" => $nombre,
                "Correo" => $correo,
                "Nivel_Cuenta" => $nivel,
                "PartidasJugadas" => $partidas,
                "Victorias" => $victorias
            ];
        } else {
            $response["message"] .= " Error al insertar el jugador: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Insertar item solo si hay datos
if ($idItem && $nombreItem && $rarezaItem !== null && $itemConsumible !== null) {
    $sql = "INSERT INTO items (ID_Item, Nombre_Item, Rareza_Item, Item_Consumible) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        $response["message"] .= " Error al preparar la consulta de ítem: " . $conn->error;
    } else {
        $stmt->bind_param("ssss", $idItem, $nombreItem, $rarezaItem, $itemConsumible);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Ítem '{$nombreItem}' insertado correctamente.";
            $response["Items"][] = [
                "ID_Item" => $idItem,
                "Nombre_Item" => $nombreItem,
                "Rareza_Item" => $rarezaItem,
                "Item_Consumible" => $itemConsumible
            ];
        } else {
            $response["message"] .= " Error al insertar el ítem: " . $stmt->error;
        }
        $stmt->close();
    }
}

$conn->close();

echo json_encode($response);
?>