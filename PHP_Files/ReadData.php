<?php
header('Content-Type: application/json');

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_DATABASE', 'example_tf');

$response = [
    "success" => false,
    "message" => "Ocurrió un error desconocido.",
    "Players" => [],
    "Items" => [],
    "PlayerLogros" => [],
    "TiendaObjetos" => [],
    "PasesDeBatalla" => [],
    "Transacciones" => []
];

$data = json_decode(file_get_contents("php://input"), true);

// Parámetros de búsqueda
$nombre_player_a_buscar       = isset($data['Nombre'])         ? trim($data['Nombre'])         : '';
$nombre_item_a_buscar         = isset($data['Nombre_Item'])    ? trim($data['Nombre_Item'])    : '';
$nombre_logros_a_buscar       = isset($data['id_Player'])      ? trim($data['id_Player'])      : '';
$nombre_tienda_a_buscar       = isset($data['nombre_objeto'])  ? trim($data['nombre_objeto'])  : '';
$nombre_PasesDeBatalla_a_buscar = isset($data['temporada'])    ? trim($data['temporada'])      : '';
$nombre_transacciones_a_buscar  = isset($data['id_compra'])    ? trim($data['id_compra'])      : '';

if (empty($nombre_player_a_buscar) && empty($nombre_item_a_buscar) &&
    empty($nombre_logros_a_buscar) && empty($nombre_tienda_a_buscar) &&
    empty($nombre_PasesDeBatalla_a_buscar) && empty($nombre_transacciones_a_buscar)) {
    $response["success"] = true;
    $response["message"] = "Debe proporcionar algún parámetro para buscar.";
    echo json_encode($response);
    exit;
}

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
if ($conn->connect_error) {
    $response["message"] = "Error de conexión a la BD: " . $conn->connect_error;
    die(json_encode($response));
}
$found_count = 0;

// PLAYER
if (!empty($nombre_player_a_buscar)) {
    $sql_player = "SELECT ID_Player, Nombre, Correo, Nivel_Cuenta, PartidasJugadas, Victorias FROM player WHERE Nombre = ?";
    $stmt_player = $conn->prepare($sql_player);
    if ($stmt_player !== false) {
        $stmt_player->bind_param("s", $nombre_player_a_buscar);
        $stmt_player->execute();
        $result_player = $stmt_player->get_result();
        while ($row = $result_player->fetch_assoc()) {
            $response["Players"][] = [
                "ID_Player"       => (string)$row['ID_Player'],
                "Nombre"          => (string)$row['Nombre'],
                "Correo"          => (string)$row['Correo'],
                "Nivel_Cuenta"    => (string)$row['Nivel_Cuenta'],
                "PartidasJugadas" => (string)$row['PartidasJugadas'],
                "Victorias"       => (string)$row['Victorias']
            ];
            $found_count++;
        }
        $stmt_player->close();
    } else { error_log("Error al preparar PLAYER: " . $conn->error); }
}

// ITEMS
if (!empty($nombre_item_a_buscar)) {
    $sql_item = "SELECT ID_Item, Nombre_Item, Rareza_Item, Item_Consumible FROM items WHERE Nombre_Item = ?";
    $stmt_item = $conn->prepare($sql_item);
    if ($stmt_item !== false) {
        $stmt_item->bind_param("s", $nombre_item_a_buscar);
        $stmt_item->execute();
        $result_item = $stmt_item->get_result();
        while ($row = $result_item->fetch_assoc()) {
            $response["Items"][] = [
                "ID_Item"         => (string)$row['ID_Item'],
                "Nombre_Item"     => (string)$row['Nombre_Item'],
                "Rareza_Item"     => (string)$row['Rareza_Item'],
                "Item_Consumible" => (string)$row['Item_Consumible']
            ];
            $found_count++;
        }
        $stmt_item->close();
    } else { error_log("Error al preparar ITEMS: " . $conn->error); }
}

// TIENDAOBJETOS
if (!empty($nombre_tienda_a_buscar)) {
    $sql_tienda = "SELECT id_objeto, nombre_objeto, tipo, rareza, descripcion FROM tiendaobjetos WHERE nombre_objeto = ?";
    $stmt_tienda = $conn->prepare($sql_tienda);
    if ($stmt_tienda !== false) {
        $stmt_tienda->bind_param("s", $nombre_tienda_a_buscar);
        $stmt_tienda->execute();
        $result_tienda = $stmt_tienda->get_result();
        while ($row = $result_tienda->fetch_assoc()) {
            $response["TiendaObjetos"][] = [
                "id_objeto"      => (string)$row['id_objeto'],
                "nombre_objeto"  => (string)$row['nombre_objeto'],
                "tipo"           => (string)$row['tipo'],
                "rareza"         => (string)$row['rareza'],
                "descripcion"    => (string)$row['descripcion']
            ];
            $found_count++;
        }
        $stmt_tienda->close();
    } else { error_log("Error al preparar TIENDAOBJETOS: " . $conn->error); }
}

// PASES DE BATALLA
if (!empty($nombre_PasesDeBatalla_a_buscar)) {
    $sql_pases = "SELECT id_pase, temporada, precio_vbucks, fecha_inicio, fecha_fin FROM pasesdebatalla WHERE temporada = ?";
    $stmt_pases = $conn->prepare($sql_pases);
    if ($stmt_pases !== false) {
        $stmt_pases->bind_param("s", $nombre_PasesDeBatalla_a_buscar);
        $stmt_pases->execute();
        $result_pases = $stmt_pases->get_result();
        while ($row = $result_pases->fetch_assoc()) {
            $response["PasesDeBatalla"][] = [
                "id_pase"        => (string)$row['id_pase'],
                "temporada"      => (string)$row['temporada'],
                "precio_vbucks"  => (string)$row['precio_vbucks'],
                "fecha_inicio"   => (string)$row['fecha_inicio'],
                "fecha_fin"      => (string)$row['fecha_fin']
            ];
            $found_count++;
        }
        $stmt_pases->close();
    } else { error_log("Error al preparar PASESDEBATALLA: " . $conn->error); }
}

// TRANSACCIONES
if (!empty($nombre_transacciones_a_buscar)) {
    $sql_transacciones = "SELECT id_compra, id_Player, id_objeto, cantidad_vbucks, tipo_transaccion FROM transacciones WHERE id_compra = ?";
    $stmt_transacciones = $conn->prepare($sql_transacciones);
    if ($stmt_transacciones !== false) {
        $stmt_transacciones->bind_param("s", $nombre_transacciones_a_buscar);
        $stmt_transacciones->execute();
        $result_transacciones = $stmt_transacciones->get_result();
        while ($row = $result_transacciones->fetch_assoc()) {
            $response["Transacciones"][] = [
                "id_compra"        => (string)$row['id_compra'],
                "id_Player"        => (string)$row['id_Player'],
                "id_objeto"        => (string)$row['id_objeto'],
                "cantidad_vbucks"  => (string)$row['cantidad_vbucks'],
                "tipo_transaccion" => (string)$row['tipo_transaccion']
            ];
            $found_count++;
        }
        $stmt_transacciones->close();
    } else { error_log("Error al preparar TRANSACCIONES: " . $conn->error); }
}

// PLAYERLOGROS
if (!empty($nombre_logros_a_buscar)) {
    $sql_logros = "SELECT id_Player, fecha_obtenido, descripcion FROM playerlogros WHERE id_Player = ?";
    $stmt_logros = $conn->prepare($sql_logros);
    if ($stmt_logros !== false) {
        $stmt_logros->bind_param("s", $nombre_logros_a_buscar);
        $stmt_logros->execute();
        $result_logros = $stmt_logros->get_result();
        while ($row = $result_logros->fetch_assoc()) {
            $response["PlayerLogros"][] = [
                "id_Player"       => (string)$row['id_Player'],
                "fecha_obtenido"  => (string)$row['fecha_obtenido'],
                "descripcion"     => (string)$row['descripcion']
            ];
            $found_count++;
        }
        $stmt_logros->close();
    } else { error_log("Error al preparar PLAYERLOGROS: " . $conn->error); }
}

$conn->close();

if ($found_count > 0) {
    $response["success"] = true;
    $response["message"] = "Búsqueda completada. Se encontraron {$found_count} resultado(s).";
} else {
    $response["success"] = true;
    $response["message"] = "Búsqueda completada. No se encontraron resultados.";
}

echo json_encode($response);
?>