<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menu Utama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.css' rel='stylesheet' />

  <script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>

  <style type="text/css">
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .btn-ios-back {
      background: none;
      border: none;
      color: #ff3b30; /* iOS red */
      font-size: 1rem;
      font-weight: 500;
      padding: 0;
      margin: 0;
      display: inline-flex;
      align-items: center;
      transition: color 0.2s;
    }

    .btn-ios-back:hover {
      color: #cc2e25;
      text-decoration: underline;
    }

    .btn-ios-back:focus {
      outline: none;
      box-shadow: none;
    }

    .menu-box {
      background: linear-gradient(135deg, #ff512f, #dd2476); /* merah gradasi oranye */
      border-radius: 12px;
      padding: 30px 10px;
      color: white;
      text-align: center;
      font-weight: 600;
      font-size: 1rem;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      transition: transform 0.2s;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .menu-box:hover {
      transform: scale(1.05);
      cursor: pointer;
    }
    .produk-card {
      border: 1px solid #ddd;
      border-radius: 12px;
      transition: transform 0.2s ease-in-out;
      cursor: pointer;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .produk-card:hover {
      transform: scale(1.03);
    }

    .card-img-top {
      height: 150px;
      object-fit: cover;
      border-bottom: 1px solid #eee;
    }

    @media (min-width: 576px) {
      .card-img-top {
        height: 180px;
      }
    }

  </style>
</head>
<body>
  <?= $this->load->view($content); ?>
  
  
</body>
</html>