<h2>Edit User</h2>
<form method="post" action="/users/update/<?= $user['id'] ?>">
    <input type="text" name="username" value="<?= $user['username'] ?>"><br>
    <select name="role">
        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
        <option value="bendahara" <?= $user['role']=='bendahara'?'selected':'' ?>>Bendahara</option>
    </select><br>
    <button type="submit">Update</button>
</form>
