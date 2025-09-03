<!DOCTYPE html>
<html>
<head>
    <title>Data RBA</title>
</head>
<body>
    <h1>Daftar RBA</h1>
    <a href="/rba/create">+ Tambah RBA</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>Kode RBA</th>
            <th>Uraian</th>
            <th>Anggaran</th>
        </tr>
        <?php foreach($rba as $row): ?>
        <tr>
            <td><?= esc($row['kode_rba']) ?></td>
            <td><?= esc($row['uraian']) ?></td>
            <td><?= esc($row['anggaran']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
