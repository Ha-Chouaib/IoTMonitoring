

<?php
$error = $error ?? '';
$id = (int)($id ?? 0);
?>

<div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4">

    <section
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-title"
        class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
    >

        <h2 id="delete-title" class="text-xl font-bold">
            Delete Device?
        </h2>

        <p class="my-4">
            Delete
            <strong>
                <?= htmlspecialchars($device->Name ?? '', ENT_QUOTES, 'UTF-8') ?>
            </strong>

            (
                <?= htmlspecialchars($device->SerialNumber ?? '', ENT_QUOTES, 'UTF-8') ?>
            )?

            This cannot be undone.
        </p>

        <?php if ($error !== ''): ?>
            <p role="alert" class="mb-4 text-red-700">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form
            method="POST"
            action="index.php?page=devices&action=delete&id=<?= $id ?>"
            class="flex justify-end gap-3"
        >

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars($_SESSION['device_csrf'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <a
                href="index.php?page=devices"
                class="rounded border px-4 py-2"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="rounded bg-red-600 px-4 py-2 text-white"
            >
                Confirm Delete
            </button>

        </form>

    </section>

</div>
