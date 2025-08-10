<!DOCTYPE html>
<html lang="en" class="relative min-h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="min-h-screen bg-gray-100 dark:bg-neutral-900">
    <x-admin-layout active="dashboard" title="Dashboard">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:bg-neutral-900 dark:border-neutral-800">
            <div class="text-sm text-gray-500 dark:text-neutral-400">Main content goes here</div>
        </div>
    </x-admin-layout>
</body>

</html>