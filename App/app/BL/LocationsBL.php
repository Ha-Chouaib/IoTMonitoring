<?php
namespace LocationBL;
require __DIR__."/../DAL/Entities/LocationsDAL.php";
use AppDAL;
use function AppDAL\isLocationExistByName;
function getLocations(): array
{
    return  AppDAL\getLocations();
}

function getLocation(int $id) : object | null
{
    return AppDAL\getLocation($id);
}

function isLocationExists(int $id): bool
{
    return AppDAL\isLocationExists($id);
}

function addNewLocation(string $name, string $address, string $description,string &$errMsg) : int
{
    if(!validateLocation($name, $address, $description, $errMsg)) return -1;

    return AppDAL\addNewLocation($name, $address, $description);
    
}

function validateLocation(int $id = -1, string $name, string $address, string $description,string &$errMsg) : bool
{
    if(empty(trim( $name)) || empty(trim( $address )) || empty(trim( $description))) {$errMsg  = "all fields are required! please fill them all"; return false;}
    if(AppDAL\isLocationExistByName(trim( $name),$id)){ $errMsg ="The Location name is already in use!"; return false;}
    $errMsg="";
    return true;
}