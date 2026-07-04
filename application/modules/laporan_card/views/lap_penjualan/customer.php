<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      LAPORAN PENJUALAN By CUSTOMER
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a href="<?php echo site_url("laporan_card#penjualan") ?>">Laporan Penjualan</a></li>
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

    var uri = site + "laporan_card/lap_penj_bycust/";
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
  }
</script>