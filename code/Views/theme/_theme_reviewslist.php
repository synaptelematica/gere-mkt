<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <?php
  $servidor = filter_input(INPUT_SERVER, 'SERVER_NAME', FILTER_SANITIZE_STRING);
  ?>
  <!-- Google Tag Manager -->
  <script>
    (function(w, d, s, l, i) {
      w[l] = w[l] || [];
      w[l].push({
        'gtm.start': new Date().getTime(),
        event: 'gtm.js'
      });
      var f = d.getElementsByTagName(s)[0],
        j = d.createElement(s),
        dl = l != 'dataLayer' ? '&l=' + l : '';
      j.async = true;
      j.src =
        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
      f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', '<?php echo BASE['gtm']; ?>');
  </script>
  <!-- End Google Tag Manager -->

  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= BASE['url'] . '/' . 'public/assets/bootstrap-5.3.3/css/bootstrap.min.css' ?> " />
  <link rel="stylesheet" href="<?= BASE['url'] . '/' . 'public/assets/bootstrap-5.3.3/css/offcanvas-navbar.css' ?>" />
  <!-- FontAwesome -->
  <link rel="stylesheet" href="<?= BASE['url'] . '/' . 'public/assets/fontawesome/css/all.min.css' ?>" />
  <!-- Style-->
  <link rel="stylesheet" href="<?= BASE['url'] . '/' . 'public/css/style_reviewslist.css' ?>" />
  <!-- Favicon -->
  <?php if (file_exists($mktreviews["0"]->favicon)) { ?>
    <link rel="shortcut icon" href="<?= BASE['url'] . '/' . $mktreviews["0"]->favicon ?>" />
  <?php } else { ?>
    <link rel="shortcut icon" href="<?= BASE['url'] . '/' . BASE['favicon'] ?>" />
  <?php } ?>
  <?= $head; ?>
</head>

<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo BASE['gtm']; ?>"
      height="0" width="0" style="display:none;visibility:hidden">
    </iframe>
  </noscript>
  <!-- End Google Tag Manager (noscript) -->


  <div>
    <header class="header-container">
      <?php
      include_once 'nav.php';
      ?>
    </header>

    <main class="main-container">
      <?= $v->section("content"); ?>
    </main>

    <footer class="footer-container row justify-content-center">

      <div class="footer-copyright">
        <a href="" class="teste">gere mkt</a> - Gerenciamento de Marketing Digital by <a href="https://synap.com.br" class="">Synap Digital</a> - © 2025 Copyright.
      </div>
    </footer>
  </div>

  <!-- Bootstrap js -->
  <script src="<?= BASE['url'] . '/' . 'public/assets/bootstrap-5.3.3/js/bootstrap.bundle.min.js' ?>"></script>
  <script src="<?= BASE['url'] . '/' . 'public/assets/bootstrap-5.3.3/js/offcanvas-navbar.js' ?>"></script>
  <!-- Google reCaptha js -->
  <script async src="https://www.google.com/recaptcha/api.js?render=6LdbpdQqAAAAAJ0CiilPxldaTnNA4_V5j92D_aUj"></script>
  <!-- JQuery js -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <!-- Functions js -->
  <script src="<?= BASE['url'] . '/' . 'public/js/functions_reviewslist.js' ?>"></script>
</body>

</html>