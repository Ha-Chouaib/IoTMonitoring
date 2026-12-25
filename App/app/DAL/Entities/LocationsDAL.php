<?php
namespace AppDAL;

use Exception;

function dbConnect()
{
    $config = require_once __DIR__ ."/../config/database.php";

   $conn = mysqli_connect($c["host"], $c['username'], $c['password'], $c['database']);
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

function getLocations():array
{
    try{
        $conn =  dbConnect();
        if (!$conn) throw new Exception('connot connect to db');

        $query = "SELECT * FROM Locations";
        $result = mysqli_query($conn, $query);

        return mysqli_fetch_all( $result, MYSQLI_ASSOC );

    
    }catch(Exception $e){return [];} finally{$conn->close(); mysqli_free_result($result);}


}

function getLocation(int $id):object | null
{
    try{
        $conn = dbConnect();
        if (!$conn) throw new Exception('connot connect to db');

        $query = "SELECT * FROM Locations WHERE LocationId = ?";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return  $stmt->get_result()->fetch_object(MYSQLI_ASSOC);

    
    }catch(Exception $e){return null;} finally{$conn->close(); mysqli_stmt_free_result($stmt);}

}
function isLocationExists(int $id):bool
{
    try{
        $conn =  dbConnect();
        if (!$conn) throw new Exception('connot connect to db');

        $query = "SELECT EXISTS ( SELECT 1 FROM Locations WHERE LocationId = ?)";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return (bool) $stmt->get_result()->fetch_row()[0] ?? 0;

    
    }catch(Exception $e){return false;} finally{$conn->close(); mysqli_stmt_free_result($stmt);}

}
function isLocationExistByName(string $name, int $excludedId =-1):bool
{
    try{
    $conn = dbConnect();
    if (!$conn) throw new Exception("connection failed");

    $query = "SELECT EXISTS(SELECT 1 FROM Locations WHERE Name = ? AND LocationId <> ?)";
    $stmt = mysqli_prepare($conn, $query);
    $stmt->bind_param("si", $name,$excludedId);
    $stmt->execute();

    return (bool) $stmt->get_result()->fetch_row()[0] ?? 0;

    }catch(Exception $e)
    {
        return false;
    }finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}
function addNewLocation(string $name, string $address, string $description):int
{
    try{
    $conn = dbConnect();
    $query = "INSERT INTO Locations(Name,Address,Description) VALUES(?,?,?)";
    $stmt = mysqli_prepare($conn, $query);
    $stmt->bind_param("sss", $name, $address, $description);
    $stmt->execute();
    return (int) mysqli_stmt_insert_id($stmt);
    }catch(Exception $e){ return -1;} finally{$conn->close(); mysqli_stmt_free_result($stmt);}
}

function editLocation(int $id, string $name, string $address, string $description):bool{

    try{
        $conn = dbConnect();
        $query = "UPDATE Locations SET Name = ? , Address = ? , Description = ? WHERE LocationId = ?";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("sssi", $name,$address, $description,$id);
        $stmt->execute();
        return (bool) mysqli_stmt_affected_rows($stmt)  > 0;
    }
}