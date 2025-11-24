<?php
include('header.php');
?>

<!-- Konten Halaman Utama -->
<div class="container mt-5">
    <!-- Hero Section -->
    <div class="jumbotron text-center bg-primary text-white py-5">
        <h1 class="display-4">Selamat Datang di Situs Pribadi Saya!</h1>
        <p class="lead">Saya Rifaul, seorang mahasiswa yang berfokus pada pengembangan diri dan berbagai proyek menarik.</p>
        <a href="#about" class="btn btn-light btn-lg">Pelajari Lebih Lanjut</a>
    </div>

    <!-- Bagian Tentang Saya -->
    <section id="about" class="my-5">
        <div class="row">
            <div class="col-lg-6">
                <h2>Tentang Saya</h2>
                <p>Halo👋 saya Rifaul, mahasiswa Sistem Informasi di Institut Teknologi Mojosari. Saya sangat antusias dengan dunia teknologi dan terus berusaha untuk mengasah keterampilan dalam pengembangan bisnis serta manajemen. Selain itu, saya aktif terlibat dalam berbagai komunitas yang memberikan saya kesempatan untuk berbagi pengetahuan dan belajar dari orang lain.</p>
            </div>
            <div class="col-lg-6">
                <img src="foto/foto gua.jpg" class="img-fluid rounded-circle" alt="Foto saya">
            </div>
        </div>
    </section>

<!-- Bagian Portfolio/Proyek Saya -->
<section id="portfolio" class="my-5">
    <div class="text-center">
        <h2>Proyek Saya</h2>
        <p>Berikut adalah beberapa proyek yang saya kerjakan dalam perjalanan saya.</p>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Modul I HTML</h5>
                    <p class="card-text">Membangun situs web dinamis menggunakan HTML5, untuk mempelajari struktur dasar halaman web dan tag HTML yang esensial.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Modul II CSS</h5>
                    <p class="card-text">Menggunakan CSS untuk mendesain dan memperindah tampilan web, mempelajari styling dasar dan layout responsif dengan Flexbox dan Grid.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Modul III Struktur Dasar PHP</h5>
                    <p class="card-text">Mempelajari dasar-dasar PHP untuk membangun aplikasi web dinamis, mempelajari variabel, struktur kontrol, dan fungsi dasar.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-4">
        <!-- Tombol untuk menuju ke halaman portfolio lengkap -->
        <a href="porfolio.php" class="btn btn-primary btn-lg">Lihat Semua Portfolio</a>
    </div>
</section>



    <!-- Bagian Kontak Saya -->
    <section id="contact" class="my-5">
        <div class="text-center">
            <h2>Kontak Saya</h2>
            <p>Jika Anda ingin menghubungi saya untuk diskusi, proyek, atau hanya sekedar bertanya, silakan kirim pesan melalui formulir di bawah ini!</p>
        </div>
        <form action="#" method="POST" class="mx-auto" style="max-width: 600px;">
            <div class="form-group">
                <label for="name">Nama Anda</label>
                <input type="text" id="name" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="form-group">
                <label for="email">Email Anda</label>
                <input type="email" id="email" class="form-control" placeholder="Masukkan email Anda" required>
            </div>
            <div class="form-group">
                <label for="message">Pesan Anda</label>
                <textarea id="message" class="form-control" rows="4" placeholder="Tulis pesan Anda di sini" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Kirim Pesan</button>
        </form>
    </section>
</div>

<?php
include('footer.php');
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</body>
</html>