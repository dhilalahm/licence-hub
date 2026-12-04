<?php
  include_once 'database.php';
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Software Ordering System : Products Details</title>
  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Licence Hub design -->
  <link href="https://fonts.googleapis.com/css?family=Inter:400,600,700" rel="stylesheet">
  <style type="text/css">
    body {
      font-family: 'Inter', Arial, sans-serif;
      color: #0f172a;
      background: #f8fafc;
    }
    .container-fluid {
      padding-bottom: 40px;
    }

    /* Navigation bar */
    .navbar-default {
      background: #ffffff;
      border: 0;
      border-bottom: 1px solid #e2e8f0;
      border-radius: 0;
    }
    .navbar-default .navbar-brand {
      color: #0f2744;
      font-weight: 700;
    }
    .navbar-default .navbar-nav > li > a {
      color: #475569;
    }
    .navbar-default .navbar-nav > li > a:hover {
      color: #2563eb;
    }

    /* Titles */
    .page-header {
      border-bottom: 2px solid #2563eb;
    }
    .page-header h2 {
      color: #0f2744;
      font-weight: 700;
    }

    /* Forms */
    .form-horizontal {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 24px 24px 8px;
    }
    .form-horizontal .control-label {
      color: #334155;
      font-weight: 600;
    }
    .form-control:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    /* Buttons */
    .btn-default {
      background: #2563eb;
      border-color: #2563eb;
      color: #ffffff;
      font-weight: 600;
    }
    .btn-default:hover, .btn-default:focus {
      background: #1d4ed8;
      border-color: #1d4ed8;
      color: #ffffff;
    }
    .btn-default[type="reset"] {
      background: #ffffff;
      border-color: #cbd5e1;
      color: #0f2744;
    }
    .btn-primary {
      background: #2563eb;
      border-color: #2563eb;
    }
    .btn-primary:hover, .btn-primary:focus {
      background: #1d4ed8;
      border-color: #1d4ed8;
    }

    /* Tables */
    .table {
      background: #ffffff;
    }
    .table > tbody > tr > th {
      background: #0f2744;
      color: #ffffff;
      border-color: #0f2744;
    }
    .table-striped > tbody > tr:nth-of-type(odd) {
      background: #f8fafc;
    }

    /* Pagination */
    .pagination > li > a {
      color: #2563eb;
    }
    .pagination > .active > a,
    .pagination > .active > a:hover {
      background: #2563eb;
      border-color: #2563eb;
    }

    /* Panels (details pages) */
    .panel {
      border-radius: 10px;
      overflow: hidden;
    }
    .panel-default > .panel-heading {
      background: #0f2744;
      color: #ffffff;
      border-color: #0f2744;
    }
    .well {
      background: #ffffff;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <?php include_once 'nav_bar.php'; ?>

  <?php
  try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT * FROM tbl_products_QA0067_pt2 WHERE fld_product_num = :pid");
    $stmt->bindParam(':pid', $pid, PDO::PARAM_STR);
    $pid = $_GET['pid'];
    $stmt->execute();
    $readrow = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
  }
  $conn = null;
  ?>

  <div class="container-fluid">
    <div class="row">
      <div class="col-xs-12 col-sm-5 col-sm-offset-1 col-md-4 col-md-offset-2 well well-sm text-center">
        <?php if ($readrow['fld_product_image'] == "") {
          echo "No image";
        }
        else { ?>
        <img src="products/<?php echo $readrow['fld_product_image']; ?>" class="img-responsive">
        <?php } ?>
      </div>
      <div class="col-xs-12 col-sm-5 col-md-4">
        <div class="panel panel-default">
          <div class="panel-heading"><strong>Product Details</strong></div>
          <div class="panel-body">
            Below are specifications of the product.
          </div>
          <table class="table">
            <tr>
              <td class="col-xs-4 col-sm-4 col-md-4"><strong>Product ID</strong></td>
              <td><?php echo $readrow['fld_product_num']; ?></td>
            </tr>
            <tr>
              <td><strong>Name</strong></td>
              <td><?php echo $readrow['fld_product_name']; ?></td>
            </tr>
            <tr>
              <td><strong>Price</strong></td>
              <td>QAR <?php echo number_format($readrow['fld_product_price'], 2); ?></td>
            </tr>
            <tr>
              <td><strong>Vendor</strong></td>
              <td><?php echo $readrow['fld_product_vendor']; ?></td>
            </tr>
            <tr>
              <td><strong>Platform</strong></td>
              <td><?php echo $readrow['fld_product_platform']; ?></td>
            </tr>
            <tr>
              <td><strong>Quantity</strong></td>
              <td><?php echo $readrow['fld_product_quantity']; ?></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
