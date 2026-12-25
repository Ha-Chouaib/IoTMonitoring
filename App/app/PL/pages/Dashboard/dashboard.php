<div class="space-y-8 p-6 lg:p-8">


    <header class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                Dashboard
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Overview of your IoT monitoring system.
            </p>
        </div>

        <a href="/index.php?page=devices"
           class="inline-flex items-center gap-2 rounded-xl
                  bg-blue-600 px-5 py-3 text-sm font-semibold
                  text-white shadow-sm transition
                  hover:bg-blue-700">

            Manage Devices
            <span aria-hidden="true">&rarr;</span>

        </a>

    </header>



    <section class="space-y-4">

        <h2 class="text-xl font-semibold text-slate-800">
            Device Overview
        </h2>

        <div class="grid grid-cols-1 gap-5
                    sm:grid-cols-2 xl:grid-cols-4">


            <div class="rounded-2xl border border-blue-100
                        bg-white p-6 shadow-sm
                        transition hover:shadow-md">

                <div class="mb-4 flex items-center justify-between">

                    <span class="rounded-xl bg-blue-100
                                 px-3 py-2 text-blue-700">
                        Total
                    </span>

                </div>

                <p class="text-sm font-medium text-slate-500">
                    Total Devices
                </p>

                <p class="mt-2 text-4xl font-bold text-blue-600">
                    <?= htmlspecialchars((string)$totalDevices) ?>
                </p>

            </div>



            <?php foreach ($DeviceKPI as $kpi): ?>

                <div class="rounded-2xl border border-slate-200
                            bg-white p-6 shadow-sm
                            transition hover:shadow-md">

                    <div class="mb-4 flex items-center gap-2">
                        <span class="text-sm font-semibold text-slate-600">
                            Device Status
                        </span>

                    </div>

                    <p class="text-sm font-medium text-slate-500">
                        <?= htmlspecialchars($kpi["Status"]) ?>
                    </p>

                    <p class="mt-2 text-4xl font-bold text-green-600">
                        <?= htmlspecialchars((string)$kpi["DeviceCount"]) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </section>



    <section class="overflow-hidden rounded-2xl
                    border border-slate-200 bg-white shadow-sm">


        <div class="flex items-center justify-between
                    border-b border-slate-200 px-6 py-5">

            <div>

                <h2 class="text-xl font-semibold text-slate-900">
                    Locations
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Explore your registered locations.
                </p>

            </div>

            <span class="rounded-full bg-purple-100
                         px-3 py-1 text-sm font-medium text-purple-700">

                <?= count($locations) ?> locations

            </span>

        </div>



        <div class="grid grid-cols-1 gap-4 p-6
                    sm:grid-cols-2 lg:grid-cols-3">

            <?php foreach ($locations as $loc): ?>

                <a href="/index.php?page=locations"
                   class="group flex items-center gap-4
                          rounded-xl border border-slate-200
                          bg-slate-50 p-4 transition
                          hover:border-blue-300
                          hover:bg-blue-50">

                    <div class="flex h-11 w-11 shrink-0
                                items-center justify-center
                                rounded-xl bg-purple-100
                                text-purple-700">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 21s-7-5.5-7-12
                                     a7 7 0 1 1 14 0
                                     c0 6.5-7 12-7 12z"/>

                            <circle cx="12" cy="9" r="2.5"/>

                        </svg>

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="truncate font-semibold text-slate-800">
                            <?= htmlspecialchars($loc["Name"]) ?>
                        </p>

                        <p class="text-xs text-slate-500">
                            Registered location
                        </p>

                    </div>

                    <span class="text-xl text-slate-400
                                 transition group-hover:text-blue-600">
                        &rsaquo;
                    </span>

                </a>

            <?php endforeach; ?>

            <?php if (empty($locations)): ?>

                <p class="text-sm text-slate-500">
                    No locations registered yet.
                </p>

            <?php endif; ?>

        </div>

    </section>

</div>