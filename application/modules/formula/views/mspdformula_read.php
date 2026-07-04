    <div class="box box-primary">
      <div class="box-header with-border">
      </div>
      <div class="box-body">
        <div class="col-md-12">
         <div class="col-md-3">
          <label for="char">Kode Produk/Formula</label>
          <div class="input-group">
            <input readonly type="text" class="form-control required" name="PdANo" id="PdANo" placeholder="Cari Produk Formula" value="<?php echo $PdANo; ?>" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#PdANo').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <label for="char">Nama Produk <?php echo form_error('PdNm') ?></label>
          <input readonly type="text" class="form-control" name="PdNm" id="PdNm" placeholder="PdNm" value="<?php echo $PdNm; ?>" />
        </div>
        <div class="col-md-2">
          <label for="char">Kode Alternatif<?php echo form_error('PdNoAlter') ?></label>
          <input readonly type="text" class="form-control" name="PdNoAlter" id="PdNoAlter" placeholder="kode alternatif" value="<?php echo $PdNoAlter; ?>" />
        </div>
        <div class="col-md-2">
          <label for="char">Merk</label>
          <input readonly type="text" class="form-control" name="MrANo" id="MrANo" value="<?php echo $MrNm; ?>" />
        </div>
        <div class="col-md-2">
          <label for="char">Satuan</label>
          <input readonly type="text" class="form-control" name="Pdsat" id="Pdsat" value="<?php echo $PdSat; ?>" />
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered " id="tbl_produk">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Produk</th>
              <th>Nama Produk</th>
              <th>Merk</th>
              <th>Satuan</th>
              <th>Qty</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
    <div class="box-footer">
    </div>

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";
      $(document).ready(function() {
        tampil_pd();
      });

      function tampil_pd() {
        PdANo = $('#detail input#PdANo').val();
        $.ajax({
          url: site+"formula/get_produk/read",
          type: "post",
          data: {'PdANo':PdANo}
        })
        .done(function(data){
          $("#tbl_produk tbody").html(data);
          $(".edt").hide();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }

    </script>