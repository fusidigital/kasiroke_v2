<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/iCheck/square/blue.css">

  <title>TB PUTRA JAYA</title>

  <style>
    :root {
      --brand: #0b8fd6;
      --brand-dark: #075b96;
      --accent: #f4b41a;
      --ink: #14213d;
      --muted: #6b778c;
      --line: #dfe7f1;
      --soft: #f5f8fc;
      --white: #ffffff;
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      min-height: 100%;
    }

    body.login-page {
      min-height: 100vh;
      margin: 0;
      display: flex;
      align-items: stretch;
      justify-content: center;
      overflow-x: hidden;
      color: var(--ink);
      background:
        linear-gradient(115deg, rgba(11, 143, 214, .14), rgba(244, 180, 26, .10)),
        linear-gradient(180deg, #f7fbff 0%, #edf4fb 100%);
      font-family: Verdana, Arial, sans-serif;
    }

    .erp-login-shell {
      width: 100%;
      min-height: 100vh;
      display: flex;
      align-items: stretch;
    }

    .erp-brand-side {
      position: relative;
      width: 56%;
      min-height: 100vh;
      padding: 46px 56px;
      color: var(--white);
      overflow: hidden;
      background:
        linear-gradient(135deg, rgba(5, 91, 150, .96) 0%, rgba(10, 129, 192, .94) 52%, rgba(16, 151, 198, .9) 100%),
        url("<?php echo base_url(); ?>assets/images/logo.png") center 60% / 420px auto no-repeat;
    }

    .erp-brand-side:before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(90deg, rgba(255, 255, 255, .11) 1px, transparent 1px),
        linear-gradient(180deg, rgba(255, 255, 255, .08) 1px, transparent 1px);
      background-size: 72px 72px;
      opacity: .45;
    }

    .erp-brand-side:after {
      content: "";
      position: absolute;
      right: -120px;
      bottom: -130px;
      width: 430px;
      height: 430px;
      border-radius: 50%;
      border: 48px solid rgba(244, 180, 26, .34);
    }

    .brand-content {
      position: relative;
      z-index: 1;
      max-width: 660px;
      height: 100%;
      min-height: calc(100vh - 92px);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .brand-kicker {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      width: fit-content;
      padding: 9px 14px;
      border: 1px solid rgba(255, 255, 255, .26);
      border-radius: 999px;
      background: rgba(255, 255, 255, .12);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .3px;
      text-transform: uppercase;
    }

    .brand-kicker .fa {
      color: var(--accent);
    }

    .brand-headline {
      margin-top: 64px;
    }

    .brand-headline h1 {
      margin: 0 0 18px;
      max-width: 620px;
      color: var(--white);
      font-size: 42px;
      line-height: 1.18;
      font-weight: 800;
      letter-spacing: 0;
    }

    .brand-headline p {
      max-width: 540px;
      margin: 0;
      color: rgba(255, 255, 255, .82);
      font-size: 15px;
      line-height: 1.8;
    }

    .erp-metrics {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 14px;
      margin-top: 46px;
    }

    .metric-item {
      min-height: 118px;
      padding: 18px;
      border: 1px solid rgba(255, 255, 255, .22);
      border-radius: 8px;
      background: rgba(255, 255, 255, .13);
      backdrop-filter: blur(10px);
    }

    .metric-item .fa {
      display: block;
      margin-bottom: 16px;
      color: var(--accent);
      font-size: 20px;
    }

    .metric-item strong {
      display: block;
      margin-bottom: 5px;
      color: var(--white);
      font-size: 15px;
      line-height: 1.35;
    }

    .metric-item span {
      color: rgba(255, 255, 255, .76);
      font-size: 12px;
      line-height: 1.5;
    }

    .brand-footer {
      display: flex;
      align-items: center;
      gap: 13px;
      margin-top: 48px;
      color: rgba(255, 255, 255, .78);
      font-size: 12px;
    }

    .brand-footer-line {
      width: 54px;
      height: 3px;
      border-radius: 3px;
      background: var(--accent);
    }

    .erp-form-side {
      width: 44%;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 38px;
      background: rgba(255, 255, 255, .74);
    }

    .login-panel {
      width: 100%;
      max-width: 430px;
      padding: 36px;
      border: 1px solid rgba(13, 72, 115, .12);
      border-radius: 8px;
      background: var(--white);
      box-shadow: 0 24px 70px rgba(20, 33, 61, .14);
    }

    .login-logo {
      margin: 0 0 26px;
      text-align: left;
    }

    .login-logo img {
      height: 72px;
      width: auto;
      display: block;
    }

    .login-title {
      margin-bottom: 26px;
    }

    .login-title small {
      display: block;
      margin-bottom: 8px;
      color: var(--brand);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .4px;
      text-transform: uppercase;
    }

    .login-title h2 {
      margin: 0 0 9px;
      color: var(--ink);
      font-size: 26px;
      line-height: 1.25;
      font-weight: 800;
    }

    .login-title p {
      margin: 0;
      color: var(--muted);
      font-size: 13px;
      line-height: 1.7;
    }

    .login-alert {
      margin: 0 0 18px;
      padding: 12px 14px;
      border: 1px solid #ffd5d5;
      border-radius: 6px;
      color: #9f2f2f;
      background: #fff5f5;
      font-size: 12px;
      line-height: 1.5;
    }

    .login-field {
      position: relative;
      margin-bottom: 18px;
    }

    .login-field label {
      display: block;
      margin-bottom: 8px;
      color: #2f3f56;
      font-size: 12px;
      font-weight: 700;
    }

    .login-field .fa {
      position: absolute;
      left: 16px;
      bottom: 16px;
      color: #93a4b8;
      font-size: 15px;
      pointer-events: none;
    }

    .login-field .form-control {
      height: 50px;
      padding: 12px 16px 12px 44px;
      border: 1px solid var(--line);
      border-radius: 7px;
      color: var(--ink);
      background: var(--soft);
      box-shadow: none;
      font-size: 14px;
      transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
    }

    .login-field .form-control:focus {
      border-color: rgba(11, 143, 214, .75);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(11, 143, 214, .13);
    }

    .login-actions {
      margin-top: 26px;
    }

    .btn-login {
      height: 50px;
      border: 0;
      border-radius: 7px;
      color: var(--white);
      background: linear-gradient(135deg, var(--brand), var(--brand-dark));
      box-shadow: 0 14px 26px rgba(11, 143, 214, .28);
      font-size: 14px;
      font-weight: 800;
      transition: transform .18s ease, box-shadow .18s ease;
    }

    .btn-login:hover,
    .btn-login:focus {
      color: var(--white);
      transform: translateY(-1px);
      box-shadow: 0 18px 32px rgba(11, 143, 214, .34);
    }

    .btn-login .fa {
      margin-right: 9px;
    }

    .login-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-top: 24px;
      padding-top: 18px;
      border-top: 1px solid var(--line);
      color: #8a97a8;
      font-size: 11px;
      line-height: 1.5;
    }

    .login-meta strong {
      color: #536277;
    }

    @media (max-width: 991px) {
      body.login-page {
        display: block;
      }

      .erp-login-shell {
        display: block;
        min-height: 100vh;
      }

      .erp-brand-side,
      .erp-form-side {
        width: 100%;
        min-height: auto;
      }

      .erp-brand-side {
        padding: 34px 24px 82px;
      }

      .brand-content {
        min-height: auto;
      }

      .brand-headline {
        margin-top: 42px;
      }

      .brand-headline h1 {
        font-size: 32px;
      }

      .erp-form-side {
        margin-top: -48px;
        padding: 0 20px 32px;
        background: transparent;
      }

      .login-panel {
        max-width: 520px;
      }
    }

    @media (max-width: 640px) {
      .erp-brand-side {
        padding: 26px 18px 74px;
      }

      .brand-kicker {
        font-size: 11px;
      }

      .brand-headline {
        margin-top: 34px;
      }

      .brand-headline h1 {
        font-size: 27px;
      }

      .brand-headline p {
        font-size: 13px;
      }

      .erp-metrics {
        grid-template-columns: 1fr;
        gap: 10px;
        margin-top: 28px;
      }

      .metric-item {
        min-height: auto;
        padding: 14px;
      }

      .metric-item .fa {
        display: inline-block;
        width: 26px;
        margin: 0 8px 0 0;
        vertical-align: top;
      }

      .metric-item strong,
      .metric-item span {
        display: inline;
      }

      .brand-footer {
        margin-top: 30px;
      }

      .login-panel {
        padding: 28px 22px;
      }

      .login-logo img {
        height: 62px;
      }

      .login-title h2 {
        font-size: 23px;
      }

      .login-meta {
        display: block;
      }

      .login-meta span {
        display: block;
        margin-top: 6px;
      }
    }
  </style>
</head>

<body class="hold-transition login-page">
  <main class="erp-login-shell">
    <section class="erp-brand-side">
      <div class="brand-content">
        <div>
          <div class="brand-kicker"><i class="fa fa-cubes"></i> ERP Supermarket Bahan Bangunan</div>
          <div class="brand-headline">
            <h1>Kelola penjualan, stok, dan operasional toko dalam satu sistem.</h1>
            <p>TB PUTRA JAYA ERP membantu kasir, gudang, pembelian, dan finance bekerja lebih cepat dengan data yang rapi dan siap dipakai setiap hari.</p>
          </div>
          <div class="erp-metrics">
            <div class="metric-item">
              <i class="fa fa-shopping-cart"></i>
              <strong>Penjualan</strong>
              <span>Kasir, order, retur, dan promo.</span>
            </div>
            <div class="metric-item">
              <i class="fa fa-archive"></i>
              <strong>Inventory</strong>
              <span>Stok cabang, gudang, dan mutasi.</span>
            </div>
            <div class="metric-item">
              <i class="fa fa-line-chart"></i>
              <strong>Laporan</strong>
              <span>Keuangan, piutang, dan pembelian.</span>
            </div>
          </div>
        </div>
        <div class="brand-footer">
          <span class="brand-footer-line"></span>
          <span>Platform operasional untuk toko modern yang bergerak cepat.</span>
        </div>
      </div>
    </section>

    <section class="erp-form-side">
      <div class="login-panel">
        <div class="login-logo">
          <img src="<?= base_url() ?>assets/images/logo.png" alt="JAGO BAGUNAN ERP">
        </div>
        <div class="login-title">
          <small>Selamat datang</small>
          <h2>Masuk ke dashboard</h2>
          <p>Gunakan akun ERP untuk melanjutkan pekerjaan toko hari ini.</p>
        </div>

        <?php if ($this->session->userdata("report")) { ?>
          <div class="login-alert">
            <i class="fa fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($this->session->userdata("report"), ENT_QUOTES, "UTF-8"); ?>
          </div>
          <?php $this->session->unset_userdata("report"); ?>
        <?php } ?>

        <?php echo form_open("login/login_aksi"); ?>
        <div class="login-field">
          <label for="username">Username</label>
          <i class="fa fa-user"></i>
          <input id="username" name="username" type="text" class="form-control" placeholder="Masukkan username" required autocomplete="off" autofocus>
        </div>
        <div class="login-field">
          <label for="password">Password</label>
          <i class="fa fa-lock"></i>
          <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password" required autocomplete="off">
          <input type="hidden" name="deviceid" id="deviceid" value="">
        </div>
        <div class="login-actions">
          <button type="submit" class="btn btn-login btn-block"><i class="fa fa-sign-in"></i>Masuk</button>
        </div>
        <?php echo form_close(); ?>

        <div class="login-meta">
          <strong>TB PUTRA JAYA ERP</strong>
          <span>Version 1.0</span>
        </div>
      </div>
    </section>
  </main>

  <script type="text/javascript">
    uuid = function() {
      var u = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g,
        function(c) {
          var r = Math.random() * 16 | 0,
            v = c == 'x' ? r : (r & 0x3 | 0x8);
          return v.toString(16);
        });
      return u;
    }

    getDeviceId = function() {
      var current = window.localStorage.getItem("_DEVICEID_")
      if (current) return current;
      var id = uuid();
      window.localStorage.setItem("_DEVICEID_", id);
      return id;
    }

    document.getElementById("deviceid").value = getDeviceId();
  </script>
</body>

</html>