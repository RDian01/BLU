<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
<div class="w-96 bg-white p-6 rounded shadow">
    <h2 class="text-xl mb-4 text-center font-semibold">Aplikasi BLU Politeknik STTT Bandung</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-100 text-red-600 p-2 rounded mb-2">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if(isset($validation)): ?>
        <div class="bg-yellow-100 text-yellow-700 p-2 rounded mb-2">
            <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

   <form method="post" action="<?= base_url('/login') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username:</label>
            <input type="text" name="username" id="username" placeholder="Masukkan Username"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="<?= old('username') ?>" autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password:</label>
            <input type="password" name="password" id="password" placeholder="Masukkan Password"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <button type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">
            Login
        </button>
    </form>

    <div class="flex justify-between mt-4 text-sm">
        <a href="<?= site_url('register') ?>" class="text-blue-500 hover:underline">Daftar Akun</a>
        <a href="<?= site_url('forgot-password') ?>" class="text-blue-500 hover:underline">Lupa Password?</a>
    </div>
</div>
</body>
</html>
