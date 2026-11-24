<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>API Monitor</title>
  <link rel="stylesheet" href="../../../assets/bootstrap-5.0.2-dist/css/bootstrap.css">
  <script src="/assets/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js" defer></script>

  <link rel="stylesheet" href="../../../assets/bootstrap-icons-1.13.1/bootstrap-icons.css">



  <link href="../../../assets/datatable-v3.1.5/datatables.min.css" rel="stylesheet">

  <script src="../../../assets/datatable-v3.1.5/datatables.min.js"></script>

  <script src="../../../assets/chartjs-v4.6.2/chartjs.js"></script>
</head>

<body>


<?php $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>


<?php require_once(__DIR__.'/navbar.php'); ?>

<?php


if(isset($_SESSION['message'])){
  $msg = $_SESSION['message']['msg'];
  $status = $_SESSION['message']['status'];

   if ($status === 'danger') {
        $status = 'error';
    }

    $safeMsg = json_encode($msg, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    $safeStatus = json_encode($status, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

    static $swalLoaded = false;
    if (!$swalLoaded) {
        $swalLoaded = true;
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    }

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                text: {$safeMsg},
                icon: {$safeStatus},
                confirmButtonText: 'OK'
            });
        });
    </script>";



    clear_message();

}


?>