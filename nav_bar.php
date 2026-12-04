<style type="text/css">
  /* Licence Hub navigation bar (applies to every page that includes nav_bar.php) */
  .navbar-default {
    background: #ffffff;
    border: 0;
    border-radius: 0;
    margin-bottom: 0;
    min-height: 64px;
    box-shadow: 0 2px 10px rgba(15, 39, 68, 0.08);
  }

  /* Brand */
  .navbar-default .navbar-brand {
    height: 64px;
    line-height: 32px;
    font-weight: 700;
    font-size: 20px;
    color: #0f2744;
    transition: color 0.2s;
  }
  .navbar-default .navbar-brand .glyphicon {
    color: #2563eb;
    margin-right: 6px;
    font-size: 17px;
  }
  .navbar-default .navbar-brand:hover,
  .navbar-default .navbar-brand:focus {
    color: #2563eb;
    outline: none;
  }

  /* Links: blue line slides in on hover */
  .navbar-default .navbar-nav > li > a {
    position: relative;
    line-height: 34px;
    color: #475569;
    font-weight: 600;
    transition: color 0.2s;
  }
  .navbar-default .navbar-nav > li > a:after {
    content: "";
    position: absolute;
    left: 15px;
    right: 15px;
    bottom: 10px;
    height: 2px;
    background: #2563eb;
    transform: scaleX(0);
    transition: transform 0.25s;
  }
  .navbar-default .navbar-nav > li > a:hover,
  .navbar-default .navbar-nav > li > a:focus,
  .navbar-default .navbar-nav > .open > a,
  .navbar-default .navbar-nav > .open > a:hover,
  .navbar-default .navbar-nav > .open > a:focus {
    color: #2563eb;
    background: transparent;
    outline: none;
  }
  .navbar-default .navbar-nav > li > a:hover:after,
  .navbar-default .navbar-nav > .open > a:after {
    transform: scaleX(1);
  }

  /* Dropdown menu */
  .navbar-default .dropdown-menu {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(15, 39, 68, 0.12);
    padding: 8px;
    min-width: 190px;
  }
  .navbar-default .dropdown-menu > li > a {
    padding: 9px 14px;
    border-radius: 6px;
    color: #334155;
    transition: background 0.2s, color 0.2s, padding-left 0.2s;
  }
  .navbar-default .dropdown-menu > li > a:hover,
  .navbar-default .dropdown-menu > li > a:focus {
    background: #eff6ff;
    color: #2563eb;
    padding-left: 20px;
  }
  .navbar-default .dropdown-menu > li > a .glyphicon {
    margin-right: 8px;
    color: #94a3b8;
  }
  .navbar-default .dropdown-menu > li > a:hover .glyphicon {
    color: #2563eb;
  }

  /* Phone: toggle button */
  .navbar-default .navbar-toggle {
    margin-top: 15px;
    border-color: #e2e8f0;
  }
  .navbar-default .navbar-toggle .icon-bar {
    background: #0f2744;
  }
  .navbar-default .navbar-toggle:hover,
  .navbar-default .navbar-toggle:focus {
    background: #eff6ff;
  }
</style>

<nav class="navbar navbar-default">
  <div class="container-fluid">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-navbar-collapse" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php"><span class="glyphicon glyphicon-lock" aria-hidden="true"></span>Licence Hub</a>
    </div>

    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-navbar-collapse">
      <ul class="nav navbar-nav">
        <li><a href="index.php">Home</a></li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Menu <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="products.php"><span class="glyphicon glyphicon-th-large" aria-hidden="true"></span>Products</a></li>
            <li><a href="customers.php"><span class="glyphicon glyphicon-user" aria-hidden="true"></span>Customers</a></li>
            <li><a href="staffs.php"><span class="glyphicon glyphicon-briefcase" aria-hidden="true"></span>Staffs</a></li>
            <li><a href="orders.php"><span class="glyphicon glyphicon-list-alt" aria-hidden="true"></span>Orders</a></li>
            <li role="separator" class="divider"></li>
            <li><a href="contact.php"><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span>Contact Us</a></li>
          </ul>
        </li>
      </ul>
    </div><!-- /.navbar-collapse -->
  </div><!-- /.container-fluid -->
</nav>
