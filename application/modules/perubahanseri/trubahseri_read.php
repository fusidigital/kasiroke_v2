    <div class="box box-primary">
      <div class="box-header with-border">
      </div>
      <div class="box-body">
        <div class="col-md-12">
          <div class="form-group">
            <label for="char">Perubahan#</label>
            <input readonly class="form-control" type="text" name="UsANo" id="UsANo" value="<?php echo $UsANo; ?>"/>
          </div>
          <div class="col-md-4">
            <label>Kode <span class="msg"></span></label>
            <input disabled value="<?php echo $PdANo; ?>" type="search" class="form-control required" name="produk" id="produk" placeholder="Ketik barcode/nama min 2 digit"/>
          </div>
          <div class="col-md-8">
            <label>Nama Produk <span class="msg"></span></label>
            <div class="input-group">
              <input value="<?php echo $PdNm; ?>" readonly class="form-control required" name="namaproduk" id="namaproduk" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-3">
            <label>Qty <?php echo form_error('qty') ?></label>
            <input disabled type="text" class="form-control" name="qty" id="qty" placeholder="Qty" value="<?php echo $qty; ?>" />
          </div>
          
        </div>
        <div class="col-md-6">
          <!-- tabs -->
          <legend class="text-white ">Semula</legend>
          <div class="col-md-4">
            <label>Kode<span class="msg"></span></label>
            <input disabled value="<?php echo $GdANo1; ?>" type="search" class="form-control required" name="GdANo1" id="GdANo1" placeholder="Ketik min 2 digit"/>
          </div>
          <div class="col-md-7">
            <label for="char">Gudang </label>
            <div class="input-group">
              <input disabled readonly type="text" class="form-control" name="gudang" id="gudang" placeholder="Gudang" value="<?php echo $GdKd; ?>" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo1').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <label for="varchar">Seri </label>
            <input disabled type="text" class="form-control" name="PdSeri1" id="PdSeri1" placeholder="PdSeri1" value="<?php echo $PdSeri1; ?>" />
          </div>
          
        </div>
        <div class="col-md-6">
         <legend class="text-white ">Menjadi</legend>
         <div class="col-md-3">
          <label>Kode<span class="msg"></span></label>
          <input disabled value="<?php echo $GdANo2; ?>" type="search" class="form-control required" name="GdANo2" id="GdANo2" placeholder="Ketik min 2 digit"/>
        </div>
        <div class="col-md-9">
          <label for="char">Gudang <?php echo form_error('GdANo1') ?></label>
          <div class="input-group">
            <input disabled readonly type="text" class="form-control" name="gudang2" id="gudang2" placeholder="Gudang" value="<?php echo $GdKd2; ?>" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo2').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <label for="varchar">Seri <?php echo form_error('PdSeri2') ?></label>
          <input disabled type="text" class="form-control" name="PdSeri2" id="PdSeri2" placeholder="PdSeri2" value="<?php echo $PdSeri2; ?>" />
        </div>
      </div>


      <div class="table-responsive col-md-12" style="margin-top: 5px">
        <div class="form-group">
          <label class="col-md-1 control-label text-left">Total Stok </label>
          <div class="col-sm-3">
            <input readonly name="totstok" id="totstok" class="form-control">  
          </div>
        </div>
        <table class="table table-hover" id="tbl_produk">
          <thead>
            <tr style="background: #e05a59; color:white; height:40px;">
              <th style="font-size:12px"> Seri </th>
              <th style="font-size:12px"> Total </th>
              <th style="font-size:12px"> Booking </th>
              <?php 
              $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
              foreach ($gd as $row) {
                echo '<th style="font-size:12px"> '.$row->GdKd.' </th>';
              }
              ?>
            </tr>
          </thead>
          <tbody>
            <?php if ($stok) { ?>
              <?php   foreach ($stok as $stk): ?>
                <tr>
                  <td style="font-size:12px"><?php echo $stk['seri']; ?></td>
                  <td style="font-size:12px"><?php echo $stk['total']; ?></td>
                  <td style="font-size:12px"><?php echo $stk['booking']; ?></td>
                  <?php 
                  $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
                  foreach ($gd as $row) {
                    echo '<td style="font-size:12px">'.$stk[$row->GdKd].'</td>';
                  }
                  ?>
                </tr>
              <?php endforeach ?>
            <?php }else{?>
             <tr><td colspan="15"><b style="text-align: center;">Stok Kosong</b></td></tr>
           <?php } ?>
         </tbody>
       </table>
       <br>
     </div>
     <div class="box-footer">
      <p>Akses Terakhir : <?php echo $user ?></p>
    </div>
  </div>


  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>


  <script type='text/javascript'>
    var site = "<?php echo site_url();?>";

    $(document).ready(function() {
      $(window).keydown(function(event){
        if(event.keyCode == 13) {
          event.preventDefault();
          return false;
        }
      });
    });

    var formHasChanged = false;
    var submitted = false;
    $(document).on('change', 'form input, form select, form textarea', function (e) {
      formHasChanged = true;
    });
    $(document).ready(function () {
      window.onbeforeunload = function (e) {
        if (formHasChanged && !submitted) {
          var message = "You have not saved your changes.", e = e || window.event;
          if (e) {
            e.returnValue = message;
          }
          return message;
        }
      }
      $("form").submit(function() {
       submitted = true;
     });
    });

    function total_stok() {
      PdANo = $('#produk').val();
      $.ajax({
        url: site+"perubahanseri/total_stok",
        type: "post",
        data: {'PdANo':PdANo}
      })
      .done(function (data){
        if (data.trim()=="") {
          $("#totstok").val('0');
        }else{
          $("#totstok").val(data);
        }
        
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      });
    }
  </script>