using System.Collections;
using System.Text;
using UnityEngine;
using UnityEngine.Networking;

public class ReadDataManager : MonoBehaviour
{
    private readonly string SERVER_URL = "localhost:80/TF/";
    private readonly string READDATA_URL = "Utils/ReadData.php";
    private readonly string INSERTDATA_URL = "Utils/InsertData.php";
    //Player data
    public Player queryData;
    public Player resultData;
    //Item data
    public Item resultItemData;
    public Item queryItemData;
    //Logros data
    public PlayerLogros queryPlayerLogrosData;
    public PlayerLogros resultPlayerLogrosData;
    //Transacciones data
    public Transacciones queryTransaccionesData;
    public Transacciones resultTransaccionesData;
    //TiendaObjeto data
    public TiendaObjeto queryTiendaObjetoData;
    public TiendaObjeto resultTiendaObjetoData;
    //PaseDeBatalla data
    public PaseDeBatalla queryPaseDeBatallaData;
    public PaseDeBatalla resultPaseDeBatallaData;

    public bool hello;

    public void ReadDataMethod()
    {
        StartCoroutine(ReadPlayerLogrosConnection());
        StartCoroutine(ReadDataConnection());
        StartCoroutine(ReadItemConnection());
        StartCoroutine(ReadTransaccionesConnection());
        StartCoroutine(ReadTiendaObjetoConnection());
        StartCoroutine(ReadPaseDeBatallaConnection());
    }

    public void InsertDataMethod()
    {
        StartCoroutine(InsertDataConnection());
        StartCoroutine(InsertItemConnection());
        StartCoroutine(InsertPlayerLogrosConnection());
        StartCoroutine(InsertTransaccionesConnection());
        StartCoroutine(InsertTiendaObjetoConnection());
        StartCoroutine(InsertPaseDeBatallaConnection());
    }
    //////////////////////////////////////////////////////////////////////////////////////////////////
    //player read
    private IEnumerator ReadDataConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PlayersResponse resultDataResponse = JsonUtility.FromJson<PlayersResponse>(jsonResult);

        if (resultDataResponse.Players.Length > 0)
        {
            resultData = resultDataResponse.Players[0];
        }
    }
    //player insert
    private IEnumerator InsertDataConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PlayersResponse resultDataResponse = JsonUtility.FromJson<PlayersResponse>(jsonResult);
    }
    //////////////////////////////////////////////////////////////////////////////////////////////////
    //items read
    private IEnumerator ReadItemConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryItemData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        ItemsResponse resultDataResponse = JsonUtility.FromJson<ItemsResponse>(jsonResult);

        if (resultDataResponse.Items.Length > 0)
        {
            resultItemData = resultDataResponse.Items[0];
        }
    }
    //items insert
    private IEnumerator InsertItemConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryItemData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        ItemsResponse resultDataResponse = JsonUtility.FromJson<ItemsResponse>(jsonResult);
    }
    //////////////////////////////////////////////////////////////////////////////////////////////////
    //PlayerLogros
    private IEnumerator ReadPlayerLogrosConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryPlayerLogrosData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PlayerLogrosResponse resultDataResponse = JsonUtility.FromJson<PlayerLogrosResponse>(jsonResult);

        if (resultDataResponse.PlayerLogros.Length > 0)
        {
            resultPlayerLogrosData = resultDataResponse.PlayerLogros[0];
        }
    }
    //PlayerLogros inserts
    private IEnumerator InsertPlayerLogrosConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryItemData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PlayerLogrosResponse resultDataResponse = JsonUtility.FromJson<PlayerLogrosResponse>(jsonResult);

    }
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    private IEnumerator ReadTransaccionesConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryTransaccionesData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        TransaccionesResponse resultDataResponse = JsonUtility.FromJson<TransaccionesResponse>(jsonResult);

        if (resultDataResponse.Transacciones.Length > 0)
        {
            resultTransaccionesData = resultDataResponse.Transacciones[0];
        }
    }
    private IEnumerator InsertTransaccionesConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryTransaccionesData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        TransaccionesResponse resultDataResponse = JsonUtility.FromJson<TransaccionesResponse>(jsonResult);

    }
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    //Transacciones
    private IEnumerator ReadTiendaObjetoConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryTiendaObjetoData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        TiendaObjetosResponse resultDataResponse = JsonUtility.FromJson<TiendaObjetosResponse>(jsonResult);

        if (resultDataResponse.TiendaObjetos.Length > 0)
        {
            resultTiendaObjetoData = resultDataResponse.TiendaObjetos[0];
        }
    }
    private IEnumerator InsertTiendaObjetoConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryTiendaObjetoData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        TiendaObjetosResponse resultDataResponse = JsonUtility.FromJson<TiendaObjetosResponse>(jsonResult);

    }
    ///////////////////////////////////////////////////////////////////////////////////////////////////
    ///pase de batalla
    private IEnumerator ReadPaseDeBatallaConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{READDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryPaseDeBatallaData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PasesDeBatallaResponse resultDataResponse = JsonUtility.FromJson<PasesDeBatallaResponse>(jsonResult);

        if (resultDataResponse.PasesDeBatalla.Length > 0)
        {
            resultPaseDeBatallaData = resultDataResponse.PasesDeBatalla[0];
        }
    }
    private IEnumerator InsertPaseDeBatallaConnection()
    {
        string CONNECT_USER_PHP = $"{SERVER_URL}/{INSERTDATA_URL}";

        string jsonData = JsonUtility.ToJson(queryPaseDeBatallaData);
        byte[] jsonToSend = Encoding.UTF8.GetBytes(jsonData);

        UnityWebRequest request = new UnityWebRequest(CONNECT_USER_PHP, "POST");
        request.uploadHandler = new UploadHandlerRaw(jsonToSend);
        request.downloadHandler = new DownloadHandlerBuffer();
        request.SetRequestHeader("Content-Type", "application/json");

        yield return request.SendWebRequest();

        if (request.result == UnityWebRequest.Result.ConnectionError ||
            request.result == UnityWebRequest.Result.ProtocolError)
        {
            Debug.LogError("Error de Red (Unity): " + request.error);
        }

        Debug.Log(request.downloadHandler.text);

        string jsonResult = request.downloadHandler.text;
        PasesDeBatallaResponse resultDataResponse = JsonUtility.FromJson<PasesDeBatallaResponse>(jsonResult);

    }

}


[System.Serializable]
//Player class
public class Player
{
    public string ID_Player;
    public string Nombre;
    public string Correo;
    public string Nivel_Cuenta;
    public string PartidasJugadas;
    public string Victorias;
}

public class PlayersResponse
{
    public bool success;
    public string message;
    public Player[] Players;
}
[System.Serializable]
//Item class
public class Item
{
    public string ID_Item;
    public string Nombre_Item;
    public string Rareza_Item;
    public string Item_Consumible;
}
public class ItemsResponse
{
    public bool success;
    public string message;
    public Item[] Items;
}
[System.Serializable]
//PlayerLogros class
public class PlayerLogros
{
    public string id_Player;
    public string fecha_obtenido;
    public string descripcion;
}

public class PlayerLogrosResponse
{
    public bool success;
    public string message;
    public PlayerLogros[] PlayerLogros;
}
//Transacciones class
[System.Serializable]

public class Transacciones
{
    public string id_compra;
    public string id_Player;
    public string id_objeto;
    public string cantidad_vbucks;
    public string tipo_transaccion;
}
public class TransaccionesResponse
{
    public bool success;
    public string message;
    public Transacciones[] Transacciones;
}

[System.Serializable]
// TiendaObjeto class
public class TiendaObjeto
{
    public string id_objeto;
    public string nombre_objeto;
    public string tipo;
    public string rareza;
    public string descripcion;
}
public class TiendaObjetosResponse
{
    public bool success;
    public string message;
    public TiendaObjeto[] TiendaObjetos;
}
// PaseDeBatalla class
[System.Serializable]
public class PaseDeBatalla
{
    public string id_pase;
    public string temporada;
    public string precio_vbucks;
    public string fecha_inicio;
    public string fecha_fin;
}


public class PasesDeBatallaResponse
{
    public bool success;
    public string message;
    public PaseDeBatalla[] PasesDeBatalla;
}