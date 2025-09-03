<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
<div class="w-96 bg-white p-6 rounded shadow">
    <h2 class="text-xl mb-4 text-center font-semibold">Daftar Akun Baru</h2>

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

    <form method="post" action="<?= site_url('register') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username:</label>
            <input type="text" name="username" id="username" placeholder="Username"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="<?= old('username') ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <input type="email" name="email" id="email" placeholder="Masukkan Email"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="<?= old('email') ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password:</label>
            <input type="password" name="password" id="password" placeholder="Buat Password"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"      required>
        </div>

        <div class="mb-4">
            <label for="password_confirm" class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password:</label>
            <input type="password" name="password_confirm" id="password_confirm" placeholder="Ulangi Password"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <button type="submit"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full">
            Daftar
        </button>
    </form>

    <p class="text-center text-sm mt-4">Sudah punya akun?
        <a href="<?= site_url('login') ?>" class="text-blue-500 hover:underline">Login</a>
    </p>
</div>
</body>
</html>
