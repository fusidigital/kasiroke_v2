<div class="box box-primary">
    <div class="box-header with-border">
        <input type="hidden" name="btn" value="<?php echo $button; ?>" />
    </div>
    <div class="box-body form-horizontal">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Kode Mobil</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="mbkd" id="mbkd" value="<?php echo $mbkd; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Nama Mobil</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="mbnm" id="mbnm" value="<?php echo $mbnm; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">No. Plat</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="mbnopol" id="mbnopol" value="<?php echo $mbnopol; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Keterangan</label>
                <div class="col-md-9">
                    <textarea readonly type="text" class="form-control required" name="mbket" id="mbket" rows="3"><?php echo $mbket; ?></textarea>
                </div>
            </div>
            <div class="box-footer">
            </div>
        </div>
    </div>
</div>