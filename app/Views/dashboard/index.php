<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="bg-gray-100">
<div class="p-6">
    <div class="bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
        <p>Selamat datang, <strong><?= session()->get('username') ?></strong>!</p>
        <p>Role Anda: <span class="font-semibold"><?= session()->get('role') ?></span></p>

        <div class="mt-4 space-x-4">
            <a href="/users" class="bg-blue-500 text-white px-4 py-2 rounded">Kelola User</a>
            <a href="/logout" class="bg-red-500 text-white px-4 py-2 rounded">Logout</a>
        </div>
    </div>
</div>
</body>
</html>
