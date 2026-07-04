<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="AcPKd" value="<?php echo $AcPKd; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Akun Sub Perkiraan</label>
        <div class="col-md-9">
          <div class="col-md-6">
            <input type="text" <?php echo $button=="Update"?"readonly":""; ?> class="form-control input-sm required" name="AcSKd" id="AcSKd" value="<?php echo $AcSKd; ?>"/>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <input type="text" readonly class="form-control input-sm" name="AcSNm" id="AcSNm" value="<?php echo $AcSNm; ?>"/>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan") ?>?q='+$('#AcPKd').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Akun Perkiraan</label>
        <div class="col-md-9">
          <div class="input-group">
            <div class="input-group-btn">
              <input style="width: 200px" readonly type="text" class="form-control input-sm required" name="AcPKd1" id="AcPKd1" value="<?php echo $AcSKd ?>" />
            </div>
            <input <?php echo $button=="Update"?"readonly":""; ?> type="text" maxlength="5" placeholder="CUKUP KETIK 5 DIGIT" class="form-control input-sm required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd ?>" />
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Akun</label>
        <div class="col-md-9">
          <input type="text" class="form-control input-sm required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Karyawan</label>
        <div class="col-md-9">
          <label class="checkbox-inline"><input type="checkbox" name="stkr" id="stkr" <?=$StKr?>> Karyawan</label>
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </div>
</div>
</form>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  // Filter Buku Besar
  $('#AcSKd').autocomplete({
    serviceUrl: site+'autocomplete/cari_subperkiraan',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#AcPKd1').val(''+data.id);
      $('#AcSKd').val(''+data.id);
      $('#AcSNm').val(''+data.nama);
    }
  });


</script>
