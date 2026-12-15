<?php
session_start();
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <style>
      html {
        scroll-behavior: smooth;
        scroll-padding-top: 4rem;
      }

      @media (prefers-reduced-motion: reduce) {
        html {
          scroll-behavior: auto;
        }
      }

      body {
        font-family: Arial, Helvetica, sans-serif;
      }

      body[data-bs-theme="dark"] {
        color: #f8f9fa;
        background-color: #121820;
      }

      body[data-bs-theme="dark"] .navbar.bg-white,
      body[data-bs-theme="dark"] .card-footer.bg-white {
        color: #f8f9fa !important;
        background-color: #212529 !important;
      }

      body[data-bs-theme="dark"] .navbar {
        --bs-navbar-color: #dee2e6;
        --bs-navbar-hover-color: #fff;
        --bs-navbar-brand-color: #fff;
        --bs-navbar-brand-hover-color: #fff;
      }

      body[data-bs-theme="dark"] .navbar-toggler {
        border-color: #6c757d;
      }

      body[data-bs-theme="dark"] .navbar-toggler-icon {
        filter: invert(1);
      }

      body[data-bs-theme="dark"] .bg-sky-blue {
        color: #f8f9fa;
        background-color: #1c2732;
      }

      body[data-bs-theme="dark"] .card {
        --bs-card-bg: #212529;
        --bs-card-color: #f8f9fa;
      }

      body[data-bs-theme="dark"] .table {
        --bs-table-color: #f8f9fa;
      }

      body[data-bs-theme="dark"] #themeControls .btn.active {
        color: #212529;
        background-color: #f8f9fa;
        border-color: #f8f9fa;
      }

      #scrollToTop {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        z-index: 1030;
      }

      h1,
      h2,
      h3 {
        font-weight: 700;
      }

      .bg-sky-blue {
        background-color: #e0f2fe;
      }

      .image-placeholder {
        display: flex;
        min-height: 12rem;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        color: #075985;
        text-align: center;
        background: repeating-linear-gradient(
          135deg,
          #bae6fd,
          #bae6fd 1rem,
          #e0f2fe 1rem,
          #e0f2fe 2rem
        );
      }

      .hero-image {
        max-height: 20rem;
        object-fit: cover;
      }

      .article-image {
        height: 12rem;
        object-fit: cover;
      }

      .gallery-image {
        width: 100%;
        height: clamp(16rem, 55vw, 32rem);
        object-fit: cover;
      }

      .carousel-control-prev-icon,
      .carousel-control-next-icon {
        padding: 1.25rem;
        border-radius: 50%;
        background-color: #842029;
        background-size: 55%;
      }

      .schedule-time {
        font-weight: bolder;
      }
    </style>
  </head>
  <body>
    <header class="sticky-top">
      <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
          <a class="navbar-brand fw-bold" href="#hero">My Daily Journal</a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Buka navigasi"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link" href="#hero">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#article">Artikel</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#gallery">Galeri</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#schedule">Jadwal</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#profile">Profil</a>
              </li>
              <li class="nav-item">
                <?php if (isset($_SESSION['username'])): ?>
                  <a class="nav-link" href="admin.php?page=article#article">Dashboard</a>
                <?php else: ?>
                  <a class="nav-link" href="login.php">Login</a>
                <?php endif; ?>
              </li>
              <li class="nav-item ms-lg-2">
                <div
                  id="themeControls"
                  class="btn-group"
                  role="group"
                  aria-label="Pilih tema"
                >
                  <button
                    id="darkThemeButton"
                    type="button"
                    class="btn btn-sm btn-outline-secondary"
                    aria-pressed="false"
                  >
                    <i class="bi bi-moon-fill me-1" aria-hidden="true"></i>
                  </button>
                  <button
                    id="lightThemeButton"
                    type="button"
                    class="btn btn-sm btn-outline-secondary active"
                    aria-pressed="true"
                  >
                    <i class="bi bi-sun-fill me-1" aria-hidden="true"></i>
                  </button>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main>
      <section id="hero" class="bg-sky-blue py-5">
        <div class="container">
          <div
            class="row align-items-center g-4 flex-column-reverse flex-sm-row"
          >
            <div class="col-sm-6 text-center text-sm-start">
              <p class="text-danger-emphasis text-uppercase fw-semibold mb-2">
                Wirang by Denny Caknan
              </p>
              <h1 class="display-4 fw-bold">Bro rusdi asal Ngawi.</h1>
              <p class="lead mb-0">
                Seorang pemusik sukses, inspiratif, dengan gaya rap yang
                fenomenal. Please don't search this public figure(Rusdi) on
                internet.
              </p>
              <div class="mt-4 fw-semibold" aria-label="Tanggal dan waktu saat ini">
                <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>
                <time id="currentDate"></time>
                <span class="mx-2" aria-hidden="true">|</span>
                <i class="bi bi-clock me-1" aria-hidden="true"></i>
                <time id="currentTime"></time>
              </div>
            </div>
            <div class="col-sm-6">
              <img
                src="./img/hero.jpg"
                class="img-fluid w-100 hero-image rounded-4 shadow-sm"
                alt="Suasana yang menginspirasi untuk memulai hari"
              />
            </div>
          </div>
        </div>
      </section>

      <section id="article" class="py-5">
        <div class="container">
          <div class="text-center mb-4">
            <p class="text-danger text-uppercase fw-semibold mb-2">
              Bacaan terbaru
            </p>
            <h2 class="display-6 fw-bold">Artikel pilihan</h2>
            <p class="text-secondary mb-0">
              Inspirasi sederhana untuk menemani keseharianmu.
            </p>
          </div>
          <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-4">
              <article class="card h-100 shadow-sm">
                <img
                  src="./img/article-1.jpg"
                  class="card-img-top article-image"
                  alt="Ilustrasi karakter beruang putih tersenyum dengan latar hijau"
                />
                <div class="card-body">
                  <h3 class="card-title h5">Tutu beruang kutub toxic</h3>
                  <p class="card-text">
                    Seekor beruang kutub yang sering membuat rusuh dan berkata
                    kasar, tidak boleh dicontoh ya adik adik
                  </p>
                </div>
                <div class="card-footer bg-white text-secondary small">
                  <time datetime="2026-10-27">27 Oktober 2026</time>
                </div>
              </article>
            </div>
            <div class="col-12 col-md-4">
              <article class="card h-100 shadow-sm">
                <img
                  src="./img/article-2.jpg"
                  class="card-img-top article-image"
                  alt="Meme ikan-ikan kecil dengan tangan berdoa dan tulisan 'TERI MAKASIH'"
                />
                <div class="card-body">
                  <h3 class="card-title h5">Teri Makasih, Ikan Asin</h3>
                  <p class="card-text">
                    Pagi pagi jemur teri<br />
                    terima kasih kang rusdi.
                  </p>
                </div>
                <div class="card-footer bg-white text-secondary small">
                  <time datetime="2026-10-24">24 Oktober 2026</time>
                </div>
              </article>
            </div>
            <div class="col-12 col-md-4">
              <article class="card h-100 shadow-sm">
                <img
                  src="./img/article-3.jpg"
                  class="card-img-top article-image"
                  alt="Ilustrasi karakter berjubah hitam dan berkacamata hitam dengan sabit"
                />
                <div class="card-body">
                  <h3 class="card-title h5">Martin, malaikat magang</h3>
                  <p class="card-text">
                    Pencabut nyawa yang sering salah pick, lugu, tapi salah satu
                    diantara malaikat terkuat.
                  </p>
                </div>
                <div class="card-footer bg-white text-secondary small">
                  <time datetime="2026-10-20">20 Oktober 2026</time>
                </div>
              </article>
            </div>
            <div class="col-12 col-md-4">
              <article class="card h-100 shadow-sm">
                <img
                  src="./img/article-4.jpg"
                  class="card-img-top article-image"
                  alt="Tok Dalang 'mengerikan!!'"
                />
                <div class="card-body">
                  <h3 class="card-title h5">Hantu Durian, Mengerikan!</h3>
                  <p class="card-text">
                    Telah dilaporkan terdapat fenomena hantu durian di kampung
                    durian runtuh, konon hantu tersebut bernama "dalang satoru"
                  </p>
                </div>
                <div class="card-footer bg-white text-secondary small">
                  <time datetime="2026-10-16">16 Oktober 2026</time>
                </div>
              </article>
            </div>
            <div class="col-12 col-md-4">
              <article class="card h-100 shadow-sm">
                <img
                  src="./img/article-5.jpg"
                  class="card-img-top article-image"
                  alt="Papa zola"
                />
                <div class="card-body">
                  <h3 class="card-title h5">Papa zola</h3>
                  <p class="card-text">
                    Jangan sesekali permainkan perasaan seorang lelaki. kalau
                    tak suke, buatlah care tak suke!...
                  </p>
                </div>
                <div class="card-footer bg-white text-secondary small">
                  <time datetime="2026-10-12">12 Oktober 2026</time>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section id="gallery" class="bg-sky-blue py-5">
        <div class="container">
          <div class="text-center mb-4">
            <p class="text-danger text-uppercase fw-semibold mb-2">
              Potongan cerita
            </p>
            <h2 class="display-6 fw-bold">Galeri keseharian</h2>
          </div>
          <div
            id="journalGallery"
            class="carousel slide"
            aria-label="Galeri foto Daily Journal"
          >
            <div class="carousel-indicators">
              <button
                type="button"
                data-bs-target="#journalGallery"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Slide 1"
              ></button>
              <button
                type="button"
                data-bs-target="#journalGallery"
                data-bs-slide-to="1"
                aria-label="Slide 2"
              ></button>
              <button
                type="button"
                data-bs-target="#journalGallery"
                data-bs-slide-to="2"
                aria-label="Slide 3"
              ></button>
              <button
                type="button"
                data-bs-target="#journalGallery"
                data-bs-slide-to="3"
                aria-label="Slide 4"
              ></button>
              <button
                type="button"
                data-bs-target="#journalGallery"
                data-bs-slide-to="4"
                aria-label="Slide 5"
              ></button>
            </div>
            <div class="carousel-inner rounded-4 overflow-hidden">
              <div class="carousel-item active">
                <img
                  src="./img/gallery-1.jpg"
                  class="gallery-image"
                  alt="Matahari terbit menyinari perbukitan berkabut"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="./img/gallery-2.jpg"
                  class="gallery-image"
                  alt="Jalan membelah kawasan perbukitan batu merah"
                  loading="lazy"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="./img/gallery-3.jpg"
                  class="gallery-image"
                  alt="Sungai mengalir di antara pepohonan dan pegunungan berkabut"
                  loading="lazy"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="./img/gallery-4.jpg"
                  class="gallery-image"
                  alt="Rumah kayu di tepi danau dengan latar pegunungan"
                  loading="lazy"
                />
              </div>
              <div class="carousel-item">
                <img
                  src="./img/gallery-5.jpg"
                  class="gallery-image"
                  alt="Perahu kecil di danau biru kehijauan yang dikelilingi pegunungan"
                  loading="lazy"
                />
              </div>
            </div>
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#journalGallery"
              data-bs-slide="prev"
              aria-label="Slide sebelumnya"
            >
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
              ></span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#journalGallery"
              data-bs-slide="next"
              aria-label="Slide berikutnya"
            >
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"
              ></span>
            </button>
          </div>
        </div>
      </section>

      <section class="container mt-3 mb-3" id="schedule">
        <div class="row mb-3">
          <div class="col-12">
            <h2 class="text-center">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h2>
          </div>
        </div>
        <div class="row g-3 justify-content-center">
          <div class="col-11 col-md-3">
            <div class="card h-100 border-primary">
              <div class="card-header bg-primary text-center">Senin</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">09:30 - 12:00</span><br />
                  <span>Logika Informatika</span><br />
                  <span>Ruang H.3.1</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">14:10 - 15:50</span> <br />
                  <span>Basis Data</span> <br />
                  <span>Ruang H.3.1</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-success">
              <div class="card-header bg-success text-center">Selasa</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">07:00 - 09:30</span><br />
                  <span>Sistem Operasi</span><br />
                  <span>Ruang H.3.1</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">12:30 - 15:00</span> <br />
                  <span>Rekayasa Perangkat Lunak</span> <br />
                  <span>Ruang H.5.8</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-center">Rabu</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">09:30 - 12:00</span><br />
                  <span>Kriptografi</span><br />
                  <span>Ruang H.7.1</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">12:30 - 14:10</span> <br />
                  <span>Pemrograman Berbasis Web</span> <br />
                  <span>Ruang H.7.1</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">16:20 - 18:00</span> <br />
                  <span>Basis Data</span> <br />
                  <span>Ruang D.3.M</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-warning">
              <div class="card-header bg-warning text-center">Kamis</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">Tidak ada jadwal</span><br />
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-info">
              <div class="card-header bg-info text-center">Jumat</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">09:30 - 12:00</span><br />
                  <span>Probabilitaas & Statistika</span><br />
                  <span>Ruang H.3.1</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">12:30 - 15:00</span> <br />
                  <span>Data Mining</span> <br />
                  <span>Ruang H.5.8</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-secondary">
              <div class="card-header bg-secondary text-center">Sabtu</div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">08:00 - 10:00</span><br />
                  <span>Bimbingan Karir</span><br />
                  <span>Online</span>
                </div>
                <div class="my-3 text-center">
                  <span class="schedule-time">10:30 - 12:00</span> <br />
                  <span>Bimbingan Skripsi</span> <br />
                  <span>Online</span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-11 col-md-3">
            <div class="card h-100 border-dark">
              <div class="card-header bg-dark text-center text-white">
                Minggu
              </div>
              <div class="card-body">
                <div class="my-3 text-center">
                  <span class="schedule-time">Tidak ada jadwal</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section
        id="profile"
        class="container"
        style="margin-top: 100px; margin-bottom: 100px"
      >
        <div class="row justify-content-center">
          <h1
            class="text-center"
            style="font-size: xx-large; font-weight: bolder"
          >
            Profil Mahasiswa
          </h1>
        </div>
        <div class="row mt-5 justify-content-center">
          <div class="col-12 col-md-3 d-flex justify-content-center">
            <img
              src="./img/avatar.jpeg"
              width="300"
              height="300"
              alt=""
              class="rounded-circle"
            />
          </div>
          <div class="col-12 col-md-7 mt-4 mt-md-0">
            <h2
              style="font-size: x-large; font-weight: bold"
              class="mb-3 text-center text-md-start"
            >
              Muhamad Syahdan Farisqi
            </h2>
            <table class="table table-borderless">
              <tbody>
                <tr>
                  <td style="font-size: large; font-weight: bold">NIM</td>
                  <td>: A11.2025.16350</td>
                </tr>
                <tr>
                  <td style="font-size: large; font-weight: bold">
                    Program Studi
                  </td>
                  <td>: Teknik Informatika</td>
                </tr>
                <tr>
                  <td style="font-size: large; font-weight: bold">Email</td>
                  <td>: 111202516350@mhs.dinus.ac.id</td>
                </tr>
                <tr>
                  <td style="font-size: large; font-weight: bold">Telepon</td>
                  <td>: +6282228029718</td>
                </tr>
                <tr>
                  <td style="font-size: large; font-weight: bold">Alamat</td>
                  <td>: Jl. Samirejo, Coprayan - Buaran, Pekalongan.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>

    <button
      id="scrollToTop"
      type="button"
      class="btn btn-danger rounded-circle shadow"
      aria-label="Kembali ke atas"
      hidden
    >
      <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <footer class="bg-dark text-white py-4">
      <div
        class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3"
      >
        <p class="mb-0">
          &copy; 2026 Daily Journal. Copyright by Cumi Hytam Pak Kris
        </p>
        <nav aria-label="Media sosial">
          <ul class="list-unstyled d-flex gap-3 mb-0">
            <li>
              <a
                class="link-light fs-4"
                href="https://www.instagram.com/farisqi__s?cplk=bjJkMWJ1dGZjOW9p"
                aria-label="Instagram"
              >
                <i class="bi bi-instagram" aria-hidden="true"></i>
              </a>
            </li>
            <li>
              <a
                class="link-light fs-4"
                href="https://www.linkedin.com/in/syahdan-farisqi-3b2270349"
                aria-label="Linkedin Account"
              >
                <i class="bi bi-linkedin" aria-hidden="true"></i>
              </a>
            </li>
            <li>
              <a
                class="link-light fs-4"
                href="https://github.com/syahdan-itt"
                aria-label="Github Profile"
              >
                <i class="bi bi-github" aria-hidden="true"></i>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script>
      const currentDate = document.getElementById("currentDate");
      const currentTime = document.getElementById("currentTime");
      const darkThemeButton = document.getElementById("darkThemeButton");
      const lightThemeButton = document.getElementById("lightThemeButton");
      const scrollToTopButton = document.getElementById("scrollToTop");

      function updateDateTime() {
        const now = new Date();
        const pad = (value) => String(value).padStart(2, "0");
        currentDate.dateTime = `${now.getFullYear()}-${pad(
          now.getMonth() + 1
        )}-${pad(now.getDate())}`;
        currentDate.textContent = new Intl.DateTimeFormat("id-ID", {
          weekday: "long",
          day: "numeric",
          month: "long",
          year: "numeric",
        }).format(now);
        currentTime.dateTime = `${pad(now.getHours())}:${pad(
          now.getMinutes()
        )}:${pad(now.getSeconds())}`;
        currentTime.textContent = new Intl.DateTimeFormat("id-ID", {
          hour: "2-digit",
          minute: "2-digit",
          second: "2-digit",
          hour12: false,
        }).format(now);
      }

      function setTheme(theme) {
        document.body.dataset.bsTheme = theme;
        const isDark = theme === "dark";
        darkThemeButton.classList.toggle("active", isDark);
        darkThemeButton.setAttribute("aria-pressed", String(isDark));
        lightThemeButton.classList.toggle("active", !isDark);
        lightThemeButton.setAttribute("aria-pressed", String(!isDark));
      }

      darkThemeButton.addEventListener("click", function () {
        setTheme("dark");
      });

      lightThemeButton.addEventListener("click", function () {
        setTheme("light");
      });

      function updateScrollToTopButton() {
        scrollToTopButton.hidden = window.scrollY < 300;
      }

      window.addEventListener("scroll", updateScrollToTopButton, {
        passive: true,
      });

      scrollToTopButton.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      updateDateTime();
      window.setInterval(updateDateTime, 1000);
      updateScrollToTopButton();
    </script>
  </body>
</html>
