
<div class="space-y-6 p-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Devices</h1>
            <p class="text-slate-500">Manage your IoT devices.</p>
        </div>
        <a class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700"
        href="index.php?page=devices&action=create" >+ Add Device</a>
    </div>
   
    <?php if ($error !== ''): ?>
        <p role="alert" class="rounded bg-red-100 p-3 text-red-800"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="get" action="/index.php" class="flex flex-wrap items-end gap-3 rounded-xl bg-white p-4">
        <input type="hidden" name="page" value="devices">
        <label class="flex-1 text-sm">Device name
            <input name="search" value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Search by name"
                   class="mt-1 block w-full rounded border p-2">
        </label>
        <label class="text-sm">Status
            <select name="status" class="mt-1 block rounded border p-2">
                <option value="">All statuses</option>
                <?php foreach ($deviceStates as $state): ?>
                    <option value="<?= htmlspecialchars($state['StateId']) ?>" <?= $stateFilter === (int)$state['StateId'] ? 'selected' : '' ?>><?= htmlspecialchars($state['Name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="rounded bg-blue-600 px-4 py-2 text-white">Search / Filter</button>
        <a class="rounded border px-4 py-2" href="/index.php?page=devices">Reset</a>
    </form>
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-left">
            <thead class="bg-slate-200">
                <tr>
                    <th class="p-4">ID</th><th class="p-4">Name</th><th class="p-4">Serial Number</th>
                    <th class="p-4">Status</th><th class="p-4">Location</th><th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
            <?php if (!$devices): ?>
                <tr><td colspan="6" class="p-4 text-slate-500">No devices found.</td></tr>
            <?php endif; ?>
            <?php foreach ($devices as $deviceRow):?>
                <tr>
                    <td class="p-4"><?= htmlspecialchars($deviceRow['DeviceId']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($deviceRow['Name']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($deviceRow['SerialNumber']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($deviceRow['Status']) ?></td>
                    <td class="p-4"><?= htmlspecialchars($deviceRow['Location']) ?></td>
                    <td class="p-4 whitespace-nowrap">
                        <a class="rounded bg-black px-3 py-2 text-white" href="index.php?page=devices&action=edit&id=<?= htmlspecialchars($deviceRow['DeviceId'])  ?>">Edit</a>
                        <a class="rounded bg-red-600 px-3 py-2 text-white" href="index.php?page=devices&action=delete&id=<?=htmlspecialchars($deviceRow['DeviceId'])  ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600"><?= htmlspecialchars($total) ?> result(s) · Page <?= htmlspecialchars($currentPage) ?> of <?= htmlspecialchars($pages) ?></p>
        <nav aria-label="Device pages" class="flex flex-wrap gap-2">
            <?php if ($currentPage > 1): ?>
                <a class="rounded border px-3 py-2" href="index.php?page=devices&p=<?= $currentPage - 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($stateFilter) ?>">Previous</a>           
            <?php endif; ?>
           <?php for ($i = 1; $i <= $pages; $i++): ?>

            <a class="rounded border px-3 py-2 <?= $i === $currentPage ? 'bg-blue-600 text-white' : '' ?>"
                 href="index.php?page=devices&p=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($stateFilter) ?>">
                <?= $i ?> 
            </a>

            <?php endfor; ?>
            <?php if ($currentPage < $pages): ?>
                <a class="rounded border px-3 py-2" href="index.php?page=devices&p=<?= $currentPage + 1 ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($stateFilter) ?>"> Next</a> 
           <?php endif; ?>
    </nav>
    </div>
</div>
<?php
if ($action === 'create') require __DIR__ . '/create.php';
elseif ($action === 'edit' && $device) require __DIR__ . '/edit.php';
elseif ($action === 'delete' && $device) require __DIR__ . '/delete.php';
?>
