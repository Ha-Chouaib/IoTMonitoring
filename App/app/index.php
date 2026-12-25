<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 
$page = $_GET['page'] ?? 'dashboard';

if ($page === 'devices') {
    require __DIR__ . '/PL/Controllers/deviceController.php';
}
if($page === 'dashboard')  require __DIR__ . '/PL/Controllers/dashboardController.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Monitoring</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-slate-100 text-slate-800">

    <div class="min-h-screen flex flex-row">

        <?php require __DIR__ . '/PL/includes/sidebar.php'; ?>

        <main class="flex-1 min-w-0">
    <?php  

      $page = $_GET['page'] ?? "dashboard";
      switch ($page) 
      {
          case "dashboard":
            require __DIR__ ."/PL/pages/Dashboard/dashboard.php";
              break;
          case "devices":
            require __DIR__ ."/PL/pages/Devices/index.php";
              break;
          case "locations":
              require  __DIR__ ."/PL/pages/Locations/locations.php";
              break;
          case "sensors":
              require  __DIR__ ."/PL/pages/Sensors/index.php";
              break;
              default: $view = require __DIR__ ."/PL/pages/Dashboard/dashboard.php";
          
      }
    ?>
        </main>

    </div>

</body>
</html>  