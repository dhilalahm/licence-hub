<?php
  include_once 'orders_crud.php';
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Software Ordering System : Orders</title>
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

  <div class="container-fluid">

    <div class="row">
      <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3">
        <div class="page-header">
          <h2><?php echo isset($_GET['edit']) ? 'Edit Order' : 'Create New Order'; ?></h2>
        </div>
        <form action="orders.php" method="post" class="form-horizontal">
          <div class="form-group">
            <label for="orderid" class="col-sm-3 control-label">ID</label>
            <div class="col-sm-9">
              <input name="oid" type="text" class="form-control" id="orderid" readonly placeholder="Created automatically" value="<?php if(isset($_GET['edit'])) echo $editrow['fld_order_num']; ?>">
            </div>
          </div>
          <div class="form-group">
            <label for="orderdate" class="col-sm-3 control-label">Order Date</label>
            <div class="col-sm-9">
              <input name="orderdate" type="text" class="form-control" id="orderdate" readonly placeholder="Created automatically" value="<?php if(isset($_GET['edit'])) echo date("d-m-Y", strtotime($editrow['fld_order_date'])); ?>">
            </div>
          </div>
          <div class="form-group">
            <label for="staff" class="col-sm-3 control-label">Staff</label>
            <div class="col-sm-9">
              <select name="sid" class="form-control" id="staff" required>
                <option value="">Please select</option>
                <?php
                try {
                  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                  $stmt = $conn->prepare("SELECT * FROM tbl_staffs_QA0067_pt2");
                  $stmt->execute();
                  $result = $stmt->fetchAll();
                }
                catch(PDOException $e) {
                  echo "Error: " . $e->getMessage();
                }
                foreach($result as $staffrow) {
                ?>
                  <?php if((isset($_GET['edit'])) && ($editrow['fld_staff_num']==$staffrow['fld_staff_num'])) { ?>
                  <option value="<?php echo $staffrow['fld_staff_num']; ?>" selected><?php echo $staffrow['fld_staff_fname']." ".$staffrow['fld_staff_lname']; ?></option>
                  <?php } else { ?>
                  <option value="<?php echo $staffrow['fld_staff_num']; ?>"><?php echo $staffrow['fld_staff_fname']." ".$staffrow['fld_staff_lname']; ?></option>
                  <?php } ?>
                <?php
                }
                $conn = null;
                ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="customer" class="col-sm-3 control-label">Customer</label>
            <div class="col-sm-9">
              <select name="cid" class="form-control" id="customer" required>
                <option value="">Please select</option>
                <?php
                try {
                  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                  $stmt = $conn->prepare("SELECT * FROM tbl_customers_QA0067_pt2");
                  $stmt->execute();
                  $result = $stmt->fetchAll();
                }
                catch(PDOException $e) {
                  echo "Error: " . $e->getMessage();
                }
                foreach($result as $custrow) {
                ?>
                  <?php if((isset($_GET['edit'])) && ($editrow['fld_customer_num']==$custrow['fld_customer_num'])) { ?>
                  <option value="<?php echo $custrow['fld_customer_num']; ?>" selected><?php echo $custrow['fld_customer_fname']." ".$custrow['fld_customer_lname']; ?></option>
                  <?php } else { ?>
                  <option value="<?php echo $custrow['fld_customer_num']; ?>"><?php echo $custrow['fld_customer_fname']." ".$custrow['fld_customer_lname']; ?></option>
                  <?php } ?>
                <?php
                }
                $conn = null;
                ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-3 col-sm-9">
              <?php if (isset($_GET['edit'])) { ?>
              <button class="btn btn-default" type="submit" name="update"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Update</button>
              <?php } else { ?>
              <button class="btn btn-default" type="submit" name="create"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Create</button>
              <?php } ?>
              <button class="btn btn-default" type="reset"><span class="glyphicon glyphicon-erase" aria-hidden="true"></span> Clear</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="row">
      <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
        <div class="page-header">
          <h2>Orders List</h2>
        </div>
        <table class="table table-striped table-bordered">
          <tr>
            <th>Order ID</th>
            <th>Order Date</th>
            <th>Staff</th>
            <th>Customer</th>
            <th></th>
          </tr>
          <?php
          // Read
          $per_page = 5;
          $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
          if ($page < 1) $page = 1;
          $start_from = ($page - 1) * $per_page;
          try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $conn->prepare("SELECT * FROM tbl_orders_QA0067_pt2, tbl_staffs_QA0067_pt2,
              tbl_customers_QA0067_pt2 WHERE
              tbl_orders_QA0067_pt2.fld_staff_num = tbl_staffs_QA0067_pt2.fld_staff_num AND
              tbl_orders_QA0067_pt2.fld_customer_num = tbl_customers_QA0067_pt2.fld_customer_num
              ORDER BY tbl_orders_QA0067_pt2.fld_order_num LIMIT :start, :per_page");
            $stmt->bindParam(':start', $start_from, PDO::PARAM_INT);
            $stmt->bindParam(':per_page', $per_page, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll();
          }
          catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
          }
          foreach($result as $orderrow) {
          ?>
          <tr>
            <td><?php echo $orderrow['fld_order_num']; ?></td>
            <td><?php echo date("d-m-Y", strtotime($orderrow['fld_order_date'])); ?></td>
            <td><?php echo $orderrow['fld_staff_fname']." ".$orderrow['fld_staff_lname']; ?></td>
            <td><?php echo $orderrow['fld_customer_fname']." ".$orderrow['fld_customer_lname']; ?></td>
            <td>
              <a href="orders_details.php?oid=<?php echo $orderrow['fld_order_num']; ?>" class="btn btn-warning btn-xs" role="button">Details</a>
              <a href="orders.php?edit=<?php echo $orderrow['fld_order_num']; ?>" class="btn btn-success btn-xs" role="button">Edit</a>
              <a href="orders.php?delete=<?php echo $orderrow['fld_order_num']; ?>" onclick="return confirm('Are you sure to delete?');" class="btn btn-danger btn-xs" role="button">Delete</a>
            </td>
          </tr>
          <?php
          }
          $conn = null;
          ?>
        </table>
      </div>
    </div>

    <div class="row">
      <div class="col-xs-12 col-sm-10 col-sm-offset-1 col-md-8 col-md-offset-2">
        <nav>
          <ul class="pagination">
          <?php
          try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_orders_QA0067_pt2");
            $stmt->execute();
            $total_records = $stmt->fetchColumn();
          }
          catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
          }
          $total_pages = max(1, ceil($total_records / $per_page));
          ?>
          <?php if ($page == 1) { ?>
            <li class="disabled"><span aria-hidden="true">&laquo;</span></li>
          <?php } else { ?>
            <li><a href="orders.php?page=<?php echo $page-1; ?>" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>
          <?php }
          for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $page)
              echo "<li class=\"active\"><a href=\"orders.php?page=$i\">$i</a></li>";
            else
              echo "<li><a href=\"orders.php?page=$i\">$i</a></li>";
          }
          ?>
          <?php if ($page >= $total_pages) { ?>
            <li class="disabled"><span aria-hidden="true">&raquo;</span></li>
          <?php } else { ?>
            <li><a href="orders.php?page=<?php echo $page+1; ?>" aria-label="Next"><span aria-hidden="true">&raquo;</span></a></li>
          <?php } ?>
          </ul>
        </nav>
      </div>
    </div>

  </div>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
