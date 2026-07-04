<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">

    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Kode Akun Perkiraan</label>
          <div class="col-md-9">
            <div class="input-group">
              <div class="input-group-btn">
                <input style="width: 200px" readonly type="text" class="form-control input-sm required" name="AcpKd" id="AcpKd" value="<?php echo $AcpKd ?>" />
              </div>
              <input type="text" class="form-control input-sm required" name="AcpNm" id="AcpNm" value="<?php echo $AcpNm ?>" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Setting Nominal</label>
          <div class="col-md-9">
            <input type="number" class="form-control required" name="Limit" id="Limit" value="<?php echo $Limit; ?>" />
          </div>
        </div>
        <div class="box-footer">
        </div>
      </div>
    </form>
    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      $('#AcpNm').autocomplete({
        serviceUrl: site+'autocomplete/cari_perkiraan',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#AcpKd').val(''+data.id);
          $('#AcpNm').val(''+data.nama);
        }
      });


    </script>