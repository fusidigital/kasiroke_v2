<div class="box box-primary">
   <input type="hidden" name="btn" value="<?php echo $button; ?>" />
   <div class="box-header with-border">
     <?php 
     $locked = ($VoLock=="Y"?"":"display:none;");
     if ($VoLock=="Y") {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock fa-2x\"></i>');</script>";
    } else {
        echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt fa-2x\"></i>');</script>";
    }
    ?>
    <button type="button" id="btnstslock" value="<?php echo $VoLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock fa-2x"></i><span>LOCKED</span></button>
</div>
<div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">No Voucher</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="VoNo" id="VoNo" value="<?php echo $VoNo; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Tanggal</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="VoTglTrans" id="VoTglTrans" value="<?php echo $VoTglTrans; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Dapat Digunakan Sampai tanggal</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="VoTglExp" id="VoTglExp" value="<?php echo $VoTglExp; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Keterangan</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="VoKet" id="VoKet" value="<?php echo $VoKet; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Nominal</label>
        <div class="col-md-9">
            <input readonly type="text" class="form-control required" name="VoRp" id="VoRp" value="<?php echo $VoRp; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="col-md-3 control-label text-left">Penggunaan Voucher</label>
        <div class="col-md-9">
            <div class="input-group-btn" style="width:80px">
                <input readonly type="text" class="form-control required" name="BSOANo" id="BSOANo" value="<?php echo $BSOANo; ?>" />
            </div>
            <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#BSOANo').val().substr(0,15),'_blank');" class="btn btn-default" title="Link Sales"><i class="fa fa-plus-circle-text"></i></button>
            </div>
        </div>
    </div>

    <div class="box-footer">
    </div>
</div>
</div>
</div>