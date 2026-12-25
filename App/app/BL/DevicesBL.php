<?php
namespace AppBL;
require_once __DIR__ ."/../DAL/Entities/DevicesDAL.php";

use AppDAL ;

function getDevices(string $search = '', int $stateId = 0, int $limit = 10, int $offset = 0): array
{
    return AppDAL\getDevices($search, $stateId, $limit, $offset);
}

function getDeviceByID(int $id) : object | null
{
    return AppDAL\findDeviceById($id);
}

function addNewDevice(string $name, string $serialNumber,int $stateId,int $locationId,string &$errMsg) : int
{
    if(!validateDeviceRecord($name, $serialNumber,$stateId, $locationId,$errMsg)) return -1;
    
    return AppDAL\addNewDevice($name, $serialNumber, $stateId, $locationId);
}

function editDevice(int $id,string $Name,string $SerialNumber,int $StateId, int $LocationId,string &$errMsg) : bool
{
    if(!validateDeviceRecord( $id,$Name, $SerialNumber,$StateId,$LocationId ,$errMsg)) return false;

    return AppDAL\editDevice($id, $Name, $SerialNumber, $StateId,$LocationId);
}

function deleteDevice(int $id) : bool
{
    if(!AppDAL\isDeviceExistsById($id)) return false;

    return AppDAL\deleteDevice($id);
}

function validateDeviceRecord(int $deviceId = -1, string $name, string $serialNumber,int $stateId,int $locationId,string &$errMsg) :bool
{
     $errMsg = '';
    if (trim($name) === '' || trim($serialNumber) === '' || $stateId < 1 || $locationId < 1) {
        $errMsg = 'All device fields are required.'; return false;
    }
    if (AppDAL\isDeviceExistsBySerialNumber(trim($serialNumber),$deviceId)) {
        $errMsg = 'This serial number is already in use.'; return false;
    }
    if (!AppDAL\isLocationExists($locationId)) {
        $errMsg = 'Invalid location.'; return false;
    }
    if (!AppDAL\isDeviceStateExists($stateId)) {
        $errMsg = 'Invalid device status.'; return false;
    }
    return true;
}

function getDeviceStates() : array
{
    return AppDAL\getDeviceStates();
}
function countDevices(string $search = '', int $stateId = 0): int
{
    return AppDAL\countDevices($search, $stateId);
}

function getDeviceKPIs()
{
    return AppDAL\DeviceKPIs();
}