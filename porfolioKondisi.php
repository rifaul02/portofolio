<?php include('header.php'); ?>

<div class="container mt-5">
    <!-- Section Title for Latihan Praktikum -->
    <h2 class="text-center mb-4">Latihan Praktikum</h2>

<!-- Button trigger modal - Latihan Praktikum 1 -->
<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#LatihanPraktikum1">
        Latihan Praktikum 1
    </button>
</div>

<!-- Modal 1 -->
<div class="modal fade" id="LatihanPraktikum1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Latihan Praktikum 1</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <?php
$nilai=85;
if($nilai>=70){
    echo"Anda Lulus dengan Nilai $nilai";
}
?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
            </div>
        </div>
    </div>
</div>

    <!-- Button trigger modal - Praktikum 2 -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum2">
        Latihan Praktikum 2
        </button>
    </div>

    <!-- Modal 2 -->
    <div class="modal fade" id="Praktikum2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$username = "Azhar";
if ($username = "Azhar")
echo "Anda Berhasil Login, Azhar";
else
echo "Username Anda Salah";
?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Praktikum 3 -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum3">
        Latihan Praktikum 3
        </button>
    </div>

    <!-- Modal 3 -->
    <div class="modal fade" id="Praktikum3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$nilai = 80;

if($nilai >= 90){
    echo "Nilai Memuaskan $nilai";
}elseif ($nilai >= 80){
    echo "Nilai Bagus $nilai";
}elseif($nilai >=50){
    echo "Nilai Kurang $nilai";
}else{
    echo "nilai Sangat Kurang $nilai";

}
?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Praktikum 4 -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum4">
        Latihan Praktikum 4
        </button>
    </div>

    <!-- Modal 4 -->
    <div class="modal fade" id="Praktikum4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$bln = date("M");
switch($bln)
{
case "Jan" : $namaBln = "Januari";
break;
case "Feb" : $namaBln = "Februari";
break;
case "Mar" : $namaBln = "Maret";
break;
case "Apr" : $namaBln = "April";
break;
case "May" : $namaBln = "Mei";
break;
case "Jun" : $namaBln = "Juni";
break;
case "Jul" : $namaBln = "Juli";
break;
case "Aug" : $namaBln = "Agustus";
break;
case "Sep" : $namaBln = "September";
break;
case "Oct" : $namaBln = "Oktober";
break;
case "Nov" : $namaBln = "Nopember";
break;
case "Dec" : $namaBln = "Desember";
break;
}

echo "Nama bulan sekarang adalah : ".$namaBln;
?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Title for Tugas Praktikum -->
    <h2 class="text-center mb-4">Tugas Praktikum</h2>

    <!-- Button trigger modal - Tugas Praktikum 1 -->
    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum1">
            Tugas Praktikum 1
        </button>
    </div>

    <!-- Modal Tugas Praktikum 1 -->
    <div class="modal fade" id="TugasPraktikum1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 1</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$jumlah_lembar = 158;

if ($jumlah_lembar < 100) {
    $harga_per_lembar = 150;
} elseif ($jumlah_lembar <= 200) {
    $harga_per_lembar = 100;
} else {
    $harga_per_lembar = 80;
}

$total_biaya = $jumlah_lembar * $harga_per_lembar;

echo "Biaya fotokopi untuk $jumlah_lembar lembar adalah Rp $total_biaya";
?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Tugas Praktikum 2 -->
    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum2">
            Tugas Praktikum 2
        </button>
    </div>

    <!-- Modal Tugas Praktikum 2 -->
    <div class="modal fade" id="TugasPraktikum2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 2</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$nilai = 85;
$grade = '';
$keterangan = '';

if ($nilai >= 90 && $nilai <= 100) {
    $grade = 'A';
    $keterangan = 'Baik Sekali';
} elseif ($nilai >= 76 && $nilai <= 89) {
    $grade = 'B';
    $keterangan = 'Baik';
} elseif ($nilai >= 60 && $nilai <= 75) {
    $grade = 'C';
    $keterangan = 'Cukup';
} elseif ($nilai >= 50 && $nilai <= 59) {
    $grade = 'D';
    $keterangan = 'Hampir Cukup';
} elseif ($nilai >= 0 && $nilai <= 49) {
    $grade = 'E';
    $keterangan = 'Kurang';
} else {
    $grade = '-';
    $keterangan = 'Nilai tidak valid';
}

echo "Nilai: $nilai<br>";
echo "Grade: $grade<br>";
echo "Keterangan: $keterangan";
?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Tugas Praktikum 3 -->
    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum3">
            Tugas Praktikum 3
        </button>
    </div>

    <!-- Modal Tugas Praktikum 3 -->
    <div class="modal fade" id="TugasPraktikum3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 3</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$nilai = 70;

// Tentukan grade dulu
if ($nilai >= 90 && $nilai <= 100) {
    $grade = 'A';
} elseif ($nilai >= 76 && $nilai <= 89) {
    $grade = 'B';
} elseif ($nilai >= 60 && $nilai <= 75) {
    $grade = 'C';
} elseif ($nilai >= 50 && $nilai <= 59) {
    $grade = 'D';
} elseif ($nilai >= 0 && $nilai <= 49) {
    $grade = 'E';
} else {
    $grade = '-';
}

// Tentukan keterangan berdasarkan grade
switch ($grade) {
    case 'A':
        $keterangan = 'Baik Sekali';
        break;
    case 'B':
        $keterangan = 'Baik';
        break;
    case 'C':
        $keterangan = 'Cukup';
        break;
    case 'D':
        $keterangan = 'Hampir Cukup';
        break;
    case 'E':
        $keterangan = 'Kurang';
        break;
    default:
        $keterangan = 'Nilai tidak valid';
}

echo "Nilai: $nilai<br>";
echo "Grade: $grade<br>";
echo "Keterangan: $keterangan";
?>

</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

 <!-- Button trigger modal - Tugas Praktikum 4 -->
 <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum4">
            Tugas Praktikum 4
        </button>
    </div>

    <!-- Modal Tugas Praktikum 4 -->
    <div class="modal fade" id="TugasPraktikum4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 4</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
// Ambil bulan saat ini (dalam angka)
$bulan = date('n'); // 1 = Januari, 2 = Februari, ..., 12 = Desember

switch ($bulan) {
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        $jumlah_hari = 31;
        break;
    case 4:
    case 6:
    case 9:
    case 11:
        $jumlah_hari = 30;
        break;
    case 2:
        // Cek apakah tahun ini kabisat
        $tahun = date('Y');
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            $jumlah_hari = 29;
        } else {
            $jumlah_hari = 28;
        }
        break;
    default:
        $jumlah_hari = "Bulan tidak valid";
        break;
}

// Tampilkan hasil
echo "Bulan saat ini: " . date('F') . "<br>";
echo "Jumlah hari: $jumlah_hari hari";
?>

</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</html>