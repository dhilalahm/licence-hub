<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Software Ordering System : Home</title>
  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css?family=Inter:400,600,700" rel="stylesheet">
  <style type="text/css">
    body {
      font-family: 'Inter', Arial, sans-serif;
      color: #0f172a;
    }
    .navbar {
      margin-bottom: 0;
    }

    /* Hero: navy band */
    .hero {
      background: #0f2744;
      color: #ffffff;
      text-align: center;
      padding: 88px 0;
    }
    .hero-logo {
      display: inline-block;
      background: #ffffff;
      border-radius: 12px;
      padding: 8px 20px;
      margin-bottom: 32px;
    }
    .hero-logo img {
      width: 260px;
    }
    .hero h1 {
      margin-top: 0;
      font-size: 46px;
      font-weight: 700;
    }
    .hero p {
      font-size: 18px;
      color: #cbd5e1;
      margin-bottom: 32px;
    }
    .btn-blue {
      background: #2563eb;
      color: #ffffff;
      font-weight: 600;
      padding: 14px 28px;
    }
    .btn-blue:hover, .btn-blue:focus {
      background: #1d4ed8;
      color: #ffffff;
    }

    /* 3 cards */
    .cards {
      padding: 64px 0 40px;
    }
    .home-card {
      display: block;
      border: 1px solid #e2e8f0;
      border-radius: 10px;
      padding: 28px;
      margin-bottom: 24px;
      color: #0f172a;
    }
    .home-card:hover {
      text-decoration: none;
      border-color: #2563eb;
      color: #0f172a;
    }
    .home-card .glyphicon {
      font-size: 26px;
      color: #2563eb;
    }
    .home-card h3 {
      font-size: 19px;
      font-weight: 600;
      margin: 14px 0 8px;
    }
    .home-card p {
      color: #475569;
      margin: 0;
    }

    /* Vendors */
    .vendors {
      background: #f8fafc;
      border-top: 1px solid #e2e8f0;
      text-align: center;
      padding: 32px 0;
    }
    .vendors .label-text {
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: #64748b;
    }
    .vendors .names {
      font-size: 17px;
      font-weight: 600;
      color: #334155;
      margin: 0;
    }

    /* Footer */
    .footer {
      background: #0f2744;
      color: #cbd5e1;
      padding: 22px 0;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <?php include_once 'nav_bar.php'; ?>

  <!-- Hero -->
  <div class="hero">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-md-8 col-md-offset-2">
          <div class="hero-logo">
            <img src="logo.png" alt="Licence Hub logo" class="img-responsive">
          </div>
          <h1>Software licences, made simple.</h1>
          <p>Order genuine licences for Windows, macOS and Linux, and print the invoice in one click.</p>
          <a href="products.php" class="btn btn-blue btn-lg" role="button">Browse Products</a>
        </div>
      </div>
    </div>
  </div>

  <!-- 3 cards -->
  <div class="container cards">
    <div class="row">
      <div class="col-xs-12 col-sm-4">
        <a href="products.php" class="home-card">
          <span class="glyphicon glyphicon-th-large" aria-hidden="true"></span>
          <h3>Products</h3>
          <p>See all licences with their vendor, platform and price.</p>
        </a>
      </div>
      <div class="col-xs-12 col-sm-4">
        <a href="orders.php" class="home-card">
          <span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>
          <h3>Orders</h3>
          <p>Create an order for a customer and add products to it.</p>
        </a>
      </div>
      <div class="col-xs-12 col-sm-4">
        <a href="orders.php" class="home-card">
          <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
          <h3>Invoices</h3>
          <p>Generate a clean invoice with the grand total, ready to print.</p>
        </a>
      </div>
    </div>
  </div>

  <!-- Vendors and logo -->
  <div class="vendors">
    <div class="container">
      <p class="label-text">Licences from</p>
      <p class="names">Microsoft &middot; JetBrains &middot; Adobe &middot; Autodesk &middot; Kaspersky &middot; Google</p>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="container">
      <span class="pull-left">Licence Hub W.L.L. &middot; Doha, Qatar</span>
      <span class="pull-right">&copy; 2026 &middot; QA0067</span>
      <div class="clearfix"></div>
    </div>
  </div>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
