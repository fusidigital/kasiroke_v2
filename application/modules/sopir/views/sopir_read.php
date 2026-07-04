<div class="box box-primary">
    <div class="box-header with-border">
        <input type="hidden" name="btn" value="<?php echo $button; ?>" />
    </div>
    <div class="box-body form-horizontal">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Kode Sopir</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="sopkd" id="sopkd" value="<?php echo $sopkd; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Nama Sopir</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="sopnm" id="sopnm" value="<?php echo $sopnm; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">No. HP</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="sophp" id="sophp" value="<?php echo $sophp; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Alamat</label>
                <div class="col-md-9">
                    <textarea readonly type="text" class="form-control required" name="sopalmt" id="sopalmt" rows="3"><?php echo $sopalmt; ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">User ID</label>
                <div class="col-md-9">
                    <input readonly type="text" class="form-control required" name="sopusr" id="sopusr" value="<?php echo $sopusr; ?>" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label text-left">Password</label>
                <div class="col-md-9">
                    <input readonly type="password" class="form-control required" name="sopasswd" id="sopasswd" value="<?php echo $sopasswd; ?>" />
                </div>
            </div>
            <div class="box-footer">
            </div>
        </div>
    </div>
</div>