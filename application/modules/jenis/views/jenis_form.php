<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="JnsANo" value="<?php echo $JnsANo; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-6">
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kode Jenis</label>
        <div class="col-md-9">
          <input type="text" readonly class="form-control" name="JnsANo" id="JnsANo" value="<?php echo $JnsANo; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Jenis</label>
        <div class="col-md-9">
          <input type="text" class="form-control required" name="JnsNm" id="JnsNm" value="<?php echo $JnsNm; ?>" />
          <input type="hidden" name="JnsLock" id="JnsLock" value="<?php echo $JnsLock; ?>" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Kategori</label>
        <div class="col-md-9">
          <div class="col-md-6">
            <input type="search" class="form-control required" name="KtgANo" id="KtgANo" value="<?php echo $KtgANo; ?>"/>
          </div>
          <div class="col-md-6">
            <div class="input-group">
              <input type="search" readonly class="form-control required" name="KtgNm" id="KtgNm" value="<?php echo $KtgNm; ?>"/>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori?q=") ?>'+$('#KtgANo').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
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
  $('#KtgANo').autocomplete({
    serviceUrl: site+'autocomplete/cari_kategori',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#KtgANo').val(''+data.id);
      $('#KtgNm').val(''+data.nama);
    }
  });

</script>