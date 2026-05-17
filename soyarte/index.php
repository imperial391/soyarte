<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soy Arte 🖌️🎨</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("components/navbar.php"); ?>
  <!-- El resto de tu index queda exactamente igual -->
  <div class="header text-center my-4">
    <img src="images/Arty.png" class="arty" alt="Arty Grande">
    <div class="textos">
      <h1>Soy Arte</h1>
      <h3 class="subtitulo">El arte es la ventana a tu alma</h3>
    </div>
  </div>

  <div class="container mt-4">
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/pinturas.jpeg" class="d-block w-100" alt="Pinturas">
          <div class="carousel-caption"><h5>Pinturas</h5></div>
        </div>
        <div class="carousel-item">
          <img src="images/musica.jpeg" class="d-block w-100" alt="Música">
          <div class="carousel-caption"><h5>Música</h5></div>
        </div>
        <div class="carousel-item">
          <img src="images/Poemas.jpeg" class="d-block w-100" alt="Poemas">
          <div class="carousel-caption"><h5>Poemas</h5></div>
        </div>
        <div class="carousel-item">
          <img src="images/manualidades.jpeg" class="d-block w-100" alt="Manualidades">
          <div class="carousel-caption"><h5>Manualidades</h5></div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </div>

  <div class="info-soyarte">
    <h1>¿Qué es Soy Arte?</h1>
    <div class="contenido">
      <div>
        <p>Soy Arte es mucho más que una plataforma digital: es un espacio creado para inspirar, crear y conectar a artistas de todas las disciplinas. Aquí podrás demostrar y compartir tu talento en áreas como música, pintura, manualidades y poesía, formando parte de una comunidad creativa llena de ideas y expresión.<br><br>
        Sumérgete en experiencias interactivas a través de nuestra realidad virtual y disfruta de un espacio creativo único, donde podrás pintar, guardar tus dibujos y dar vida a tu imaginación.<br><br>
        Además, Soy Arte cuenta con una tienda en línea especializada en artículos de arte, donde podrás encontrar productos creativos, vender tus propias creaciones e interactuar con diferentes artistas.</p>
      </div>
      <img class="fondo" src="images/fondo.jpg" alt="Fondo arte">
    </div>
    <div class="realidad-virtual">
      <div class="video">
        <video src="videos/video-soy-arte.mp4" class="object-fit-cover" autoplay muted loop controls source></video>
        <p class="text-center">Explora nuestro museo virtual y vive una experiencia interactiva única.</p>
      </div>
    </div>
  </div>

  <hr>

  <section class="py-5 bg-light">
    <header class="conocimiento text-center mb-4">
      <h1 class="fw-bold">Conoce más sobre el arte</h1>
    </header>
    <div class="container">
      <div id="carouselArte" class="carousel slide carousel-fade shadow rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselArte" data-bs-slide-to="0" class="active" aria-current="true"></button>
          <button type="button" data-bs-target="#carouselArte" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#carouselArte" data-bs-slide-to="2"></button>
          <button type="button" data-bs-target="#carouselArte" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="images/img-info.jpeg" class="d-block w-100 carousel-img" alt="Arte 1" loading="lazy">
          </div>
          <div class="carousel-item">
            <img src="images/img-info2.jpeg" class="d-block w-100 carousel-img" alt="Arte 2" loading="lazy">
          </div>
          <div class="carousel-item">
            <img src="images/img-info3.jpeg" class="d-block w-100 carousel-img" alt="Arte 3" loading="lazy">
          </div>
          <div class="carousel-item">
            <img src="images/img-info4.jpeg" class="d-block w-100 carousel-img" alt="Arte 4" loading="lazy">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselArte" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselArte" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Siguiente</span>
        </button>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.addEventListener("scroll", () => {
      const section = document.querySelector(".info-soyarte");
      if (section) {
        const position = section.getBoundingClientRect().top;
        const screen = window.innerHeight;
        if (position < screen - 100) {
          section.classList.add("visible");
        }
      }
    });
  </script>

</body>
</html>