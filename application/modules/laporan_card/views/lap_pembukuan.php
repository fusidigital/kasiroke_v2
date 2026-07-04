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
      LAPORAN PEMBUKUAN
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a>Laporan Pembukuan</a></li>
    </ol>
  </section>

  <section class="" style="margin-left: 10px; margin-right: 10px;">
    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" <?php if ($kat == 'neraca') echo 'class="active"'; ?>><a href="#neraca" aria-controls="neraca" role="tab" data-toggle="tab">Laporan Neraca</a></li>
        <li role="presentation" <?php if ($kat == 'saldo') echo 'class="active"'; ?>><a href="#saldo" aria-controls="saldo" role="tab" data-toggle="tab">Laporan Neraca Saldo</a></li>
        <li role="presentation" <?php if ($kat == 'bukubesar') echo 'class="active"'; ?>><a href="#bukubesar" aria-controls="bukubesar" role="tab" data-toggle="tab">Buku Besar</a></li>
        <li role="presentation" <?php if ($kat == 'jurnal') echo 'class="active"'; ?>><a href="#jurnal" aria-controls="jurnal" role="tab" data-toggle="tab">Jurnal</a></li>
        <li role="presentation" <?php if ($kat == 'tidakbalance') echo 'class="active"'; ?>><a href="#tidakbalance" aria-controls="tidakbalance" role="tab" data-toggle="tab">Jurnal Tidak Balance</a></li>
        <li role="presentation" <?php if ($kat == 'akun') echo 'class="active"'; ?>><a href="#akun" aria-controls="akun" role="tab" data-toggle="tab">Daftar Akun Perkiraan</a></li>
      </ul>

      <div class="tab-content" style="padding: 0;">
        <div role="tabpanel" class="tab-pane <?php if ($kat == 'neraca') echo 'active'; ?> text-center" id="neraca" style="min-height: 450px;">
          <?php $this->load->view('laporan_card/lap_pembukuan/neraca') ?>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'saldo') echo 'active'; ?>" id="saldo" style="min-height: 450px;">
          <h1>Laporan Neraca Saldo</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'bukubesar') echo 'active'; ?>" id="bukubesar" style="min-height: 450px;">
          <h1>Buku Besar</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'jurnal') echo 'active'; ?>" id="jurnal" style="min-height: 450px;">
          <h1>Jurnal</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'tidakbalance') echo 'active'; ?>" id="tidakbalance" style="min-height: 450px;">
          <h1>Jurnal Tidak Balance</h1>
        </div>

        <div role="tabpanel" class="tab-pane <?php if ($kat == 'akun') echo 'active'; ?>" id="akun" style="min-height: 450px;">
          <h1>Daftar Akun Perkiraan</h1>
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

  function pembelian(start = 0) {
    tgl1 = $('#bm_tgl1').val();
    tgl2 = $('#bm_tgl2').val();
    user = $('#user').val();
    namauser = $('#namauser').val();
    tipe = $('input[name="menu_pem"]:checked').val();
    stts_bl = $('input[name="pm_bl"]:checked').val();
    stts_ktg = $('input[name="pm_kategori"]:checked').val();
    ktg = $('#pm_ktgano').val();
    ktg_nm = $('#pm_ktgnm').val();
    stts_jns = $('input[name="pm_jenis"]:checked').val();
    jns = $('#pm_JnsANo').val();
    stts_mrk = $('input[name="pm_merk"]:checked').val();
    mrk = $('#pm_merkid').val();
    stts_gudang = $('input[name="pm_gudang"]:checked').val();
    gudang = $('#pm_gdid').val();
    stts_produk = $('input[name="pm_produk"]:checked').val();
    produk = $('#pm_produkid').val();
    stts_suplier = $('input[name="pm_supplier"]:checked').val();
    suplier = $('#pm_supplierid').val();
    spnm = $('#pm_spnm').val();
    cek_tipe = $('input[name="pm_tbyr"]:checked').val();
    tipeb = $('#pm_tipe').val();
    tipenm = $('#pm_tipenm').val();
    refbm = $('#pm_refbm').is(":checked") ? "YA" : "TIDAK";
    refso = $('#pm_refso').is(":checked") ? "YA" : "TIDAK";
    blkonsi = $('#pm_blkon').is(":checked") ? "YA" : "TIDAK";
    retb = $('#pm_retb').is(":checked") ? "YA" : "TIDAK";
    tglblbm1 = $('#pm_tglblbm1').val();
    tglblbm2 = $('#pm_tglblbm2').val();
    tgl_refso1 = $('#pm_tgl_refso1').val();
    tgl_refso2 = $('#pm_tgl_refso2').val();
    tgl_blkon1 = $('#pm_tgl_blkon1').val();
    tgl_blkon2 = $('#pm_tgl_blkon2').val();
    tgl_retb1 = $('#pm_tgl_retb1').val();
    tgl_retb2 = $('#pm_tgl_retb2').val();
    bm = $('input[name="pm_bm"]:checked').val();
    so = $('input[name="pm_so"]:checked').val();
    stts_kb = $('input[name="pm_kb"]:checked').val();
    stts_bk = $('input[name="pm_bk"]:checked').val();
    stts_byrkb = $('input[name="pm_byr_kb"]:checked').val();
    stbl = $('input[name="pm_stbl"]:checked').val();
    stbm = $('input[name="pm_stbm"]:checked').val();
    stapp = $('input[name="pm_stapp"]:checked').val();
    stts_bk_retur = $('input[name="pm_bk_retur"]:checked').val();
    konsi = $('#pm_stkonsi').val();
    tglkb1 = $('#pm_tglkb1').val();
    tglkb2 = $('#pm_tglkb2').val();
    cektglkb = $('input[name="cek_tglkb"]:checked').val();
    tipe_supplier = $('[name="tipe_supplier"]:checked').val();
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

    if ($('#pembelian').hasClass('active')) {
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