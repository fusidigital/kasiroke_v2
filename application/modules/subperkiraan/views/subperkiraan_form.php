<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
      <input readonly type="hidden" name="AcSKd" value="<?php echo $AcSKd; ?>" /> 
    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Group Perkiraan</label>
          <div class="col-md-9">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:30%">
                <input readonly required value="<?php echo $AcGKd; ?>" type="text" name="AcGKd" id="AcGKd" class="form-control input-sm">
              </div>
              <input <?php echo $button=="Update"?"readonly":""; ?> value="<?php echo $AcGNm; ?>" type="text" name="AcGNm" id="AcGNm" class="form-control input-sm" autocomplete="off">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo base_url('group_akun_perkiraan') ?>?q='+$('#AcGKd').val(),'_blank');" class="btn btn-default btn-sm" title="Link"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Kode Sup Perkiraan</label>
          <div class="col-md-9">
            <div class="input-group" style="width:100%">
              <div class="input-group-btn" style="width:30%">
                <input readonly value="<?php echo $AcGKd; ?>" type="text"  class="form-control required input-sm" name="AcSKd1" id="AcSKd1" />
              </div>
              <input <?php echo $button=="Update"?"readonly":""; ?> placeholder="CUKUP KETIK 3 DIGIT" type="text" maxlength="3" name="AcSKd2" id="AcSKd2" class="form-control input-sm" value="<?php echo $AcSKd2; ?>">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Sup Perkiraan</label>
          <div class="col-md-9">
            <input type="text" class="form-control required" name="AcSNm" id="AcSNm" value="<?php echo $AcSNm; ?>" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Saldo Normal</label>
          <div class="col-md-9">
            <select required class="form-control required" name="AcSDK" id="AcSDK">
              <option value="<?php echo $AcSDK; ?>"><?php if ($AcSDK=="D") {echo "Debit";}elseif($AcSDK=="K"){echo "Kredit";} ?></option>
              <option value="D">Debit</option>
              <option value="K">Kredit</option>
            </select>
          </div>
        </div>
        <div class="box-footer">
        </div>
      </div>
    </form>
    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type="text/javascript">
      $('#AcGNm').autocomplete({
        serviceUrl: site+'autocomplete/cari_groupperkiraan',
        autoSelectFirst:true,
        width:'250px',
        onSelect: function (data){
          $('#AcGKd').val(''+data.id);
          $('#AcGNm').val(''+data.nama);
          $('#AcSKd1').val(''+data.id);
        }
      });

      var $input = document.querySelector('#AcSKd2');
      $input.addEventListener('blur', function(){
        var val = parseFloat($input.value),
        min = parseFloat($input.getAttribute('min')),
        max = parseFloat($input.getAttribute('max'));

        if (val > max) {
          $input.value = max;
        } else if (val < min) {
          $input.value = min;
        }
      });

    </script>