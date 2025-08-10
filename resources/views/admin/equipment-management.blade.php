<!DOCTYPE html>
<html lang="en" class="relative min-h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Equipment Management</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="min-h-screen bg-gray-100 dark:bg-neutral-900">
    <x-admin-layout active="equipment-management" title="Equipment Management">
        <section class="section-card" aria-labelledby="equipment-management-title">
            <h2 id="equipment-management-title" class="sr-only">Equipment Management</h2>
            <!-- Top toolbar -->
            <header class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <form role="search" action="#" method="GET" class="w-full md:max-w-md shrink-0">
                    <label for="equipment-search" class="sr-only">Search equipment</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-gray-400">
                            <x-icon path="M21 21l-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z" class="size-4" />
                        </div>
                        <input id="equipment-search" type="text" placeholder="Search equipment..." class="search-bar input-glow" />
                    </div>
                </form>

                <div class="flex items-center gap-3" role="group" aria-label="Primary actions">
                    <button type="button" class="btn-primary">
                        <x-icon path="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5m0 0 5-5m-5 5V4" class="size-4" />
                        Export
                    </button>
                    <button type="button" class="btn-secondary" data-hs-overlay="#add-equipment-modal">
                        <x-icon path="M12 4v16m8-8H4" class="size-4" />
                        Add Equipment
                    </button>
                </div>
            </header>

            <!-- Filters / Controls Bar (right aligned) -->
            <nav class="mt-5 flex items-center justify-between gap-3" aria-label="Table controls">
                <div class="flex items-center gap-2">
                    <span class="equipment-details-title">Show</span>
                    <select class="show-entries input-glow">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                    <span class="equipment-details-title">entries</span>
                </div>


                <article class="flex gap-4">
                    <div class="relative">
                        <select class="dropdown input-glow">
                            <option value="">All Status</option>
                            <option value="active">Working</option>
                            <option value="inactive">Damaged</option>
                            <option value="pending">Under Maintenance</option>
                        </select>
                    </div>

                    <div class="relative">
                        <select class="dropdown input-glow">
                            <option value="">All Type</option>
                            <option value="active">CCTV</option>
                            <option value="inactive">Desktop</option>
                            <option value="pending">Laptop</option>
                        </select>
                    </div>
                </article>
            </nav>

            <!-- Table -->
            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-800">
                    <caption class="sr-only">Equipment inventory</caption>
                    <thead class="bg-gray-50 dark:bg-neutral-900">
                        <tr>
                            <th scope="col" class="column-title">#</th>
                            <th scope="col" class="column-title">Serial Number</th>
                            <th scope="col" class="column-title">Type</th>
                            <th scope="col" class="column-title">Category</th>
                            <th scope="col" class="column-title">Condition</th>
                            <th scope="col" class="column-title">Brand</th>
                            <th scope="col" class="column-title">Date</th>
                            <th scope="col" class="column-title">Qty</th>
                            <th scope="col" class="column-title">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                        <tr class="bg-white hover:bg-gray-50 dark:bg-neutral-900 dark:hover:bg-neutral-800/50">
                            <td class="column-data">1</td>
                            <td class="px-4 py-4 text-sm font-medium text-blue-700 hover:underline dark:text-blue-400">MX-22010901657</td>
                            <td class="column-data">CCTV</td>
                            <td class="column-data">Audio/Visual</td>
                            <td class="px-4 py-4">
                                <span class="working-chip">Working</span>
                            </td>
                            <td class="column-data">Dell</td>
                            <td class="column-data"><time datetime="2025-08-10">2025-08-10</time></td>
                            <td class="column-data">1</td>
                            <td class="px-4 py-4">
                                <div class="action-container" role="group" aria-label="Row actions">
                                    <!-- View -->
                                    <button type="button" class="action-icon" aria-label="View" data-hs-overlay="#view-equipment-modal">
                                        <x-icon path="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z" circle="true" class="size-5" />
                                    </button>
                                    <!-- Edit -->
                                    <button type="button" class="action-icon" aria-label="Edit" data-hs-overlay="#edit-equipment-modal">
                                        <x-icon path="M16.862 3.487a2.1 2.1 0 0 1 2.97 2.97L8.25 18.04l-4.5 1.03 1.03-4.5 12.082-11.083Z" class="size-5" />
                                    </button>
                                    <!-- Delete -->
                                    <button type="button" class="hover:text-red-600 text-red-500 dark:hover:text-red-400" aria-label="Delete">
                                        <x-icon path="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-7 0a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1" class="size-5" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <footer class="mt-6 rounded-lg bg-[#324d6b] px-5 py-4">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-white">Showing 1 to 10 of 10 entries</p>
                    <div class="inline-flex items-center gap-3">
                        <button type="button" class="page-btn">
                            Previous
                        </button>
                        <span class="inline-flex size-9 items-center justify-center rounded-lg bg-white text-sm font-semibold text-[#224165] shadow-sm" aria-current="page">1</span>
                        <button type="button" class="page-btn">
                            Next
                        </button>
                    </div>
                </div>
            </footer>
        </section>

        <!-- Add Equipment Modal -->
        <div id="add-equipment-modal" class="hs-overlay hidden fixed inset-0 z-[80] overflow-y-auto overflow-x-hidden">
            <div class="modal">
                <div class="mx-auto w-full max-w-3xl rounded-xl border border-gray-200 bg-white shadow-xl dark:bg-neutral-900 dark:border-neutral-800" role="dialog" aria-modal="true" aria-labelledby="add-equipment-title">
                    <div class="flex items-start justify-between border-b border-gray-200 p-4 dark:border-neutral-800">
                        <div>
                            <h3 id="add-equipment-title" class="text-lg font-semibold text-gray-800 dark:text-neutral-100">Add Equipment</h3>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-neutral-400">Fill in the equipment details.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" class="import-btn">
                                <x-icon path="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2M7 10l5 5m0 0 5-5m-5 5V4" class="size-4" />
                                Import
                            </button>
                        </div>
                    </div>

                    <div class="p-6">
                        <form class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <!-- Serial Number -->
                            <div>
                                <label class="input-title">Serial Number</label>
                                <input type="text" placeholder="e.g., BP5170..." class="input-text input-glow" />
                            </div>
                            <!-- Property Number -->
                            <div>
                                <label class="input-title">Property Number</label>
                                <input type="text" placeholder="Optional" class="input-text input-glow" />
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="input-title">Category</label>
                                <select class="dropdown-v2 input-glow">
                                    <option>Auto from type</option>
                                    <option>Audio/Visual</option>
                                    <option>Computer</option>
                                    <option>Networking</option>
                                </select>
                            </div>

                            <!-- Equipment Type -->
                            <div>
                                <label class="input-title">Equipment Type</label>
                                <div class="relative">
                                    <select class="w-full appearance-none rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 input-glow dark:text-neutral-200">
                                        <option selected>Select type</option>
                                        <option>CCTV</option>
                                        <option>Desktop</option>
                                        <option>Laptop</option>
                                        <option>Projector</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Brand Name -->
                            <div>
                                <label class="input-title">Brand Name</label>
                                <input type="text" placeholder="e.g., Dell, Asus" class="input-wrapper placeholder:text-gray-400 input-glow dark:text-neutral-200" />
                            </div>
                            <!-- Equipment Condition -->
                            <div>
                                <label class="input-title">Equipment Condition</label>
                                <select class="dropdown-v2 input-glow dark:text-neutral-200">
                                    <option>Working</option>
                                    <option>For Repair</option>
                                    <option>Damaged</option>
                                </select>
                            </div>

                            <!-- Date Acquired -->
                            <div>
                                <label class="input-title">Date Acquired</label>
                                <input type="date" value="2025-08-10" class="input-wrapper input-glow dark:text-neutral-200" />
                            </div>
                            <!-- Quantity -->
                            <div>
                                <label class="input-title">Quantity</label>
                                <input type="number" min="1" value="1" class="input-wrapper input-glow dark:text-neutral-200" />
                            </div>

                            <!-- Description (full width) -->
                            <div class="md:col-span-2">
                                <label class="input-title">Description</label>
                                <textarea rows="3" placeholder="Optional notes" class="input-wrapper placeholder:text-gray-400 input-glow dark:text-neutral-200"></textarea>
                            </div>

                            <!-- Image (full width) -->
                            <div class="md:col-span-2">
                                <label class="input-title">Image</label>
                                <input type="file" class="image-upload" />
                            </div>
                        </form>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 p-4 dark:border-neutral-800">
                        <button type="button" class="cancel-btn" data-hs-overlay="#add-equipment-modal">Cancel</button>
                        <button type="button" class="add-btn" data-hs-overlay="#add-equipment-modal">Add</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal -->

        <!-- View Equipment Modal -->
        <div id="view-equipment-modal" class="hs-overlay hidden fixed inset-0 z-[80] overflow-y-auto overflow-x-hidden">
            <div class="modal">
                <div class="mx-auto w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-6 shadow-xl dark:bg-neutral-900 dark:border-neutral-800" role="dialog" aria-modal="true" aria-labelledby="view-equipment-title">
                    <div class="mb-6 flex items-start justify-between">
                        <h3 id="view-equipment-title" class="text-xl font-semibold text-gray-800 dark:text-neutral-100">Equipment Details</h3>
                        <button type="button" class="close-btn" data-hs-overlay="#view-equipment-modal">
                            <span class="sr-only">Close</span>
                            <x-icon path="M6 18 18 6M6 6l12 12" class="size-4" />
                        </button>
                    </div>

                    <!-- Image Preview -->
                    <div class="mb-6">
                        <div class="equipment-details-title">Image</div>
                        <div class="mt-2">
                            <img src="{{ asset('images/1-monitor.jpg') }}" alt="Equipment image" class="image-equipment" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="space-y-4">
                            <div>
                                <div class="equipment-details-title">Serial Number</div>
                                <div class="equipment-details-subtitle">MX-22010901657</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Category</div>
                                <div class="equipment-details-subtitle">Audio/Visual</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Brand</div>
                                <div class="equipment-details-subtitle">dELL</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Date Acquired</div>
                                <div class="equipment-details-subtitle">2025-08-10</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Description</div>
                                <div class="mt-1 text-gray-700 dark:text-neutral-300">FDSAGFASGFG</div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <div class="equipment-details-title">Property Number</div>
                                <div class="equipment-details-subtitle">123</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Type</div>
                                <div class="equipment-details-subtitle">CCTV</div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Condition</div>
                                <div class="mt-1"><span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-1 text-xs font-medium text-blue-700 dark:bg-blue-800/30 dark:text-blue-400">Working</span></div>
                            </div>
                            <div>
                                <div class="equipment-details-title">Quantity</div>
                                <div class="equipment-details-subtitle">1</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-layout>
</body>

</html>