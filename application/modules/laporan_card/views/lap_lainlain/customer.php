<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      DATA CUSTOMER
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a href="<?php echo site_url("laporan_card#lainlain") ?>">Lain-lain</a></li>
    </ol>
  </section>

  <section class="content" style="margin-top: 15px;">
    <div class="action-container">
      <button type="button" id="btn_filter" class="btn btn-info btn-block" title="Filter" onclick=""><i class="fa fa-filter "></i></button>
      <button type="button" id="btn_print" class="btn btn-primary btn-block" title="Print" onclick=""><i class="fa fa-print "></i></button>
      <button type="button" id="btn_excel" class="btn btn-danger btn-block" title="Excel" onclick=""><i class="fa fa-file-excel-o "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
          </div>
          <div class="box-header form-horizontal text-center" style="">

            <div class="box" style="border:none;">
              <iframe id="ipage" src="" style="width: 100%; height: calc(100vh - 54px);"></iframe>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script type='text/javascript'>
  $(document).ready(function() {
    // Memuat konten pertama kali saat halaman dimuat
    // var kat = 'pendapatan';
    pembelian();

    // Memuat konten ketika tab berubah
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
      var targetTab = $(e.target).attr("href"); // Mendapatkan id tab yang aktif
      // var kat = targetTab.substr(1); // Mengambil nama tab dari id

      if (targetTab === '#pembelian') {
        // Memanggil fungsi penjualan dengan parameter 'pendapatan' untuk mengisi iframe
        pembelian();
      } else {
        // Mengosongkan iframe jika tab yang dipilih bukan 'Pendapatan'
        $('#ipage').attr('src', '');
      }
    });
  });

  function pembelian(start = 0) {
    stts_cus = $('#stts_cus').val();
    tgl1 = $('#tgl1').val();
    tgl2 = $('#tgl2').val();
    ckproduk = $('#ckproduk').val();
    ckmerk = $('#ckmerk').val();
    // ... (kode pengaturan parameter yang lain)

    if (!stts_cus) {
      stts_cus = 'ALL'
    }
    // Set nilai default untuk parameter jika tidak ada nilai yang dipilih
    if (!tgl1) {
      // Mengatur parameter default tgl_dari menjadi 30 hari sebelum tanggal saat ini
      var thirtyDaysBefore = new Date();
      thirtyDaysBefore.setDate(thirtyDaysBefore.getDate() - 30);
      dd = String(thirtyDaysBefore.getDate()).padStart(2, '0');
      mm = String(thirtyDaysBefore.getMonth() + 1).padStart(2, '0');
      yyyy = thirtyDaysBefore.getFullYear();
      var thirtyDaysFromToday = dd + '/' + mm + '/' + yyyy;
      tgl1 = thirtyDaysFromToday;
    }
    if (!tgl2) {
      // Mengatur parameter default tgl_sampai menjadi tanggal saat ini
      var currentDate = new Date();
      var dd = String(currentDate.getDate()).padStart(2, '0');
      var mm = String(currentDate.getMonth() + 1).padStart(2, '0'); // January is 0!
      var yyyy = currentDate.getFullYear();
      var today = dd + '/' + mm + '/' + yyyy;
      tgl2 = today;
    }
    if (!ckproduk) {
      ckproduk = 'ALL'
    }
    if (!ckmerk) {
      ckmerk = 'ALL'
    }

    var uri = site + "laporan_card/data_customer2/"
    var dat = {
      'tgl1': tgl1,
      'tgl2': tgl2,
      'ckproduk': ckproduk,
      'ckmerk': ckmerk,
      'stts_cus': stts_cus,
    }

    // $("#loading").show();
    link = uri + "?" + jQuery.param(dat);
    $('#page').hide();
    $('#ipage').attr("src", link);
    console.log(link);
    $("#filter_pen").modal('hide');
  }
</script>