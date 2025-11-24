<?php
// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['name'];
    $gender = $_POST['gender'];
    $alamat = $_POST['address'];

    // Simpan game yang dipilih dalam array
    $games = [];

    if (isset($_POST['game1'])) {
        $games[] = $_POST['game1'];
    }
    if (isset($_POST['game2'])) {
        $games[] = $_POST['game2'];
    }
    if (isset($_POST['game3'])) {
        $games[] = $_POST['game3'];
    }
    if (isset($_POST['game4'])) {
        $games[] = $_POST['game4'];
    }

    // Tampilkan data
    echo "<h2>Data yang Anda Masukkan:</h2>";
    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Jenis Kelamin: " . htmlspecialchars($gender) . "<br>";
    echo "Alamat: " . nl2br(htmlspecialchars($alamat)) . "<br>";

    echo "Game yang disukai:<br>";
    if (!empty($games)) {
        echo "<ul>";
        foreach ($games as $game) {
            echo "<li>" . htmlspecialchars($game) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "Tidak memilih game.";
    }
} else {
    echo "Form belum disubmit.";
}
?>