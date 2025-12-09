<?php
    header('Content-Type: application/json');

    // Credenciales (Sin cambios)
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
    define('DB_DATABASE', 'example_tf');

    // Inicializamos el objeto final de respuesta
    $response = [
        "success" => false,
        "message" => "Ocurrió un error desconocido.",
        "Players" => [],
        "Items" => []
    ];

    $data = json_decode(file_get_contents("php://input"), true); 

    // --- 1. Obtener los parámetros de búsqueda de manera segura ---
    // Usaremos el campo 'Nombre' para buscar jugadores y 'Nombre_Item' para buscar items.
    // Si no se proporciona uno, se usa cadena vacía para que no se ejecute esa búsqueda.
    $nombre_player_a_buscar = isset($data['Nombre']) ? trim($data['Nombre']) : '';
    $nombre_item_a_buscar = isset($data['Nombre_Item']) ? trim($data['Nombre_Item']) : '';

    // Si no se proporcionó ningún parámetro de búsqueda
    if (empty($nombre_player_a_buscar) && empty($nombre_item_a_buscar)) {
        $response["success"] = true; // No es un error de BD
        $response["message"] = "Debe proporcionar 'Nombre' o 'Nombre_Item' para buscar.";
        echo json_encode($response);
        exit;
    }
    
    // --- 2. Create connection ---
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

    // Verificar la conexión
    if ($conn->connect_error) {
        $response["message"] = "Error de conexión a la BD: " . $conn->connect_error;
        die(json_encode($response));
    }
    
    $found_count = 0;

    //  BÚSQUEDA EN LA TABLA 'player' 
    if (!empty($nombre_player_a_buscar)) {
        $sql_player = "SELECT ID_Player, Nombre, Correo, Nivel_Cuenta, PartidasJugadas, Victorias FROM player WHERE Nombre = ?";
        $stmt_player = $conn->prepare($sql_player);

        if ($stmt_player !== false) {
            $stmt_player->bind_param("s", $nombre_player_a_buscar);
            $stmt_player->execute();
            $result_player = $stmt_player->get_result();
            
            if ($result_player->num_rows > 0) {
                while ($row = $result_player->fetch_assoc()) {
                    $response["Players"][] = [
                        "ID_Player"       => (string) $row['ID_Player'],
                        "Nombre"          => (string) $row['Nombre'],
                        "Correo"          => (string) $row['Correo'],
                        "Nivel_Cuenta"    => (string) $row['Nivel_Cuenta'],
                        "PartidasJugadas" => (string) $row['PartidasJugadas'],
                        "Victorias"       => (string) $row['Victorias']
                    ];
                    $found_count++;
                }
            }
            $stmt_player->close();
        } else {
             // Manejar el error de preparación de player (opcional)
             error_log("Error al preparar consulta Player: " . $conn->error);
        }
    }


    //  BÚSQUEDA EN LA TABLA Items
    if (!empty($nombre_item_a_buscar)) {
        $sql_item = "SELECT ID_Item, Nombre_Item, Rareza_Item, Item_Consumible FROM items WHERE Nombre_Item = ?";
        $stmt_item = $conn->prepare($sql_item);

        if ($stmt_item !== false) {
            $stmt_item->bind_param("s", $nombre_item_a_buscar);
            $stmt_item->execute();
            $result_item = $stmt_item->get_result();
            
            if ($result_item->num_rows > 0) {
                while ($row = $result_item->fetch_assoc()) {
                    $response["Items"][] = [
                        "ID_Item"         => (string) $row['ID_Item'],
                        "Nombre_Item"     => (string) $row['Nombre_Item'],
                        "Rareza_Item"     => (string) $row['Rareza_Item'],
                        "Item_Consumible" => (string) $row['Item_Consumible']
                    ];
                    $found_count++;
                }
            }
            $stmt_item->close();
        } else {
             // Manejar el error de preparación de item (opcional)
             error_log("Error al preparar consulta Item: " . $conn->error);
        }
    }


    //  CONSOLIDAR RESPUESTA FINAL
    
    $conn->close();

    if ($found_count > 0) {
        $response["success"] = true;
        $response["message"] = "Búsqueda completada. Se encontraron {$found_count} resultado(s).";
    } else {
        $response["success"] = true; // La consulta se ejecutó sin errores de BD
        $response["message"] = "Búsqueda completada. No se encontraron resultados.";
    }

    // 9. Devolver el JSON final
    echo json_encode($response);
?>