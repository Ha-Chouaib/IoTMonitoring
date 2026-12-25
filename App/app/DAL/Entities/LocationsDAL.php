<?php
namespace AppDAL;

use Exception;

function getLocations():array
{
    $config = require __DIR__ ."/../config/database.php";
    try{
        $conn =  mysqli_connect($config['host'],$config['username'],$config['password'],$config['database']);
        if (!$conn) throw new Exception('connot connect to db');

        $query = "SELECT * FROM Locations";
        $result = mysqli_query($conn, $query);

        return mysqli_fetch_all( $result, MYSQLI_ASSOC );

    
    }catch(Exception $e){return [];} finally{$conn->close(); mysqli_free_result($result);}


}

function getLocation(int $id):object | null
{
    $config = require __DIR__ ."/../config/database.php";
    try{
        $conn =  mysqli_connect($config['host'],$config['username'],$config['password'],$config['database']);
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
      $config = require __DIR__ ."/../config/database.php";
    try{
        $conn =  mysqli_connect($config['host'],$config['username'],$config['password'],$config['database']);
        if (!$conn) throw new Exception('connot connect to db');

        $query = "SELECT EXISTS ( SELECT 1 FROM Locations WHERE LocationId = ?)";
        $stmt = mysqli_prepare($conn, $query);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return (bool) $stmt->get_result()->fetch_row()[0] ?? 0;

    
    }catch(Exception $e){return false;} finally{$conn->close(); mysqli_stmt_free_result($stmt);}

}