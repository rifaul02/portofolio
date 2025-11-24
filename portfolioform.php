<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Checkbox</title>
</head>
<body>
    <p>Pilih Game yang disukai</p>
    <form name="form_checkbox" method="POST" action="portfolio1.php">
        <label for="name">Nama:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <input type="radio" name="gender" value="Laki-laki" required> Laki-laki<br>
        <input type="radio" name="gender" value="Perempuan"> Perempuan<br><br>

        <label for="address">Alamat:</label><br>
        <textarea name="address" id="address" rows="4" cols="50" required></textarea><br><br>

        <label>Pilih Game yang disukai:</label><br>
        <input type="checkbox" name="game1" value="Dota 2"> Dota 2<br>
        <input type="checkbox" name="game2" value="Mobile Legend"> Mobile Legend<br>
        <input type="checkbox" name="game3" value="Counter Strike"> Counter Strike<br>
        <input type="checkbox" name="game4" value="Tidak Menyukai Game"> Tidak ada<br><br>

        <input type="submit" name="Pilih" value="Pilih">
    </form>
</body>
</html>