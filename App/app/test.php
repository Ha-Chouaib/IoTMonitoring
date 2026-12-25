<?php 
namespace AppPL;
require_once __DIR__ . "/BL/DevicesBL.php"; 
use AppBL as DeviceBL;
?>



<?php function displayDevices(): void { ?>
    <?php $devices = DeviceBL\getDevices();  ?>

    <?php if ( count($devices) <= 0) : ?>
        <p>No devices found.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Serial Number</th>
                    <th>State ID</th>
                    <th>Location ID</th>
                </tr>
            </thead>
            <tbody>
                
                <?php foreach( $devices as $device ): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)($device["DeviceId"] ?? '---')) ?></td>
                        <td><?= htmlspecialchars((string)($device["Name"] ?? '---')) ?></td>
                        <td><?= htmlspecialchars((string)($device["Status"] ?? '---')) ?></td>
                        <td><?= htmlspecialchars((string)($device["Location"] ?? '---')) ?></td>
                        <td><?= htmlspecialchars((string)($device["SerialNumber"] ?? '---')) ?></td>
                    </tr>
                    
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php } ?>



<?php
// echo addNewDevice("TestDevice","IOT-2026-008",3,2);
displayDevices();
// print_r(  isDeviceExistsById(11) ?'Yes':'No');
// echo(findDevice(2)->Name);
//$device = DeviceBL\getDeviceByID(8);
//print_r($device);
// echo EditDevice(8,"CustomDevice", $device->SerialNumber,$device->StateId,$device->LocationId)? 'Yes' : 'No';
// displayDevices();
$_POST["name"] ?? "not found"; 