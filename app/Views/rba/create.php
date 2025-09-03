<!DOCTYPE html>
<html>
<head>
    <title>Tambah RBA</title>
</head>
<body>
    <h1>Form Tambah RBA</h1>
    <form action="/rba/store" method="post">
        <label>Kode RBA</label><br>
        <input type="text" name="kode_rba" required><br><br>

        <label>Uraian</label><br>
        <input type="text" name="uraian" required><br><br>

        <label>Anggaran</label><br>
        <input type="number" name="anggaran" required><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
