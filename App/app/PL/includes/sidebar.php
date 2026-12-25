<?php 
    $page = $_GET["page"] ?? "dashboard";
?>
<aside class="w-64 shrink-0 bg-slate-900 text-white p-5">

    <h1 class="text-xl font-bold text-cyan-400 mb-10">
        IoT Monitoring
    </h1>

    <nav class="space-y-2">

        <a href="/../../index.php?page=dashboard"
           class="block rounded-lg px-4 py-3 <?= $page === 'dashboard' ? 'bg-blue-600' : 'hover:bg-slate-800' ?>">
            Dashboard
        </a>

        <a href="/../../index.php?page=devices"
           class="block rounded-lg px-4 py-3 <?= $page === 'devices'? 'bg-blue-600': 'hover:bg-slate-800' ?>">
           Devices
        </a>

        <a href="/../../index.php?page=locations"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800 <?= $page === 'locations'?'bg-blue-600': 'hover:bg-slate-800'  ?>">
            Locations
        </a>

        <a href="/../../index.php?page=sensors"
           class="block rounded-lg px-4 py-3 hover:bg-slate-800 <?= $page === 'sensors'? 'bg-blue-600': 'hover:bg-slate-800' ?>">
            Sensors
        </a>

    </nav>

</aside>