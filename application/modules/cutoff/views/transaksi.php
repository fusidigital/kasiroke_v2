<div class="content-wrapper">
  <div class="content-header">
  </div>
  <div class="content">
    <div class="container">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">Sinkron Stok</h3>
          Cut off : 31 Maret 2024
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">

             <div class="form-group">
              <label>Sync Barang Masuk</label>
              <label><?= $total ?></label> data
              <label class="masuk"></label>
            </div>
            <div class="form-group">
              <label>Sync Barang Masuk ref Retur Jual</label>
              <label><?= $keluar_rj ?></label> data
              <label class="keluar"></label>
            </div>
            <div class="form-group">
              <label>Sync Barang Keluar</label>
              <label><?= $keluar ?></label> data
              <label class="keluar"></label>
            </div>
            <div class="form-group">
              <label>Sync Barang Keluar ref Retur Beli</label>
              <label><?= $keluar_retur ?></label> data
              <label class="keluar"></label>
            </div>

          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="button" onclick="load_bm()"class="btn btn-md btn-primary font-weight-bold"><i class="fa fa-refresh"></i> Proses BM</button>
        <button type="button" onclick="load_bk()"class="btn btn-md btn-danger font-weight-bold"><i class="fa fa-refresh"></i> Proses BK</button>
        <button type="button" onclick="load_bk_retur()"class="btn btn-md btn-warning font-weight-bold"><i class="fa fa-refresh"></i> Proses BK Retur Beli</button>
        <button type="button" onclick="load_bm_retur()"class="btn btn-md btn-info font-weight-bold"><i class="fa fa-refresh"></i> Proses BM Retur Jual</button>
      </div>
    </div>
<!--     <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title">Sinkron AKunting</h3>
        Cut off : 31 Maret 2024
      </div>
      <div class="card-body">
        <div class="form-group">
          <label>1. Sync Saldo Awal Akun Perkiraan</label>
          <textarea class="form-control" rows="5"  id="hasil_akun"></textarea>
        </div>
      </div>
      <div class="card-footer">
        <button type="button" onclick="load_akun()"class="btn btn-md btn-primary font-weight-bold"><i class="fa fa-refresh"></i> Proses Sinkron Akunting</button>
      </div>
    </div> -->

  </div>
</div>
</div>

<script type="text/javascript">

  function load_bm_retur() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/load_bm_retur",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil_prod").html("Loading");
      }
    })
    .done(function (data){
      console.log(data);
      $("#loading").hide();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $("#loading").hide();
    });
  }

  function load_bk_retur() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/load_bk_retur",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil_prod").html("Loading");
      }
    })
    .done(function (data){
      console.log(data);
      $("#loading").hide();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $("#loading").hide();
    });
  }
  
  function load_bk() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/load_bk",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil_prod").html("Loading");
      }
    })
    .done(function (data){
      console.log(data);
      $("#loading").hide();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $("#loading").hide();
    });
  }

  function load_bm() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/load_bm",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil_prod").html("Loading");
      }
    })
    .done(function (data){
      $("#loading").hide();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $("#loading").hide();
    });
  }
  function load_akun() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/load_akun",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $('#hasil_akun').text("");
        $('#hasil_akun').append('Persiapan data -> Mulai\n');
      }
    })
    .done(function (data){
      $("#loading").hide();
      $("#hasil_akun").append("Selesai Proses Sync Laba Rugi Berjalan\n");
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $("#loading").hide();
    });
  }
</script>