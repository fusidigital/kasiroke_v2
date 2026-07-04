<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="SaANo" value="<?php echo $SaANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Id Sales</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="SaANo" id="SaANo" value="<?php echo $SaANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nama Sales</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="SaNm" id="SaNm" value="<?php echo $SaNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">NIK Karyawan</label>
        <div class="col-md-9">
          <div class="input-group" style="width: 100%">
            <div class="input-group-btn" style="width: 180px">
              <input type="text" class="form-control" name="SaNIK" id="SaNIK" value="<?= $SaNIK ?>" />
            </div>
            <input type="text" readonly class="form-control" name="kynm" id="kynm" value="" />
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Alamat</label>
        <div class="col-md-9">
          <textarea class="form-control required" name="SaAlmt" id="SaAlmt" rows="3"><?php echo $SaAlmt; ?></textarea>
        </div>
      </div>
    </div>
  </form>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type="text/javascript">
    $('#SaNIK').autocomplete({
    serviceUrl: site+'autocomplete/get_karyawan',
    autoSelectFirst:true,
    width:452,
    onSelect: function (data){
      $('#SaNIK').val(data.id);
      $('#kynm').val(data.nama);

    }
  });
  </script>