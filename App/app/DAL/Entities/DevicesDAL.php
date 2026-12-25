<?php
namespace AppDAL;
use Exception;
function deviceConnection(): \mysqli
{
    $c = require __DIR__ ."/../config/database.php";
    $db = mysqli_connect($c["host"], $c['username'], $c['password'], $c['database']);
    mysqli_set_charset($db, 'utf8mb4');
    return $db;
}
function deviceFilter(string $search, int $stateId): array
{
    $conditions = [];
    $types = '';
    $params = [];

    if ($search !== '') {
        $conditions[] = 'D.Name LIKE ?';
        $types .= 's';
        $params[] = '%' . $search . '%';
    }

    if ($stateId > 0) {
        $conditions[] = 'D.StateId = ?';
        $types .= 'i';$params[] = $stateId;
    }

    $where = '';

    if (!empty($conditions)) {
        $where = 'WHERE ' . implode(' AND ', $conditions);
    }

    return [$where, $types, $params];
}
function getDevices(string $search = '', int  $stateId = 0, int $limit = 10, int $offset = 0): array
{
   

    $searchLike = (string) '%'. $search . '%';
    $sql = "SELECT D.DeviceId, D.Name, D.SerialNumber, S.Name AS Status, L.Name AS Location
            FROM Devices D
            INNER JOIN DeviceStates S ON D.StateId = S.StateId
            INNER JOIN Locations L ON D.LocationId = L.LocationId
            WHERE (? = '' OR  D.Name LIKE ?) AND ( ? = 0 OR D.StateId = ? ) ORDER BY D.DeviceId  LIMIT ? OFFSET ?";
    $db = deviceConnection();
    try {
        
        $stmt = $db->prepare($sql);
      
        $stmt->bind_param("ssiiii", $search,$searchLike, $stateId,$stateId,$limit,$offset);
        $stmt->execute();
        try { return $stmt->get_result()->fetch_all(MYSQLI_ASSOC); }
        finally { $stmt->close(); }
    } finally { $db->close(); }
}
function addNewDevice(string $name, string $SerialNumber,int $StateId,int $LocationId): int{
    $config = require __DIR__ . "/../config/database.php";
    $conn = deviceConnection();

    try{
    
        $newId = -1;
        $query = "INSERT INTO Devices (Name, SerialNumber, StateId, LocationId) VALUES (?,?,?,?)";
        $statment = mysqli_prepare($conn, $query);

        if(!$statment) throw new Exception("connot connect the database");

        mysqli_stmt_bind_param($statment,"ssii",$name,$SerialNumber,$StateId,$LocationId );
        $newId = mysqli_stmt_execute($statment);

        if(!$newId) throw new Exception("No Result returned Operation failed");

        return $newId;

    }catch(Exception $e){
        echo"Error: ". $e->getMessage() ."";
        return -1;
    } finally{$conn->close(); mysqli_stmt_free_result($statment);}

}
function isDeviceExistsById(int $id): bool
{
    $config = require __DIR__ . "/../config/database.php";
      $conn = deviceConnection();
    try
    {
        $stmt = mysqli_prepare($conn,"SELECT EXISTS( SELECT 1 FROM Devices WHERE DeviceId = ?)");
        if(!$stmt) return false;
        $stmt->bind_param("i", $id);
        $stmt->execute();
    
        $row = $stmt->get_result()->fetch_row();
    
        return (bool)($row[0] ?? 0);
        
    }catch(Exception $e){
        echo "". $e->getMessage() ."";
        return false;
    }
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
   
}
function isDeviceExistsBySerialNumber(string $SerialNumber,int $excludedId = -1): bool
{
    $config = require __DIR__ . "/../config/database.php";
    $conn = deviceConnection(); 
    try{
    $stmt = mysqli_prepare($conn,"SELECT EXISTS(SELECT 1 FROM Devices WHERE SerialNumber = ? AND DeviceId <> ?)");
    $stmt->bind_param("si", $SerialNumber,$excludedId);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_row();
    return (bool)($row[0] ?? 0);

    }catch(Exception $e){

    echo "". $e->getMessage() ."";
    return false;

    }finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function findDeviceById(int $id):object | null
{
       
    $config = require __DIR__ . "/../config/database.php";
      $conn = deviceConnection();

    try{
        $stmt = mysqli_prepare($conn,"SELECT * FROM Devices WHERE DeviceId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $device = $stmt->get_result()->fetch_object();

      return $device ?: null;

    }catch(Exception $e){ return null;}
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function findDeviceBySerial(string $SerialNumber):object | null
{
    $config = require __DIR__ . "/../config/database.php";
     
    try
    {
        $conn = deviceConnection();
        $stmt = mysqli_prepare($conn,"SELECT * FROM Devices where SerialNumber = ?");
        $stmt->bind_param("s", $SerialNumber);
        $stmt->execute();

        $device = $stmt->get_result()->fetch_object();
        return $device ?: null;
    }catch(Exception $e){return null;}
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function EditDevice(int $id,string $Name,string $SerialNumber,int $StateId, int $LocationId):bool{
$config = require __DIR__ . "/../config/database.php";
     
    try{

     $conn = deviceConnection();

        $stmt = mysqli_prepare($conn,"UPDATE Devices SET Name =?,SerialNumber=?,StateId=?,LocationId = ?   where DeviceId=? ");
        $stmt->bind_param("ssiii",$Name, $SerialNumber, $StateId, $LocationId,$id);
        $stmt->execute();

        $updated  = $stmt->affected_rows > 0;
        return $updated;

    }catch(Exception $e){return false;}
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function deleteDevice(int $id):bool
{
    $config = require __DIR__ . "/../config/database.php";
    try{
        $conn = deviceConnection();

        if(!$conn) throw new Exception("couldn't connect to database");

        $stmt = mysqli_prepare($conn,"DELETE FROM Devices WHERE DeviceId = ?");
        $stmt->bind_param("i",$id);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;
        return $deleted;

    }catch(Exception $e){return false;}
    finally{$conn->close();}
}
function getDeviceStates():array
{
    $config = require __DIR__ . "/../config/database.php";

    try{
    $conn = deviceConnection();
    if(!$conn) throw new Exception('db connection failed!');

    $result = mysqli_query($conn,"SELECT * FROM DeviceStates");
    if(!$result) throw new Exception("The query not sent successfully");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);

    }catch(Exception $e){return [];}finally{$conn->close(); mysqli_free_result($result);}
}
function getDeviceState(int $id):object | null
{
    $config = require __DIR__ . "/../config/database.php";
    try{
        $conn = deviceConnection();

        if(!$conn) throw new Exception("couldn't connect to database");

        $stmt = mysqli_prepare($conn,"SELECT * FROM DeviceStates WHERE StateId = ?");
        $stmt->bind_param("i",$id);
        $stmt->execute();

      $status = $stmt->get_result()->fetch_object();

      return $status?:null;

    }catch(Exception $e){return null;}
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function  isDeviceStateExists(int $id):bool
{
    $config = require __DIR__ . "/../config/database.php";
    try{
        $conn = deviceConnection();

        if(!$conn) throw new Exception("couldn't connect to database");

        $stmt = mysqli_prepare($conn,"SELECT EXISTS(SELECT 1 FROM DeviceStates WHERE StateId = ?)");
        $stmt->bind_param("i",$id);
        $stmt->execute();

      $exists = (bool) $stmt->get_result()->fetch_row()[0] ?? 0;

      return $exists;

    }catch(Exception $e){return false;}
    finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function countDevices(string $search = '', int $stateId = 0): int
{
   
    $db = deviceConnection();
       try {
        $sql = "SELECT COUNT(*) FROM Devices D
                INNER JOIN DeviceStates S ON D.StateId = S.StateId
                INNER JOIN Locations L ON D.LocationId = L.LocationId  WHERE (? = '' OR  D.Name LIKE ?) AND ( ? = 0 OR D.StateId = ? ) ";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssii", $search,$search, $stateId,$stateId);
        $stmt->execute();
        try { return (int)$stmt->get_result()->fetch_row()[0]; }
        finally { $stmt->close(); }
    } finally { $db->close(); }
}
function DeviceKPIs() :array
{
    try{
        $conn = deviceConnection();
        $query = " SELECT COUNT(*) AS DeviceCount, S.Name As Status FROM Devices AS D INNER JOIN DeviceStates As S ON D.StateId = S.StateId GROUP BY D.StateId";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){

            return mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
        throw new Exception("No result returned!");
    }catch(Exception $e){
        return [];
    }finally{$conn->close(); }
   

}