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
            <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Belajar PHP</title>
</head>
<body>
<?php
    // tanda untuk memberikan komentar satu baris
    echo "<h1>Selamat Datang ..</h1>";
    echo "Program PHPku yang pertama<br>";

    /*
    tanda untuk memberikan komentar
    komentar ini lebih dari satu baris
    */
?>
</body>
</html>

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
$nim = '202357201034';
$nama = 'M. Rifaul Azhar';
$alamat = 'Ds Bulu Kec Berbek';
$nilai = 80;
echo "NIM : ",$nim, "<br>";
echo "Nama : ",$nama, "<br>";
echo "Alamat : ",$alamat, "<br>";
echo "Nilai : $nilai";
?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Tugas 1 -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Tugas1">
        Tugas 1
        </button>
    </div>

    <!-- Modal 3 -->
    <div class="modal fade" id="Tugas1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$saldoAwal = 2000000;
$bunga = 0.03;
$bulan = 11;

//Menghitung saldo akhir
$saldoAkhir = $saldoAwal * pow((1 + $bunga), $bulan);
echo ("Saldo Awal = Rp.$saldoAwal <br>");
echo ("bunga = Rp.$bunga <br>");
echo ("bulan = Rp.$bulan <br>");
// Menampilkan saldo akhir
echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".round($saldoAkhir).",-";
?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button trigger modal - Tugas 2 -->
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Tugas2">
        Tugas 2
        </button>
    </div>

    <!-- Modal 4 -->
    <div class="modal fade" id="Tugas2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
// Nilai jari-jari dan garis pelukis
$r = 7;  // jari-jari alas
$s = 10; // garis pelukis

// Konstanta pi
$pi = 3.14159;

// Hitung luas alas
$luasAlas = $pi * pow($r, 2);

// Hitung luas permukaan
$luasPermukaan = $luasAlas + ($pi * $r * $s);
 
// Tampilkan hasil
echo "Jari-jari (r): $r cm<br>";
echo "Garis pelukis (s): $s cm<br>";
echo "Luas alas: " . round($luasAlas, 2) . " cm²<br>";
echo "Luas permukaan: " . round($luasPermukaan, 2) . " cm²";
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