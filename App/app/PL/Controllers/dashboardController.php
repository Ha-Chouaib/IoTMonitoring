<?php
require_once __DIR__ ."/../../BL/DevicesBL.php";
require_once __DIR__ ."/../../BL/LocationsBL.php";
use function AppBL\getDeviceKPIs;
use function AppDAL\countDevices;
use function LocationBL\getLocations;

$DeviceKPI =  getDeviceKPIs();  
$totalDevices = countDevices();
$locations =  getLocations();

$pageTitle = 'Dashboard';



