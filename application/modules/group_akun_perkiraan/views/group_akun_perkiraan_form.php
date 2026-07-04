<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="AcGKd" value="<?php echo $AcGKd; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Group Perkiraan</label>
        <div class="col-md-9">
          <input type="number" <?php echo $button=="Update"?"readonly":""; ?> max="99" min="10" class="form-control required" name="AcGKd" id="AcGKd" value="<?php echo $AcGKd; ?>" />
        </div>
        <label class="red">(Dua Digit Angka)</label>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Group Perkiraan</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="AcGNm" id="AcGNm" value="<?php echo $AcGNm; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Neraca/LR</label>
        <div class="col-md-9">
          <select required class="form-control required" name="AcGNL" id="AcGNL">
            <option value="<?php echo $AcGNL; ?>"><?php echo $AcGNL; ?></option>
            <option value="N">NERACA</option>
            <option value="L">LABA RUGI</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">D/K</label>
        <div class="col-md-9">
          <select required class="form-control required" name="AcGDK" id="AcGDK">
            <option value="<?php echo $AcGDK; ?>"><?php echo $AcGDK; ?></option>
            <option value="D">Debet</option>
            <option value="K">Kredit</option>
          </select>
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>
  <script type="text/javascript">
    var $input = document.querySelector('#AcGKd');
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