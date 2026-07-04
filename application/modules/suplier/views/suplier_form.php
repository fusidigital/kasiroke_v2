<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
   <div class="box-body form-horizontal">
     <input type="hidden" name="SpANo" value="<?php echo $SpANo; ?>" /> 
    <div class="row no-margin">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Kode Supplier</label>
          <div class="col-md-9">
            <input type="text" readonly class="form-control input-sm " name="SpANo" id="SpANo" value="<?php echo $SpANo; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Supplier</label>
          <div class="col-md-9">
            <input type="text" class="form-control input-sm required" name="SpNm" id="SpNm" value="<?php echo $SpNm; ?>" />
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label><input type="checkbox" <?php echo $SpKonsy=="Y"?"checked":""; ?> name="SpKonsy" id="SpKonsy" value="Y"> Konsy</label>
        </div>
        <div class="form-group">
          <label><input type="checkbox" <?php echo $SpPKP=="Y"?"checked":""; ?> name="SpPKP" id="SpPKP" value="Y"> PKP</label>
        </div>
      </div>
    </div>

    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info</a></li>
        <!-- <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Fungsi Khusus</a></li> -->
      </ul>
      <div class="tab-content">
        <!-- /.tab-pane -->
        <div class="tab-pane active row" style="margin: 0" id="tab1">
          <div class="col-md-6">
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Alamat</label>
              <div class="col-md-9">
                <textarea class="form-control input-sm required" name="SpAlmt" id="SpAlmt"><?php echo $SpAlmt; ?></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Kota</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpKota" id="SpKota" value="<?php echo $SpKota; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Telp</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm required" name="SpTelp" id="SpTelp" value="<?php echo $SpTelp; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Fax</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpFax" id="SpFax" value="<?php echo $SpFax; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Email</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpEmail" id="SpEmail" value="<?php echo $SpEmail; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Ket</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpKet" id="SpKet" value="<?php echo $SpKet; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Password</label>
              <div class="col-md-9">
                <input type="text" autocomplete="new-password" class="form-control input-sm" name="SpPass" id="SpPass" value="<?php echo $SpPass; ?>" />
                <!-- <input type="text" autocomplete="new-password" class="form-control input-sm" name="SpPass" id="SpPass" value="123" readonly /> -->
                <p class="help-block">Password ini digunakan untuk login ke portal Supplier (<a href="https://vendor.solusibangunan.cloud" target="_blank">Website Vendor</a>)</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label class="col-md-3 control-label text-left">CP</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm " name="SpCP" id="SpCP" value="<?php echo $SpCP; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">NPWP</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpNPWP" id="SpNPWP" value="<?php echo $SpNPWP; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">Rekening Bank</label>
              <div class="col-md-9">
                <input type="text" class="form-control input-sm" name="SpBank" id="SpBank" value="<?php echo $SpBank; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="col-md-3 control-label text-left">TOP</label>
              <div class="col-md-9">
                <input type="number" class="form-control input-sm required" name="SpTOP" id="SpTOP" value="<?php echo $SpTOP; ?>" />
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading">
                <a href="#" onclick="set_limit()" class="btn btn-sm btn-danger"><i class="fa fa-pencil"></i> </a>
              </div>
              <div class="panel-body">
                <div class="form-group">
                  <label class="col-md-3 control-label text-left">Limit PO</label>
                  <div class="col-md-9">
                    <input type="number" class="form-control input-sm" name="SpLimitPOBulanan" id="SpLimitPOBulanan" value="<?php echo $SpLimitPOBulanan; ?>" />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="tab-pane" style="margin: 0" id="tab2">
        </div>
      </div>
    </div>
  </div>
</div>
</form>

  <script type="text/javascript">
    $("input[type='checkbox']").on('change', function(){
      $(this).val(this.checked ? "Y" : "N");
    })
  </script>
