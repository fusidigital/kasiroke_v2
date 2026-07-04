<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="TBANo" value="<?php echo $TBANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Id Bayar</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="TBANo" id="TBANo" value="<?php echo $TBANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Pembayaran</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="TBKd" id="TBKd" value="<?php echo $TBKd; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Keterangan</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="TBKet" id="TBKet" value="<?php echo $TBKet; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Akun Perkiraan</label>
        <div class="col-md-9">
          <div class="col-md-6">
            <input type="search" class="form-control required" name="AcPKd" id="AcPKd" value="<?php echo $AcPKd; ?>"/>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <input type="search" readonly class="form-control required" name="AcPNm" id="AcPNm" value="<?php echo $AcPNm; ?>"/>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("perkiraan/read") ?>/'+$('#AcPKd').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Transaksi</label>
        <div class="col-md-9">
          <select class="form-control required" name="TBTrans" id="TBTrans">
            <option value="A"> A = All</option>
            <option value="S"> Pembayaran SO</option>
            <option value="K"> Pembayaran KB</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Jenis</label>
        <div class="col-md-9">
          <select class="form-control required" name="TBJenis" id="TBJenis">
            <option value="L"> Lainya</option>
            <option value="C"> Cash</option>
            <option value="G"> Giro</option>
            <option value="T"> Transfer</option>
            <option value="R"> Potong Retur</option>
            <option value="V"> Voucher</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Maks</label>
        <div class="col-md-9">
          <input type="text" class="form-control" name="TBMaks" id="TBMaks" value="<?php echo $TBMaks==""?"0":rp($TBMaks); ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Pajangan</label>
        <div class="col-md-9">
          <select class="form-control required" name="TBPj" id="TBPj">
            <option value="<?php echo $TBPj; ?>"> <?php echo $TBPj; ?></option>
            <option value="N"> Non-Pajangan</option>
            <option value="C"> Credit cart</option>
            <option value="T"> Tunai</option>
          </select>     
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
  // Filter Buku Besar
  $('#AcPKd').autocomplete({
    serviceUrl: site+'autocomplete/cari_perkiraan',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#AcPKd').val(''+data.id);
      $('#AcPNm').val(''+data.nama);
    }
  });

</script>