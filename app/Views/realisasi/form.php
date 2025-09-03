<h2>Tambah Realisasi</h2>
<form method="post" action="/realisasi/store">
    <label>Pilih RBA</label><br>
    <select name="rba_id">
        <?php foreach($rba as $r): ?>
            <option value="<?= $r['id'] ?>"><?= $r['kode_rba'].' - '.$r['nama_kegiatan'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Uraian</label><br>
    <input type="text" name="uraian"><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah"><br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal"><br><br>

    <button type="submit">Simpan</button>
</form>
