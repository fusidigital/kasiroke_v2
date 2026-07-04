<div class="content-wrapper">
  <div class="content-header">
  </div>
  <div class="content">
    <div class="container">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">cutoff</h3>
          Limit proses : <input type="number" id="limit" value="25000">
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-12">

             <div class="form-group">
              <label>Sync Produk</label>
              
              <label class="tot_produk"><?= $total ?></label> data
              <input readonly type="number" id="offset" value="<?= $offset ?>" class="form-control">
              <input type="hidden" id="offset_old" value="<?= $offset ?>">
              <label class="hasil_prod"></label>
            </div>
            <!--  harga 2-->
            <div class="form-group">
              <label>Sync Harga Produk</label>
              <label class="tot2"><?= $total2 ?></label> data
              <input readonly type="number" id="offset2" value="<?= $offset2 ?>" class="form-control">
              <input type="hidden" id="offset_old2" value="<?= $offset2 ?>">
              <label class="hasil2"></label>
            </div>
            <!--  konsumen 3-->
            <div class="form-group">
              <label>Sync konsumen</label>
              <label class="tot3"><?= $total3 ?></label> data
              <input readonly type="number" id="offset3" value="<?= $offset3 ?>" class="form-control">
              <input type="hidden" id="offset_old3" value="<?= $offset3 ?>">
              <label class="hasil3"></label>
            </div>
            <!--  diskon 4-->
            <div class="form-group">
              <label>Sync Diskon</label>
              <label class="tot4"><?= $total4 ?></label> data
              <input readonly type="number" id="offset4" value="<?= $offset4 ?>" class="form-control">
              <input type="hidden" id="offset_old4" value="<?= $offset4 ?>">
              <label class="hasil4"></label>
            </div>

          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="button" onclick="mulai()"class="btn btn-md btn-primary font-weight-bold"><i class="fa fa-refresh"></i> Proses</button>
      </div>
    </div>
  </div>
</div>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";

  function mulai() {
    percent = 0;
    var offset = $('#offset').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/produk",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil_prod").html("Mulai copy data produk");
      }
    })
    .done(function (data){

      offset_old  = parseFloat($("#offset_old").val());
      total  = parseFloat($(".tot_produk").text());
      if (offset_old<total) {
        offs = offset_old+25000;
        $('#offset').val(offs);
        $('#offset_old').val(offs);
        mulai();
      }else{
        $('#offset').val(total);
        $('#offset_old').val(total);
        // lanjut ke step 2
        $(".hasil_prod").html("SELESAI");
        $("#loading").hide();
        harga();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  // nomer 2 harga
  function harga() {
    $("#loading").show();
    percent = 0;
    var offset = $('#offset2').val();
    var limit = $('#limit').val();
    $.ajax({
      url: site+"cutoff/harga",
      type: "post",
      data: {'limit':limit, 'offset':offset},
      beforeSend: function(){
        $("#loading").show();
        $(".hasil2").html("Mulai copy data harga produk");
      }
    })
    .done(function (data){
      offset_old  = parseFloat($("#offset_old2").val());
      total  = parseFloat($(".tot2").text());
      if (offset_old<total) {
        offs = offset_old+25000;
        $('#offset2').val(offs);
        $('#offset_old2').val(offs);
        $(".hasil2").html("proses : "+offs);
        harga();
      }else{
        $('#offset2').val(total);
        $('#offset_old2').val(total);
        // lanjut
        $(".hasil2").html("SELESAI");
        $("#loading").hide();
        konsumen();
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
// nomer 3 konsumen
function konsumen() {
  $("#loading").show();
  var offset = $('#offset3').val();
  var limit = $('#limit').val();
  $.ajax({
    url: site+"cutoff/konsumen",
    type: "post",
    data: {'limit':limit, 'offset':offset},
    beforeSend: function(){
      $("#loading").show();
      $(".hasil3").html("Mulai copy data konsumen");
    }
  })
  .done(function (data){
    offset_old  = parseFloat($("#offset_old3").val());
    total  = parseFloat($(".tot3").text());
    if (offset_old<total) {
      offs = offset_old+25000;
      $('#offset3').val(offs);
      $('#offset_old3').val(offs);
      $(".hasil3").html("proses : "+offs);
      harga();
    }else{
      $('#offset3').val(total);
      $('#offset_old3').val(total);
        // lanjut
        $(".hasil3").html("SELESAI");
        $("#loading").hide();
        diskon();
      }
    })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}// nomer 4 diskon
function diskon() {
  $("#loading").show();
  var offset = $('#offset4').val();
  var limit = $('#limit').val();
  $.ajax({
    url: site+"cutoff/diskon",
    type: "post",
    data: {'limit':limit, 'offset':offset},
    beforeSend: function(){
      $("#loading").show();
      $(".hasil4").html("Mulai copy data diskon");
    }
  })
  .done(function (data){
    offset_old  = parseFloat($("#offset_old4").val());
    total  = parseFloat($(".tot4").text());
    if (offset_old<total) {
      offs = offset_old+25000;
      $('#offset4').val(offs);
      $('#offset_old4').val(offs);
      $(".hasil4").html("proses : "+offs);
      harga();
    }else{
      $('#offset4').val(total);
      $('#offset_old4').val(total);
        // lanjut
        $(".hasil4").html("SELESAI");
        $("#loading").hide();
      }
    })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}
</script>