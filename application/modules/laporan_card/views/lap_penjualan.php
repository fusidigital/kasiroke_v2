<style type="text/css">
  ul.nav.nav-tabs.lap {
    background: #99999a;
  }

  .skin-blue .wrapper,
  .skin-blue .main-sidebar,
  .skin-blue .left-side {
    background-color: #c1c1c1;
  }

  section.content-header {
    background: #99999a;
  }

  .box {
    width: 100%;
    padding-top: 10px;
    padding-bottom: 10px;
    padding-left: 50px;
    padding-right: 50px;
    margin-bottom: 40px;
    background-color: #fff;
    /* box-shadow: 0 0 12px -2px #000; */
    border-radius: 10px;
  }

  .card {
    /* box-shadow: 2px 3px 15px 0px rgba(0, 0, 0, 0.51);
    -webkit-box-shadow: 2px 3px 15px 0px rgba(0, 0, 0, 0.51);
    -moz-box-shadow: 2px 3px 15px 0px rgba(0, 0, 0, 0.51); */
    /* border-radius: 5px; */
    /* border: none; */
    padding-top: 8px;
    padding-bottom: 8px;
    padding-left: 10px;
    padding-right: 10px;
    /* margin: 8px; */
  }

  .sisi-kiri {
    position: fixed;
    background-color: #fff;
    border: 1px solid #99999a;
    width: 330px;
    min-height: 430px;
    float: left;
    z-index: 999;
    padding: 10px;
    margin: 10px;
    border-radius: 5px;
    box-shadow: 2px 3px 15px 0px rgba(0, 0, 0, 0.51);
  }

  .sisi-kanan {
    width: calc(100% - 336px);
    float: right;
    padding: 10px;

  }
</style>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      LAPORAN PENJUALAN
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a>Laporan Penjualan</a></li>
    </ol>
  </section>

  <section class="" style="margin-left: 10px; margin-right: 10px;">
    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" <?php if ($kat == 'pendapatan') echo 'class="active"'; ?>><a href="#pendapatan" aria-controls="pendapatan" role="tab" data-toggle="tab">Laporan Pendapatan</a></li>
        <li role="presentation" <?php if ($kat == 'merk') echo 'class="active"'; ?>><a href="#penj_merk" aria-controls="penj_merk" role="tab" data-toggle="tab">Laporan Penjualan by Merk</a></li>
        <li role="presentation" <?php if ($kat == 'sales') echo 'class="active"'; ?>><a href="#penj_sales" aria-controls="penj_sales" role="tab" data-toggle="tab">Laporan Penjualan by Sales</a></li>
        <li role="presentation" <?php if ($kat == 'customer') echo 'class="active"'; ?>><a href="#penj_customer" aria-controls="penj_customer" role="tab" data-toggle="tab">Laporan Penjualan by Customer</a></li>
      </ul>

      <div class="tab-content" style="padding: 0;">
        <div role="tabpanel" class="tab-pane <?php if ($kat == 'pendapatan') echo 'active'; ?> text-center" id="pendapatan" style="min-height: 450px;">
          <?php $this->load->view('laporan_card/lap_penjualan/pendapatan') ?>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'merk') echo 'active'; ?>" id="penj_merk" style="min-height: 450px;">

          <h1>Laporan Penjualan by Merk</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'sales') echo 'active'; ?>" id="penj_sales" style="min-height: 450px;">
          <h1>Laporan Penjualan by Sales</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'customer') echo 'active'; ?>" id="penj_customer" style="min-height: 450px;">
          <h1>Laporan Penjualan by Customer</h1>
        </div>

      </div>
    </div>
  </section>
</div>

<script type='text/javascript' src='<?php echo base_url(); ?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  var site = "<?php echo site_url(); ?>";
</script>

<script type='text/javascript'>
  $(document).ready(function() {
    // Memuat konten pertama kali saat halaman dimuat
    // var kat = 'pendapatan';
    penjualan();

    // Memuat konten ketika tab berubah
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
      var targetTab = $(e.target).attr("href"); // Mendapatkan id tab yang aktif
      // var kat = targetTab.substr(1); // Mengambil nama tab dari id

      if (targetTab === '#pendapatan') {
        // Memanggil fungsi penjualan dengan parameter 'pendapatan' untuk mengisi iframe
        penjualan();
      } else {
        // Mengosongkan iframe jika tab yang dipilih bukan 'Pendapatan'
        $('#ipage').attr('src', '');
      }
    });
  });

  function penjualan(start = 0) {
    perpage = $('#perpage').val();
    tgl = $('#pj_tgl').val();
    tgl_dari = $('#pj_tgl_dari').val();
    tgl_sampai = $('#pj_tgl_sampai').val();
    tgl1 = $('#pj_tgl1').val();
    tgl2 = $('#pj_tgl2').val();
    radio_user = $('input[name=user]:checked').val();
    cekuser = $('#pj_user_all').is(":checked") ? "true" : "false";
    ceksales = $('#pj_sales_all').is(":checked") ? "true" : "false";
    cekcust = $('#pj_customer_all').is(":checked") ? "true" : "false";
    cektb = $('#pj_tpbayar_all').is(":checked") ? "true" : "false";
    usrano = $('#pj_usrano').val();
    nmuser = $('#pj_usrnm').val();
    usrkd = $('#pj_usrid').val();
    saano = $('#pj_saano').val();
    sanm = $('#pj_sanm').val();
    csano = $('#pj_csano').val();
    csnm = $('#pj_csnm').val();
    tbano = $('#pj_tbano').val();
    tbnm = $('#pj_tbnm').val();
    jam1 = $('#pj_jam_start_1').val();
    jam2 = $('#pj_jam_start_2').val();
    tipe = $('input[name="pilih"]:checked').val();
    jenis = $('input[name="pj_jnstr"]:checked').val();
    jenis_so = $('input[name="pj_jnso"]:checked').val();
    st_kirim = $('#pj_st_kirim').val();
    cek_tglfnl = $('#pj_cek_tglfnl').is(":checked") ? "true" : "false";
    tgl_fnl1 = $('#pj_fnltgl1').val();
    tgl_fnl2 = $('#pj_fnltgl2').val();
    st_lns = $('#pj_st_lns').val();
    st_fnl = $('#pj_st_fln').val();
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

    if ($('#pendapatan').hasClass('active')) {
      // Mengatur URL iframe ke view yang sesuai dengan tab 'Pendapatan'
      // $('#ipage').attr('src', site + 'laporan_card/lap_jurnal_kk');

      var uri = site + "laporan_card/lap_jurnal_kk/";
      var dat = {
        'tgl1': tgl_dari,
        'tgl2': tgl_sampai,
        'cekuser': cekuser,
        'user': usrano,
        'namauser': nmuser,
        'perpage': perpage
      };

      // $("#loading").show();
      link = uri + "?" + jQuery.param(dat);
      $('#page').hide();
      $('#ipage').attr("src", link);
      console.log(link);
      $("#filter_pen").modal('hide');
    } else {
      // Jika tab yang aktif bukan 'Pendapatan', kosongkan iframe
      $('#ipage').attr('src', '');
    }

    // ...
  }
</script>