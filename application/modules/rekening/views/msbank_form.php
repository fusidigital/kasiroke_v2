 <div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah Rekening</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Rekening"> Rekening</a></li>
    </ol>
  </section>

  <section class="content">
    <form action="<?php echo $action; ?>" method="post">
      <div class="box box-primary">
        <div class="box-header with-border">
         <input type="hidden" name="BnANo" value="<?php echo $BnANo; ?>" /> 
         <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
         <a href="<?php echo site_url('rekening') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
       </div>
       <div class="box-body">
        <div class="col-md-6">
          <div class="form-group">
            <label for="int">ID Bank <?php echo form_error('BnANo') ?></label>
            <input type="text" class="form-control" name="BnANo" id="BnANo" placeholder="BnANo" value="<?php echo $BnANo; ?>" />
          </div>
          <div class="form-group">
            <label for="char">Kode Bank <?php echo form_error('BnKd') ?></label>
            <input type="text" class="form-control" name="BnKd" id="BnKd" placeholder="BnKd" value="<?php echo $BnKd; ?>" />
          </div>
          <div class="form-group">
            <label for="varchar">Bank <?php echo form_error('BnNm') ?></label>
            <input type="text" class="form-control" name="BnNm" id="BnNm" placeholder="BnNm" value="<?php echo $BnNm; ?>" />
          </div>
          <div class="form-group">
            <label for="varchar">No. Rekening <?php echo form_error('BnRek') ?></label>
            <input type="text" class="form-control" name="BnRek" id="BnRek" placeholder="BnRek" value="<?php echo $BnRek; ?>" />
          </div>
          <div class="form-group">
            <label for="varchar">Keterangan <?php echo form_error('BnKet') ?></label>
            <input type="text" class="form-control" name="BnKet" id="BnKet" placeholder="BnKet" value="<?php echo $BnKet; ?>" />
          </div>
          <div class="form-group">
            <label for="char">Lock <?php echo form_error('BnLock') ?></label>
            <select class="form-control" name="BnLock" id="BnLock">
              <option value="<?php echo $BnLock; ?>"><?php echo $BnLock; ?></option>
              <option value="N">Tidak</option>
              <option value="Y">YA</option>
            </select>
          </div>
          <div class="col-md-6">
            <label>Akun Perkiraan</label>
            <input type="search" class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>"/>
          </div>
          <div class="col-md-6">
            <label>Nama Perkiraan</label>
            <div class="input-group">
              <input type="search" readonly class="form-control required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>"/>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan/read") ?>/'+$('#AcPKd').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>

          <div class="box-footer">
          </div>
        </div>
      </form>
    </section>
  </div>
  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript'>
    var site = "<?php echo site_url();?>";
  $('#AcPKd').autocomplete({
      serviceUrl: site+'Jm_transfer_keluar/cari',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#AcPKd').val(''+data.id);
        $('#AcPNm').val(''+data.nama);
      }
    });

  </script>