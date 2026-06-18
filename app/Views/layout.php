<?php
$hlm = "Home";
if(uri_string()!=""){
  $hlm = ucwords(uri_string());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>MY BURJO - <?php echo $hlm ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= base_url()?>NiceAdmin/assets/img/favicon.png" rel="icon">
  <link href="<?= base_url()?>NiceAdmin/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?= base_url()?>NiceAdmin/assets/css/style.css" rel="stylesheet">

  <style>
    /* ===== Burjo Color Theme ===== */
    :root {
      --burjo-green:      #2e8b1f;
      --burjo-green-dark: #236616;
      --burjo-mint:       #f0faf0;
      --burjo-pink:       #ffb3ba;
      --burjo-coral:      #ff6b6b;
    }

    /* Header */
    #header {
      background: var(--burjo-green) !important;
    }
    #header .logo span,
    #header .nav-link,
    #header .nav-link i,
    #header .toggle-sidebar-btn {
      color: #fff !important;
    }
    #header .search-form input {
      background: rgba(255,255,255,0.15);
      color: #fff;
      border: none;
    }
    #header .search-form input::placeholder { color: rgba(255,255,255,0.7); }
    #header .search-form button { color: #fff; }
    #header .badge-number { background: var(--burjo-coral) !important; }

    /* Sidebar */
    #sidebar {
      background: var(--burjo-mint) !important;
    }
    .sidebar-nav .nav-link {
      color: var(--burjo-green-dark) !important;
    }
    .sidebar-nav .nav-link:not(.collapsed),
    .sidebar-nav .nav-link:hover {
      background: rgba(46,139,31,0.12) !important;
      color: var(--burjo-green) !important;
    }
    .sidebar-nav .nav-link i {
      color: var(--burjo-green) !important;
    }

    /* Back to top */
    .back-to-top {
      background: var(--burjo-coral) !important;
    }

    /* Breadcrumb active */
    .breadcrumb-item.active { color: var(--burjo-green); }

    /* Card title border */
    .card-title { color: var(--burjo-green-dark); }
  </style>

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Mar 09 2023 with Bootstrap v5.2.3
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

<?= $this->include('components/header') ?>

<?= $this->include('components/sidebar') ?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Data Tables</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Home</li>
            <?php
	        if($hlm!="Home"){
	            ?>
	            <li class="breadcrumb-item"><?php echo $hlm?></li> 
	            <?php
	        }
            ?> 
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?php echo $hlm?></h5>
                <?= $this->renderSection('content') ?>
            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

<?= $this->include('components/footer') ?>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/echarts/echarts.min.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/quill/quill.min.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="<?= base_url()?>NiceAdmin/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="<?= base_url()?>NiceAdmin/assets/js/main.js"></script>

  <?= $this->renderSection('scripts') ?>

</body>

</html>