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
      LAPORAN
    </h1>

  </section>

  <section class="content" style="margin-top: 30px;">
    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs " role="tablist">
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Home</a></li>
        <li role="presentation"><a href="#penjualan" aria-controls="penjualan" role="tab" data-toggle="tab">Penjualan</a></li>
        <li role="presentation"><a href="#pembelian" aria-controls="pembelian" role="tab" data-toggle="tab">Pembelian</a></li>
        <li role="presentation"><a href="#inventory" aria-controls="inventory" role="tab" data-toggle="tab">Inventory</a></li>
        <li role="presentation"><a href="#pembukuan" aria-controls="pembukuan" role="tab" data-toggle="tab">Pembukuan</a></li>
        <li role="presentation"><a href="#labarugi" aria-controls="labarugi" role="tab" data-toggle="tab">Laba Rugi</a></li>
        <li role="presentation"><a href="#lainlain" aria-controls="lainlain" role="tab" data-toggle="tab">Lain-lain</a></li>
      </ul>

      <div class="tab-content" style="padding: 0;">
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Penjualan</h3>
                    <p>Menampilkan daftar laporan Penjualan</p>
                    <a href="#" onclick="ganti_tab('penjualan')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Pembelian</h3>
                    <p>Menampilkan daftar laporan Pembelian</p>
                    <a href="#" onclick="ganti_tab('pembelian')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Inventory</h3>
                    <p>Menampilkan daftar laporan Inventory</p>
                    <a href="#" onclick="ganti_tab('inventory')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Pembukuan</h3>
                    <p>Menampilkan daftar laporan Pembukuan</p>
                    <a href="#" onclick="ganti_tab('pembukuan')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laba Rugi</h3>
                    <p>Menampilkan daftar laporan Laba Rugi</p>
                    <a href="#" onclick="ganti_tab('labarugi')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Lain-lain</h3>
                    <p>Menampilkan daftar laporan lain-lain</p>
                    <a href="#" onclick="ganti_tab('lainlain')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan -->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="penjualan" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan penjualan -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Penjualan</h3>
                    <a href="#" onclick="loadContent('penjualan', 'penjualan')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Penjualan by Merk</h3>
                    <a href="#" onclick="loadContent('penjualan', 'merk')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Penjualan by Sales</h3>
                    <a href="#" onclick="loadContent('penjualan', 'sales')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Penjualan by Customer</h3>
                    <a href="#" onclick="loadContent('penjualan', 'customer')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan penjualan -->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="pembelian" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan pembelian -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Pembelian</h3>
                    <a href="#" onclick="loadContent('pembelian', 'pembelian')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Hutang</h3>
                    <a href="#" onclick="loadContent('pembelian', 'hutang')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Retur</h3>
                    <a href="#" onclick="loadContent('pembelian', 'retur')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan pembelian-->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="inventory" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan inventory -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Stok Produk</h3>
                    <a href="#" onclick="loadContent('inventory', 'stok')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Mutasi Produk</h3>
                    <a href="#" onclick="loadContent('inventory', 'mutasi')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan inventory-->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="pembukuan" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan neraca -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Buku Besar</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'bukubesar')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Buku Bantu Hutang</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'hutang')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Buku Bantu Piutang</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'piutang')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Jurnal</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'jurnal')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Jurnal Tidak Balance</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'tidakbalance')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Daftar Akun Perkiraan</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'akun')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Neraca</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'neraca')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Neraca Saldo</h3>
                    <a href="#" onclick="loadContent('pembukuan', 'saldo')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan neraca -->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="labarugi" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan laba rugi -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Laporan Laba Rugi</h3>
                    <a href="#" onclick="loadContent('labarugi', 'labarugi')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan laba rugi -->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>

        <div role="tabpanel" class="tab-pane" id="lainlain" style="min-height: 450px;">
          <!-- Box -->
          <div style="padding-left: 10px; padding-right: 10px;">
            <div class="box" style="border:none;">
              <!-- Card daftar laporan laba rugi -->
              <div class="row row-cols-1 row-cols-md-2 g-4">
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Data Customer</h3>
                    <a href="#" onclick="loadContent('lainlain', 'customer')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Setting Promo</h3>
                    <a href="#" onclick="loadContent('lainlain', 'promo')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Hitung Ulang Stok</h3>
                    <a href="#" onclick="loadContent('lainlain', 'stok')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
                <div class="card col-md-4">
                  <div class="caption">
                    <h3>Kinerja Gudang</h3>
                    <a href="#" onclick="loadContent('lainlain', 'gudang')" class="btn btn-primary">Lihat Laporan</a>
                  </div>
                </div>
              </div>
              <!-- Akhir card daftar laporan laba rugi -->
            </div>
          </div>
          <!-- Akhir Box -->
        </div>
      </div>
    </div>
  </section>
</div>

<script type='text/javascript' src='<?php echo base_url(); ?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  var site = "<?php echo site_url(); ?>";
</script>
<script>
  $(document).ready(function() {
    // Cek apakah ada hash dalam URL
    var hash = window.location.hash;
    if (hash) {
      // Aktifkan tab yang sesuai berdasarkan hash dalam URL
      $('a[href="' + hash + '"]').tab('show');
    }

    // Handle perubahan URL saat tab diganti
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
      // Dapatkan URL hash dari tab yang aktif
      var hash = $(e.target).attr('href');
      if (hash) {
        // Perbarui URL dengan hash tab yang aktif
        history.replaceState(null, null, hash);
      }
    });
  });
</script>

<script type='text/javascript'>
  function show_page(page = "", tab = true) {
    if (tab) {
      ganti_tab(page);
    }

    $.ajax({
        url: site + "laporan_card/" + page,
        type: "post",
        data: {
          'page': page
        }
      })

      .done(function(data) {
        $("#detail").html(data);
      })

      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }

  function ganti_tab(tab) {
    $('.nav-tabs-custom a[href="#' + tab + '"]').tab('show');
  }

  function loadContent(url, kat) {
    // Mengarahkan pengguna ke halaman berdasarkan kategori yang diklik
    window.location.href = site + "laporan_card/" + url + "?kat=" + kat;
  }
</script>