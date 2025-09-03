<h2>Daftar User</h2>
<a href="/users/create">Tambah User</a> | <a href="/logout">Logout</a>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
    <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="/users/edit/<?= $u['id'] ?>">Edit</a> | 
                <a href="/users/delete/<?= $u['id'] ?>">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
