<?php

use function LocationBL\{getLocations, getLocation,addNewLocation,editLocation};
require __DIR__ ."/../../BL/LocationsBL.php";

$error = "";

$locations= [];
$location = null;

try{

    $locations = getLocations();


}catch(Exception $e)
{
    $error = 'Something went wrong. Check the PHP error log.'.$e->getMessage();
}finally{

}