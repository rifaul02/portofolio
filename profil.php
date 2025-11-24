<?php
include('header.php');
?>

<!-- Halaman Profil Saya -->
<section id="profile" class="my-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Foto Profil -->
            <div class="col-md-4 text-center">
            
            </div>
            
            <!-- Informasi Pribadi -->
            <div class="col-md-8">
                <h2 class="display-4 font-weight-bold">Rifaul Azhar</h2>
                <p class="text-muted mb-4"><strong>Mahasiswa Sistem Informasi</strong></p>
                <p class="lead">Saya Rifaul Azhar, mahasiswa yang sangat antusias dengan dunia teknologi. Memiliki passion di bidang desain grafis dan pemrograman yang mendorong saya untuk terus belajar dan berkembang. Teknologi adalah alat saya untuk menciptakan solusi yang inovatif dan efektif, serta memberikan pengalaman visual yang menarik bagi penggunanya.</p>
                
                <!-- Informasi Kontak -->
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Tanggal Lahir:</strong> 02.12.2005</p>
                        <p><strong>Usia:</strong> 20</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong> rifaulazhar2@gmail.com</p>
                        <p><strong>Telepon:</strong> 0878-1093-4036</p>
                    </div>
                </div>

                <!-- Informasi Lainnya -->
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Kewarganegaraan:</strong> Indonesia</p>
                        <p><strong>Pendidikan:</strong> Institut Teknologi Mojosari</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Alamat:</strong> Nganjuk, Jawa Timur</p>
                    </div>
                
        </div>
    </div>
</section>

<?php
include('footer.php');
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>

<!-- Custom CSS Styling -->
<style>
    /* Hover effect on profile picture */
    .img-fluid:hover {
        transform: scale(1.1);
    }

    /* Add a shadow effect on profile image */
    .shadow-lg {
        box-shadow: 0 10px 15px rgba(0,0,0,0.1);
    }

    /* Styling for the profile text */
    .lead {
        font-size: 1.2rem;
        line-height: 1.6;
        color: #555;
    }

    /* Header styling */
    .display-4 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #333;
    }

    .font-weight-bold {
        font-weight: bold;
    }

    /* Small adjustments to text layout */
    .text-muted {
        font-size: 1rem;
        color: #6c757d;
    }

    .btn-primary {
        background-color:rgb(48, 67, 153);
        border-color: #007bff;
    }

    /* Ensure that buttons are not too wide */
    .btn-lg {
        font-size: 1.125rem;
        padding: 0.5rem 1.5rem;
    }
</style>
</body>
</html>