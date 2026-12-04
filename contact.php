<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Software Ordering System : Contact Us</title>
  <!-- Bootstrap -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css?family=Inter:400,600,700,800" rel="stylesheet">
  <style type="text/css">
    body {
      font-family: 'Inter', Arial, sans-serif;
      color: #0f172a;
      background: #f8fafc;
    }

    /* Navigation bar (same as the other pages) */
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

    /* Title */
    .contact-head {
      text-align: center;
      padding: 40px 0 32px;
    }
    .pill {
      display: inline-block;
      padding: 6px 18px;
      border-radius: 999px;
      background: #dbeafe;
      color: #1d4ed8;
      font-weight: 600;
      font-size: 14px;
    }
    .contact-head h1 {
      font-size: 56px;
      font-weight: 800;
      margin: 18px 0 14px;
      color: #0f2744;
    }
    .contact-head p {
      font-size: 18px;
      color: #475569;
      max-width: 620px;
      margin: 0 auto;
    }

    /* Left side: Get in touch */
    .get-in-touch h3 {
      font-weight: 700;
      margin-top: 10px;
    }
    .get-in-touch .intro {
      color: #475569;
      font-size: 16px;
      margin-bottom: 24px;
    }
    .contact-line {
      font-size: 16px;
      margin-bottom: 16px;
    }
    .contact-line .icon-box {
      display: inline-block;
      width: 40px;
      height: 40px;
      line-height: 40px;
      text-align: center;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      background: #ffffff;
      color: #475569;
      margin-right: 12px;
    }
    .qatar-map {
      text-align: center;
      margin: 20px 0 30px;
    }
    .qatar-map svg {
      width: 100%;
      max-width: 230px;
      height: auto;
    }

    /* Right side: the form card */
    .message-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 32px;
      margin-bottom: 40px;
    }
    .message-card h3 {
      font-weight: 700;
      margin-top: 0;
    }
    .message-card .intro {
      color: #475569;
      padding-bottom: 20px;
      margin-bottom: 24px;
      border-bottom: 2px dotted #cbd5e1;
    }
    .message-card label {
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #64748b;
    }
    .message-card .form-control {
      height: 48px;
      border-radius: 10px;
      border-color: #e2e8f0;
      box-shadow: none;
      font-size: 16px;
    }
    .message-card textarea.form-control {
      height: 130px;
    }
    .message-card .form-control:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .btn-send {
      background: #2563eb;
      color: #ffffff;
      font-weight: 600;
      border-radius: 10px;
      padding: 13px;
    }
    .btn-send:hover, .btn-send:focus {
      background: #1d4ed8;
      color: #ffffff;
    }
    #sentmsg {
      display: none;
    }
  </style>
</head>
<body>

  <?php include_once 'nav_bar.php'; ?>

  <div class="container">

    <!-- Title -->
    <div class="contact-head">
      <span class="pill">Contact</span>
      <h1>Contact us</h1>
      <p>We are always looking for ways to improve our products and services. Contact us and let us know how we can help you.</p>
    </div>

    <div class="row">

      <!-- Left: Get in touch + Qatar map -->
      <div class="col-xs-12 col-md-6 get-in-touch">
        <h3>Get in touch</h3>
        <p class="intro">Reach out via any channel below. We typically reply within one business day.</p>

        <div class="contact-line">
          <span class="icon-box"><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span></span>
          info@licencehub.qa
        </div>
        <div class="contact-line">
          <span class="icon-box"><span class="glyphicon glyphicon-earphone" aria-hidden="true"></span></span>
          +974 4000 0000
        </div>
        <div class="contact-line">
          <span class="icon-box"><span class="glyphicon glyphicon-headphones" aria-hidden="true"></span></span>
          support@licencehub.qa
        </div>

        <!-- Qatar map (line drawing) -->
        <div class="qatar-map">
          <svg viewBox="0 0 420 720" role="img" aria-label="Map of Qatar with Doha marked">
            <path d="M52 638 L68 550 L40 462 L32 343 L60 264 L100 176 L140 88 L208 22 L260 44 L312 110 L348 132 L360 220 L328 242 L340 299 L320 361 L332 396 L360 418 L364 462 L340 537 L300 638 L252 691 L204 695 L120 678 Z"
                  fill="#ffffff" stroke="#0f2744" stroke-width="4" stroke-linejoin="round"></path>
            <circle cx="332" cy="400" r="18" fill="#2563eb" opacity="0.2"></circle>
            <circle cx="332" cy="400" r="8" fill="#2563eb"></circle>
            <text x="300" y="380" text-anchor="end" font-size="30" font-weight="700" fill="#0f2744">Doha</text>
            <text x="190" y="560" text-anchor="middle" font-size="34" font-weight="700" fill="#94a3b8" letter-spacing="6">QATAR</text>
          </svg>
        </div>
      </div>

      <!-- Right: Send a message form -->
      <div class="col-xs-12 col-md-6">
        <div class="message-card">
          <h3>Send a message</h3>
          <p class="intro">Fill out the form and we'll get back to you promptly.</p>

          <div class="alert alert-success" id="sentmsg">Thank you! Your message has been sent.</div>

          <form name="frmcontact" id="fcontact" onsubmit="return sendMessage()">
            <div class="row">
              <div class="col-xs-12 col-sm-6 form-group">
                <label for="fullname">Full Name</label>
                <input name="fullname" type="text" class="form-control" id="fullname" placeholder="Your name" required>
              </div>
              <div class="col-xs-12 col-sm-6 form-group">
                <label for="company">Company</label>
                <input name="company" type="text" class="form-control" id="company" placeholder="Company name">
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email Address</label>
              <input name="email" type="email" class="form-control" id="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
              <label for="message">Message</label>
              <textarea name="message" class="form-control" id="message" placeholder="Type your message here" required></textarea>
            </div>
            <button type="submit" class="btn btn-send btn-block"><span class="glyphicon glyphicon-send" aria-hidden="true"></span> Send Message</button>
          </form>
        </div>
      </div>

    </div>
  </div>

  <script type="text/javascript">
    function sendMessage() {
      document.getElementById("sentmsg").style.display = "block";
      document.getElementById("fcontact").reset();
      return false;
    }
  </script>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
