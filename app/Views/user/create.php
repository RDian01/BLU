<h2>Tambah User</h2>
<form method="post" action="/users/store">
    <input type="text" name="username" placeholder="Username"><br>
    <input type="password" name="password" placeholder="Password"><br>
    <select name="role">
        <option value="admin">Admin</option>
        <option value="bendahara">Bendahara</option>
    </select><br>
    <button type="submit">Simpan</button>
</form>
