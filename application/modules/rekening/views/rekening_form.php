<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="BnANo" value="<?php echo $BnANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">ID Bank</label>
        <div class="col-md-9">
          <input readonly type="text" class="form-control required" name="BnANo" id="BnANo" value="<?php echo $BnANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Bank</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="kode" id="kode" value="<?php echo $BnKd; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Bank</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="BnNm" id="BnNm" value="<?php echo $BnNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Rekening</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="BnRek" id="BnRek" value="<?php echo $BnRek; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Akun Perkiraan</label>
        <div class="col-md-9">
          <div class="input-group" style="width:100%">
            <div class="input-group-btn" style="width:40%">
              <input type="text" name="AcPKd" id="AcPKd" class="form-control input-sm required" autocomplete="off" value="<?php echo $AcPKd; ?>">
            </div>
            <input value="<?php echo $AcPNm; ?>" readonly type="text" name="AcPNm" id="AcPNm" class="form-control input-sm required">
            <div class="input-group-btn">
              <button type="button" onclick="" class="btn btn-default btn-sm"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Keterangan</label>
        <div class="col-md-9">
          <input type="text" class="form-control" name="BnKet" id="BnKet" value="<?php echo $BnKet; ?>" />
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
  // Filter Buku Besar
  $('#AcPKd').autocomplete({
    serviceUrl: site+'autocomplete/cari_perkiraan',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#AcPKd').val(''+data.id);
      $('#AcPNm').val(''+data.nama);
    }
  });

</script>