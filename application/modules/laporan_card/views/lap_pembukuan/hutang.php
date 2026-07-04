<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      BUKU BANTU HUTANG
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a href="<?php echo site_url("laporan_card#pembukuan") ?>">Laporan Pembukuan</a></li>
    </ol>
  </section>

  <section class="content" style="margin-top: 15px;">
    <div class="action-container">
      <a href="<?php echo site_url("laporan_card") ?>" class="btn btn-danger  btn-block" title="back" onclick=""><i class="fa fa-arrow-left "></i></a>

      <button type="button" id="btn_filter" onclick="show_filter()" class="btn btn-info btn-block" title="Filter" onclick=""><i class="fa fa-filter "></i></button>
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

<?php $this->load->view("laporan/filter_pembukuan2"); ?>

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

  function show_filter() {
    inpmb = "<?= $this->input->get('kat') ?>";
    $('.filter').hide();
    if (inpmb=='hutang') {
      $('.filter.filter_hutang').show();

    } else if (inpmb=='Neraca Saldo') {
      $('.filter.filter_neraca_saldo').show();
    } else if (inpmb=='Jurnal') {
      $('.filter.filter_jurnal').show();
    }
    $('#modal_filter_pmb2').modal('show');
  }


  function pembelian(start = 0) {
    perpage = $('#perpage').val();
    tgl_dari = $('#pb_tgl1').val();
    tgl_sampai = $('#pb_tgl2').val();
    cekuser = $('#user').val();
    usrano = $('#userano').val();
    nmuser = $('#namauser').val();
    // ... (kode pengaturan parameter yang lain)

    // Set nilai default untuk parameter jika tidak ada nilai yang dipilih
    if (!tgl_dari) {
      // Mengatur parameter default tgl_dari menjadi 30 hari sebelum tanggal saat ini
      var thirtyDaysBefore = new Date();
      thirtyDaysBefore.setDate(thirtyDaysBefore.getDate() - 30);
      dd = String(thirtyDaysBefore.getDate()).padStart(2, '0');
      mm = String(thirtyDaysBefore.getMonth() + 1).padStart(2, '0');
      yyyy = thirtyDaysBefore.getFullYear();
      var thirtyDaysFromToday = dd + '/' + mm + '/' + yyyy;
      tgl_dari = thirtyDaysFromToday;
    }
    if (!tgl_sampai) {
      // Mengatur parameter default tgl_sampai menjadi tanggal saat ini
      var currentDate = new Date();
      var dd = String(currentDate.getDate()).padStart(2, '0');
      var mm = String(currentDate.getMonth() + 1).padStart(2, '0'); // January is 0!
      var yyyy = currentDate.getFullYear();
      var today = dd + '/' + mm + '/' + yyyy;
      tgl_sampai = today;

    }
    if (cekuser == 'false') {
      cekuser = 'true'; // Gantilah dengan nilai default yang diinginkan
    }
    // if (!user) {
    //   user = ''; // Gantilah dengan nilai default yang diinginkan
    // }
    if (!perpage) {
      perpage = '100'; // Gantilah dengan nilai default yang diinginkan
    }
    // ... (pengaturan parameter yang lain)

    var uri = site + "laporan_card/bb_hutang/"
    var dat = {
      'tgl1': tgl_dari,
      'tgl2': tgl_sampai,
      'cekuser': cekuser,
      'user': usrano,
      'namauser': nmuser,
      'perpage': perpage
    }

    // $("#loading").show();
    link = uri + "?" + jQuery.param(dat);
    $('#page').hide();
    $('#ipage').attr("src", link);
    console.log(link);
    $("#filter_pen").modal('hide');
  }
  function lap_pembukuan2() {
    inpmb = "<?= $this->input->get('kat') ?>"
    if (inpmb=="hutang") {
      pembelian();
    }else{

    }
  }
</script>