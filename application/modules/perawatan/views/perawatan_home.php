<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Perawatan Sistem
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Perawatan">Data Perawatan</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs active" role="tablist">
        <li><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab"> Perawatan Sistem</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane active" id="detail" style="min-height: 450px;">
          <form method="POST" action="#">
            <div class="box box-primary">
              <div class="box-header with-border">

              </div>
              <div class="box-body form-horizontal">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="RB"/> <b>Hitung Ulang QTY Retur Terhadap BK</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="SO"/> <b>Hitung Ulang QTY SO Terhadap DO</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="BYRSO"/> <b>Hitung Ulang Nominal Pembayaran SO</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="PO"/> <b>Hitung Ulang QTY PO Terhadap BM</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="SEQ"/> <b>Perawatan SO DO Surat Jalan Eror</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="STOK"/> <b>Hitung Ulang Stok</b></label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="TM"/> <b>Hitung Ulang Transfer Masuk</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="TK"/> <b>Hitung Ulang Transfer Keluar</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="GM"/> <b>Hitung Ulang Giro Masuk</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="GK"/> <b>Hitung Ulang Giro Keluar</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="BO"/> <b>Hitung Ulang Booking</b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label checkbox-inline"><input type="radio" name="setano" id="setano" value="SERI"/> <b>Trim Seri & Update Seri NULL</b></label>
                  </div>
                </div>

              </div>
              <div class="box-footer">
                <a onclick="hitung_tfmasuk()" class="btn btn-success"><i class="fa fa-refresh "></i> Hitung</a>
              </div>
            </div>
          </form>
        </section>
      </div>

      <script type="text/javascript">
        var site = "<?php echo site_url();?>";

        function hitung_tfmasuk() {
          tipe = $('input[name="setano"]:checked').val();
          if ($("input").is(':checked')) {
            $.ajax({
              url: site+"perawatan/hitung_ulang",
              type: "post",
              data: { 'tipe':tipe},
              beforeSend: function(){
                $("#loading").show();
              },
              success: function(data) {
                showMsg('Informasi','Data Perawatan Sistem <strong>'+tipe+'</strong> berhasil disimpan');
                $("#loading").hide();
              },
              error: function(jqXHR, exception)
              {
                $("#loading").hide();
                alert("ERROR");
              }
            });
          }else{
            showMsg('Peringatan','Belum Dipilih');
          }
        }
      </script>