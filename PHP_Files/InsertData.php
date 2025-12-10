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
    "Items" => [],
    "TiendaObjetos" => [],
    "PlayerLogros" => [],
    "Transacciones" => [],
    "PasesDeBatalla" => []
];

$data = json_decode(file_get_contents("php://input"), true);

//-------------------------- PLAYER --------------------------
$idPlayer = $data['ID_Player'] ?? null;
$nombre = $data['Nombre'] ?? null;
$correo = $data['Correo'] ?? null;
$nivel = $data['Nivel_Cuenta'] ?? null;
$partidas = $data['PartidasJugadas'] ?? null;
$victorias = $data['Victorias'] ?? null;

//-------------------------- ITEM ----------------------------
$idItem = $data['ID_Item'] ?? null;
$nombreItem = $data['Nombre_Item'] ?? null;
$rarezaItem = $data['Rareza_Item'] ?? null;
$itemConsumible = $data['Item_Consumible'] ?? null;

//-------------------------- TIENDA OBJETO -------------------------
$idObjeto = $data['id_objeto'] ?? null; // Generalmente autoincrement, así que puedes NO enviarlo
$nombreObjeto = $data['nombre_objeto'] ?? null;
$tipoObjeto = $data['tipo'] ?? null;
$rarezaObjeto = $data['rareza'] ?? null;
$descObjeto = $data['descripcion'] ?? null;

//-------------------------- PLAYER LOGROS -------------------------
$logro_idPlayer = $data['id_Player'] ?? null;
$logro_fecha = $data['fecha_obtenido'] ?? null;
$logro_desc = $data['descripcion'] ?? null;

//-------------------------- TRANSACCIONES -------------------------
$idCompra = $data['id_compra'] ?? null;
$tr_idPlayer = $data['id_Player'] ?? null;
$tr_idObjeto = $data['id_objeto'] ?? null;
$tr_vbucks = $data['cantidad_vbucks'] ?? null;
$tr_tipo = $data['tipo_transaccion'] ?? null;

//-------------------------- PASES DE BATALLA ----------------------
$idPase = $data['id_pase'] ?? null;
$temporada = $data['temporada'] ?? null;
$precioVbucks = $data['precio_vbucks'] ?? null;
$fechaInicio = $data['fecha_inicio'] ?? null;
$fechaFin = $data['fecha_fin'] ?? null;

//---------- CONEXIÓN ----------
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if ($conn->connect_error) {
    $response["message"] = "Error de conexión a la BD: " . $conn->connect_error;
    echo json_encode($response);
    exit;
}

//-------------------------- PLAYER --------------------------
if ($idPlayer && $nombre) {
    $sql = "INSERT INTO player (ID_Player, Nombre, Correo, Nivel_Cuenta, PartidasJugadas, Victorias) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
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
            $response["message"] .= " Error al insertar jugador: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta jugador: " . $conn->error;
    }
}

//-------------------------- ITEM ----------------------------
if ($idItem && $nombreItem && $rarezaItem !== null && $itemConsumible !== null) {
    $sql = "INSERT INTO items (ID_Item, Nombre_Item, Rareza_Item, Item_Consumible) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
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
            $response["message"] .= " Error al insertar item: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta item: " . $conn->error;
    }
}

//-------------------------- TIENDA OBJETOS -------------------------
if ($nombreObjeto && $tipoObjeto && $rarezaObjeto !== null && $descObjeto !== null) {
    $sql = "INSERT INTO tiendaobjetos (nombre_objeto, tipo, rareza, descripcion) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssss", $nombreObjeto, $tipoObjeto, $rarezaObjeto, $descObjeto);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Objeto de tienda '{$nombreObjeto}' insertado correctamente.";
            $response["TiendaObjetos"][] = [
                "nombre_objeto" => $nombreObjeto,
                "tipo" => $tipoObjeto,
                "rareza" => $rarezaObjeto,
                "descripcion" => $descObjeto
            ];
        } else {
            $response["message"] .= " Error al insertar objeto de tienda: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta tiendaobjetos: " . $conn->error;
    }
}

//-------------------------- PLAYER LOGROS -------------------------
if ($logro_idPlayer && $logro_desc) {
    // fecha_obtenido puede ignorarse y dejar default, o asignarse. Si la envías, úsala
    if ($logro_fecha) {
        $sql = "INSERT INTO playerlogros (id_Player, fecha_obtenido, descripcion) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $logro_idPlayer, $logro_fecha, $logro_desc);
    } else {
        $sql = "INSERT INTO playerlogros (id_Player, descripcion) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $logro_idPlayer, $logro_desc);
    }
    if ($stmt) {
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Logro insertado correctamente.";
            $response["PlayerLogros"][] = [
                "id_Player" => $logro_idPlayer,
                "fecha_obtenido" => $logro_fecha,
                "descripcion" => $logro_desc
            ];
        } else {
            $response["message"] .= " Error al insertar logro: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta playerlogros: " . $conn->error;
    }
}

//-------------------------- TRANSACCIONES -------------------------
if ($tr_idPlayer && $tr_idObjeto && $tr_vbucks !== null && $tr_tipo) {
    $sql = "INSERT INTO transacciones (id_Player, id_objeto, cantidad_vbucks, tipo_transaccion) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssis", $tr_idPlayer, $tr_idObjeto, $tr_vbucks, $tr_tipo);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Transacción insertada correctamente.";
            $response["Transacciones"][] = [
                "id_Player" => $tr_idPlayer,
                "id_objeto" => $tr_idObjeto,
                "cantidad_vbucks" => $tr_vbucks,
                "tipo_transaccion" => $tr_tipo
            ];
        } else {
            $response["message"] .= " Error al insertar transacción: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta transacciones: " . $conn->error;
    }
}

//-------------------------- PASES DE BATALLA ----------------------
if ($idPase && $temporada && $precioVbucks !== null && $fechaInicio && $fechaFin) {
    $sql = "INSERT INTO pasesdebatalla (id_pase, temporada, precio_vbucks, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssiss", $idPase, $temporada, $precioVbucks, $fechaInicio, $fechaFin);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] .= " Pase de batalla '{$temporada}' insertado correctamente.";
            $response["PasesDeBatalla"][] = [
                "id_pase" => $idPase,
                "temporada" => $temporada,
                "precio_vbucks" => $precioVbucks,
                "fecha_inicio" => $fechaInicio,
                "fecha_fin" => $fechaFin
            ];
        } else {
            $response["message"] .= " Error al insertar pase de batalla: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $response["message"] .= " Error al preparar consulta pasesdebatalla: " . $conn->error;
    }
}

$conn->close();

echo json_encode($response);
?>