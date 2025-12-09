using System.Text;
using System.Collections;
using UnityEngine;
using UnityEngine.Networking;

public class ReadDataManager : MonoBehaviour
{
    private readonly string SERVER_URL = "localhost:80/TF/";
    private readonly string READDATA_URL = "Utils/ReadData.php";
    private readonly string INSERTDATA_URL = "Utils/InsertData.php";

    public Player queryData;
    public Player resultData;
    public Item resultItemData;
    public Item queryItemData;

    public bool hello;

    public void ReadDataMethod()
    {
        StartCoroutine(ReadDataConnection());
        StartCoroutine(ReadItemConnection());
    }

    public void InsertDataMethod()
    {
        StartCoroutine(InsertDataConnection());
        StartCoroutine(InsertItemConnection());
    }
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
}

[System.Serializable]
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