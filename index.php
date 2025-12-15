<!DOCTYPE html>
<html>
<head>
    <title>Form Pengisian Dokumen</title>
</head>
<body>

<h2>Form Pengisian Dokumen</h2>

<form action="generate.php" method="POST">

    <h3>Status Pelanggan</h3>
    <label><input type="radio" name="status" value="baru" required> Baru</label>
    <label><input type="radio" name="status" value="lama"> Lama</label>

    <h3>Wakil yang berwenang</h3>
    <input type="text" name="namawakil" placeholder="Nama Wakil" required><br><br>

    <h3>Penanggung Jawab</h3>
    <input type="text" name="namapenanggungjawab" placeholder="Nama Penanggung Jawab" required><br><br>
    <input type="email" name="emailpenanggungjawab" placeholder="Email" required><br><br>
    <input type="text" name="nomorpenanggungjawab" placeholder="Nomor HP" required><br><br>

    <h3>Jenis Layanan</h3>
    <label><input type="checkbox" name="layanan[]" value="1"> Layanan 1</label><br>
    <label><input type="checkbox" name="layanan[]" value="2"> Layanan 2</label><br>
    <label><input type="checkbox" name="layanan[]" value="3"> Layanan 3</label><br>
    <label><input type="checkbox" name="layanan[]" value="4"> Layanan 4</label><br><br>

    <h3>Detil Layanan</h3>
    <input type="text" name="paketlayanan" placeholder="Paket Layanan"><br><br>
    <input type="text" name="type" placeholder="Type"><br><br>
    <input type="number" name="jumlah" placeholder="Jumlah"><br><br>
    <input type="text" name="tenor" placeholder="Tenor"><br><br>
    <input type="text" name="cicilan" placeholder="Cicilan per unit"><br><br>
    <input type="text" name="total" placeholder="Total"><br><br>

    <h3>TTD</h3>
    <input type="text" name="namattd" placeholder="Nama"><br><br>
    <input type="text" name="jabatan" placeholder="Jabatan"><br><br>
    <input type="date" name="tanggalttd"><br><br>

    <button type="submit">Generate Dokumen</button>

</form>

</body>
</html>
