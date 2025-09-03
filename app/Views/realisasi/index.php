<h2>Daftar Realisasi</h2>
<a href="/realisasi/create">+ Tambah Realisasi</a>
<table border="1" cellpadding="5">
    <tr>
        <th>Uraian</th><th>Jumlah</th><th>Tanggal</th><th>RBA ID</th>
    </tr>
    <?php foreach($realisasi as $row): ?>
    <tr>
        <td><?= $row['uraian'] ?></td>
        <td><?= number_format($row['jumlah'],0,',','.') ?></td>
        <td><?= $row['tanggal'] ?></td>
        <td><?= $row['rba_id'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
