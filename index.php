<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>MyWebsiteGwej</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="icon" href="img/logo.png" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>

<!-- HASAN BAIS A.H A11.2025.16611 -->

  <body>
    <!-- nav begin -->
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">MyWebsiteGwej</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mS-auto mb-2 mb-lg-0 text-dark">
        <li class="nav-item">
            <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
        </li>
                <li class="nav-item">
            <a class="nav-link" href="#Schedule">Schedule</a>
        </li>
                <li class="nav-item">
            <a class="nav-link" href="#me">About Me</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
        </li>
      </ul>
      <!-- theme switcher begin -->
      <div class="d-flex gap-2 ms-lg-auto">
        <button id="btnDark" class="btn btn-dark btn-sm" type="button">
          <i class="bi bi-moon-stars-fill"></i> Dark
        </button>
        <button id="btnLight" class="btn btn-light btn-sm border" type="button">
          <i class="bi bi-sun-fill"></i> Light
        </button>
      </div>
      <!-- theme switcher end -->
    </div>
  </div>
</nav>

<!-- nav end -->
<!-- hero begin -->
<section id="hero" class="text-center p-5 bg-info-subtle text-sm-start" >

<div class="container">
  <div class="d-sm-flex flex-sm-row-reverse align-items-center">
    <img src="img/banner.jpg" class="img-fluid" width="300" />
    <div>
        <h1 class="fw-bold display-4">
            Create Memories, Save Memories, Everyday
        </h1>
        <h4 class="lead display-6">
            Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
        </h4>
        <!-- tanggal & jam begin -->
        <p class="fs-5 fw-semibold mt-3">
            <i class="bi bi-calendar-event"></i> <span id="tanggal"></span>
            &nbsp;|&nbsp;
            <i class="bi bi-clock"></i> <span id="jam"></span>
        </p>
        <!-- tanggal & jam end -->
    </div>
  </div>
</div>

</section>
<!-- hero end -->

<!-- article begin --> 
<section id="article" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
 
        ?>

<!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end -->       
<?php
}
?>

</section>
<!-- article end -->

<!-- gallery begin -->
<section id="gallery" class="text-center p-5 bg-info-subtle" >

    <div class="container">
        <h1 class="fw-bold display-4 pb-3">galerry</h1>
        <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/galeri1.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/galeri2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/galeri3.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/galeri4.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/galeri5.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>

</section>
<!-- gallery end -->

<!-- Jadwal -->
<section id="Schedule" class="text-center p-5">

    <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary text-primary">Senin</h5>
                        <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Selasa</h5>
                        <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p>
                    </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Rabu</h5>
                        <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</p>
                    </div>
                    </div>
                </div>
                <div class="col-sm-8">
                <div class="card h-100">
                    <div class="card-body">
                    <h5 class="card-title text-primary">kamis - jumat</h5>
                    <p class="card-text">
                        This is a wider card with supporting text below as a natural
                        lead-in to additional content. This card has even longer content
                        than the first to show that equal height action.
                    </p>
                    </div>
                </div>
                </div>
                <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                    <h5 class="card-title text-primary">Sabtu</h5>
                    <p class="card-text">
                        This is a wider card with supporting text below as a natural
                        lead-in to additional content. This card has even longer content
                        than the first to show that equal height action.
                    </p>
                    </div>
                </div>
                </div>
                </div>
    </div>
</section>

<!-- Jadwal end -->

<!-- HASAN BAIS A.H A11.2025.16611 -->

<!-- about me start -->

<section id="me" class="text-center p-5 bg-info-subtle text-sm-start" >

<div class="container">
  <div class="d-flex flex-column flex-sm-row align-items-center gap-4">
    <img src="img/banner.jpg" class="rounded-circle object-fit-cover" width="250" height="250" />
    <div>
        <h1 class="fw-bold display-4">
            About Me
        </h1>
        <h4 class="lead">
           Lorem ipsum dolor sit, amet consectetur adipisicing elit. Error quod ipsum culpa rem obcaecati magnam modi sunt molestias doloribus, non odio in! Facilis accusantium laboriosam sunt? Repudiandae molestiae animi ea porro, error aliquam aliquid pariatur accusantium culpa id aspernatur modi sint dolore. Maxime iure cupiditate delectus a aliquid maiores alias.

        </h4>
    </div>
  </div>
</div>

</section>

<!-- about me end -->

</section>
<!-- footer begin -->
<footer class="text-center p-5">

    <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
    </div>

    <div>Nama Mahasiswa &copy; 2023</div>

</footer>
<!-- footer end -->

<!-- Tombol Back to Top -->
<button
  id="backToTop"
  class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
>
  <i class="bi bi-arrow-up" title="Back to Top"></i>
</button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      // ===== 1. TANGGAL & JAM REAL TIME =====
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        // bulan di javascript mulai dari 0, jadi pakai array
        const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      tampilWaktu();
      setInterval(tampilWaktu, 1000);

      // ===== 2. SCROLL TO TOP =====
      const backToTop = document.getElementById("backToTop");

      // tombol muncul kalau halaman sudah di-scroll ke bawah
      window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
          backToTop.classList.remove("d-none");
        } else {
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // ===== 3. THEME SWITCHER (DARK / LIGHT) =====
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");
      const ikonFooter = document.querySelectorAll("footer a i");

      btnDark.addEventListener("click", function () {
        // background gelap, teks terang
        document.documentElement.setAttribute("data-bs-theme", "dark");
        for (let i = 0; i < ikonFooter.length; i++) {
          ikonFooter[i].classList.remove("text-dark");
          ikonFooter[i].classList.add("text-light");
        }
      });

      btnLight.addEventListener("click", function () {
        // background terang, teks gelap (default)
        document.documentElement.setAttribute("data-bs-theme", "light");
        for (let i = 0; i < ikonFooter.length; i++) {
          ikonFooter[i].classList.remove("text-light");
          ikonFooter[i].classList.add("text-dark");
        }
      });
    </script>
  </body>
</html>