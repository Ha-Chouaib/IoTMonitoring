<?php

use function AppBL\{
    getDevices,
    getDeviceStates,
    getDeviceByID,
    addNewDevice,
    editDevice,
    deleteDevice,
    countDevices
};

use function LocationBL\getLocations;

require __DIR__ . "/../../BL/DevicesBL.php";
require __DIR__ . "/../../BL/LocationsBL.php";


function deviceInt($value): int
{
    if (!is_scalar($value)) {
        return 0;
    }

    $n = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $n === false ? 0 : $n;
}

$search = is_string($_GET['search'] ?? null) ? trim($_GET['search']): '';

$stateFilter = deviceInt($_GET['status'] ?? 0);

$currentPage = max(1, deviceInt($_GET['p'] ?? 1));

$perPage = 10;

$action = is_string($_GET['action'] ?? null) ? $_GET['action']: '';

$id = deviceInt($_GET['id'] ?? 0);

$error = '';
$device = null;

$values = ['name' => '','serial' => '','state_id' => '','location_id' => ''];

$devices = [];
$deviceStates = [];
$locations = [];

$total = 0;
$pages = 1;

$flash = $_SESSION['device_flash'] ?? '';

unset($_SESSION['device_flash']);


try {


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if ($action === 'delete') {

            if ($id > 0 && deleteDevice($id)) {
                $_SESSION['device_flash'] = 'Device deleted.';
                header('Location: index.php?page=devices&search='. urlencode($search). '&status=' . $stateFilter. '&p=' . $currentPage,true,303);
                exit;
            }
            $error = 'Device not found or could not be deleted.';
        }

        elseif ($action === 'create' || $action === 'edit') {

            foreach ($values as $key => $unused) {

                $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
            }

            $stateId = deviceInt($values['state_id']);

            $locationId = deviceInt($values['location_id']);

            if ($action === 'create') 
                $ok = addNewDevice($values['name'],$values['serial'],$stateId,$locationId,$error) > 0;

             else 
                $ok = $id > 0 && editDevice($id,$values['name'],$values['serial'],$stateId,$locationId,$error);
            

            if ($ok) {

                $_SESSION['device_flash'] = $action === 'create'? 'Device created.': 'Device updated.';

                header('Location: index.php?page=devices&search='. urlencode($search). '&status=' . $stateFilter. '&p=' . $currentPage,true,303);

                exit;
            }

            if ($error === '') $error = 'Operation failed.';

        } else {

            $error = 'Unknown action.';
        }
    }



    if (in_array($action, ['edit', 'delete'], true)) {

        $device = $id > 0? getDeviceByID($id): null;

        if (!$device) {

            $error = 'Device not found.';
            $action = '';

        } elseif (
            $action === 'edit'
            && $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {

            $values = ['name' => $device->Name,'serial' => $device->SerialNumber,'state_id' => $device->StateId,'location_id' => $device->LocationId];
        }
    }


    $deviceStates = getDeviceStates();

    if (in_array($action, ['create', 'edit'], true))   $locations = getLocations();

    $total = countDevices($search, $stateFilter);

    $pages = max(1,(int) ceil($total / $perPage));

    $currentPage = min($currentPage, $pages);


    $devices = getDevices( $search,$stateFilter,$perPage,($currentPage - 1) * $perPage);


} catch (\Throwable $e) {

    error_log('Device module: ' . $e->getMessage());

    $error = 'Something went wrong. Check the PHP error log.'.$e->getMessage();

}
