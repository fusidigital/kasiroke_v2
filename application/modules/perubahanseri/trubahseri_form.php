<style type="text/css">
.row {
  margin-right: 15px;
  margin-left: 15px;
}
</style>
<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary form-horizontal">
    <div class="box-header with-border">
    </div>
    <div class="box-body">
      <div class="form-group">
        <label class="col-md-2 control-label text-left">Perubahan#</label>
        <div class="col-md-10">
          <input style="width: 50%" readonly type="text" class="form-control input-sm" name="UsANo" id="UsANo" value="<?php echo $UsANo ?>" />
        </div>
      </div>
      <div class="form-group">
        <div class="input-group">
          <label class="col-md-2 control-label text-left">Produk</label>
          <div class="col-md-10">
            <input required value="<?php echo $PdANo ?>" style="width: 50%" type="search" class="form-control input-sm" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit" autocomplete="off">
            <input required value="<?php echo $PdNm ?>" style="width: 50%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">
          </div>
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-2 control-label text-left">Qty</label>
        <div class="col-md-5">
          <input required type="text" class="form-control" name="qty" id="qty" placeholder="Qty" value="<?php echo $qty; ?>" />
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="panel panel-default">
            <div class="panel-heading"><b>Semula</b></div>
            <div class="panel-body">
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Gudang</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="min-width:200px">
                      <input type="text" class="form-control input-sm " required name="gdkd1" value="<?php echo $GdANo1!=NULL?$GdANo1:'' ?>" placeholder="ID/Nama Gudang" id="gdkd1">
                    </div>
                    <input required type="text" class="form-control input-sm" name="GdNm1" value="<?php echo $GdNm1!=NULL?$GdNm1:'' ?>" id="GdNm1" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#gdkd1').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                  <input type="hidden" name="GdANo1" id="GdANo1">  
                  <input type="hidden" name="GdANo2" id="GdANo2">  
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Seri </label>
                <div class="col-sm-9">
                  <input name="PdSeri1" id="PdSeri1" class="form-control" autocomplete="off">  
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="panel panel-default">
            <div class="panel-heading"><b>Menjadi</b></div>
            <div class="panel-body">
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Gudang</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="min-width:200px">
                      <input type="text" class="form-control input-sm " required name="gdkd2" value="<?php echo $GdANo2!=NULL?$GdANo2:'' ?>" placeholder="ID/Nama Gudang" id="gdkd2">
                    </div>
                    <input required type="text" class="form-control input-sm" name="GdNm2" value="<?php echo $GdNm2!=NULL?$GdNm2:'' ?>" id="GdNm2" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#gdkd2').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-3 control-label text-left">Seri </label>
                <div class="col-sm-9">
                  <input name="PdSeri2" id="PdSeri2" class="form-control" autocomplete="off">  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="table-responsive" style="margin-top: 5px;padding: 15px;">
        <div class="form-group">
          <label class="col-md-1 control-label text-left">Total Stok </label>
          <div class="col-sm-3">
            <input readonly name="totstok" id="totstok" class="form-control">  
          </div>
        </div>
        <div id="data_stok">

        </div>
        <br>
      </div>
    </div>
  </div>
</form>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    uppercase();
    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        event.preventDefault();
        return false;
      }
    });
  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    window.onbeforeunload = function (e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
     submitted = true;
   });
  });
// cari sarui

    // auto complete produk
    $('#produk').autocomplete({
      serviceUrl: site+'booking/cari',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#produk').val(''+data.id);
        $('#namaproduk').val(''+data.nama);
        tampil_stok();
      }
    });

    //auto complete gudang
    $('#gdkd1').autocomplete({
      serviceUrl: site+'autocomplete/cari_gudang',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#GdANo1').val(''+data.id);
        $('#gdkd1').val(''+data.kode);
        $('#GdNm1').val(''+data.kode+'-'+data.nama);
      }
    });

    //auto complete gudang
    $('#gdkd2').autocomplete({
      serviceUrl: site+'autocomplete/cari_gudang',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#GdANo2').val(''+data.id);
        $('#gdkd2').val(''+data.kode);
        $('#GdNm2').val(''+data.kode+'-'+data.nama);
      }
    });

    function tampil_stok() {
      PdANo = $('#produk').val();
      $.ajax({
        url: site+"perubahanseri/stok",
        type: "post",
        data: {'PdANo':PdANo}
      })
      .done(function (data){
        $("#data_stok").html(data);
        total_stok();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }

    function total_stok() {
      PdANo = $('#produk').val();
      $.ajax({
        url: site+"perubahanseri/total_stok",
        type: "post",
        data: {'PdANo':PdANo}
      })
      .done(function (data){
        if (data.trim()=="") {
          $("#totstok").val('0');
        }else{
          $("#totstok").val(data);
        }
        
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }

  </script>