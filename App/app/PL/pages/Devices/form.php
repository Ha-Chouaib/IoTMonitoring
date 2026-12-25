
<?php
$formAction = $formAction ?? 'create';
$error = $error ?? '';

$values = $values ?? ['name' => '','serial' => '','state_id' => '','location_id' => ''];

$deviceId = isset($id) ? (int)$id : 0;

?>

<div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/80 p-4">

    <section role="dialog"
             aria-modal="true"
             aria-labelledby="device-form-title"
             class="w-full max-w-lg rounded-xl border border-slate-800 bg-slate-900 p-6 text-slate-100 shadow-2xl">

        <h2 id="device-form-title" class="text-xl font-semibold">
            <?= $formAction === 'edit' ? 'Edit Device' : 'Add New Device' ?>
        </h2>

        <p class="mb-4 text-sm text-slate-400">
            Enter the device details.
        </p>

        <?php if ($error !== ''): ?>
            <p role="alert" class="mb-4 rounded bg-red-900 p-3 text-red-100">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form
            method="POST"
            action="index.php?page=devices&action=<?= $formAction === 'edit' ? 'edit&id=' . $deviceId : 'create' ?>"
            class="space-y-4"
        >

           
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <label class="text-sm">
                    Device Name

                    <input
                        type="text"
                        name="name"
                        required
                        value="<?= htmlspecialchars($values['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="mt-1 block w-full rounded border border-slate-700 bg-slate-800 p-2"
                    >
                </label>

                <label class="text-sm">
                    Serial Number

                    <input
                        type="text"
                        name="serial"
                        required
                        value="<?= htmlspecialchars($values['serial'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="mt-1 block w-full rounded border border-slate-700 bg-slate-800 p-2"
                    >
                </label>

                <label class="text-sm">
                    Status

                    <select
                        name="state_id"
                        required
                        class="mt-1 block w-full rounded border border-slate-700 bg-slate-800 p-2"
                    >
                        <option value="">Select status</option>

                        <?php foreach ($deviceStates as $state): ?>

                            <option
                                value="<?= (int)$state['StateId'] ?>"
                                <?= (string)($values['state_id'] ?? '') === (string)$state['StateId'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($state['Name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </label>

                <label class="text-sm">
                    Location

                    <select
                        name="location_id"
                        required
                        class="mt-1 block w-full rounded border border-slate-700 bg-slate-800 p-2"
                    >
                        <option value="">Select location</option>

                        <?php foreach ($locations as $loc): ?>

                            <option
                                value="<?= (int)$loc['LocationId'] ?>"
                                <?= (string)($values['location_id'] ?? '') === (string)$loc['LocationId'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($loc['Name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </label>

            </div>

            <div class="flex justify-end gap-3 border-t border-slate-700 pt-4">

                <a
                    href="index.php?page=devices"
                    class="rounded border border-slate-600 px-4 py-2"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded bg-indigo-600 px-4 py-2 text-white"
                >
                    Save Device
                </button>

            </div>

        </form>

    </section>

</div>
