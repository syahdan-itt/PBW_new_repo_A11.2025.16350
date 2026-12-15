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
              <li>
                <a class="nav-link" href="login.php">Login</a>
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
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
