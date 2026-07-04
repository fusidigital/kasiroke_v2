<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="VoNo" value="<?php echo $VoNo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Voucher</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="VoNo" id="VoNo" value="<?php echo $VoNo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Tanggal</label>
        <div class="col-md-9">
          <input type="text" class="form-control required date" name="VoTglTrans" id="VoTglTrans" value="<?php echo $VoTglTrans; ?>" autocomplate="off" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Dapat Digunakan Sampai tanggal</label>
        <div class="col-md-9">
          <input type="text" class="form-control required date" name="VoTglExp" id="VoTglExp" value="<?php echo $VoTglExp; ?>" autocomplate="off" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Keterangan</label>
        <div class="col-md-9">
          <input type="text" class="form-control" name="VoKet" id="VoKet" value="<?php echo $VoKet; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Nominal</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="VoRp" id="VoRp" value="<?php echo $VoRp; ?>" />
        </div>
      </div>
    </div>
  </form>
  <script type="text/javascript">
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
 </script>