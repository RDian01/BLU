<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
<div class="w-96 bg-white p-6 rounded shadow">
    <h2 class="text-xl mb-4 text-center font-semibold">Lupa Password</h2>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="bg-green-100 text-green-700 p-2 rounded mb-2">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-red-100 text-red-600 p-2 rounded mb-2">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('forgot-password') ?>">
        <?= csrf_field() ?>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <input type="email" name="email" id="email" placeholder="Masukkan Email Anda"
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                   value="<?= old('email') ?>" required>
        </div>

        <button type="submit"
                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded w-full">
            Kirim Link Reset
        </button>
    </form>

    <p class="text-center text-sm mt-4">Kembali ke
        <a href="<?= site_url('login') ?>" class="text-blue-500 hover:underline">Login</a>
    </p>
</div>
</body>
</html>
