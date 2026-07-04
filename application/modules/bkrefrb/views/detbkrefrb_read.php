      <div class="box box-primary">
        <div class="box-header">
        </div>
        <div class="box-body">
          <section class="col-md-5">
            <div class="form-group col-md-12">
              <label for="char">Ref. RB #</label>
              <div class="input-group">
                <input type="text" class="form-control" name="RBANo" <?php echo $button=="Update"?"readonly":"" ?> readonly id="RBANo" placeholder="Nomor RB Referensi" value="<?php echo $RBANo ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+($('#RBANo').val().substr(3,2)=='RK'?'rbtitik':'rb')+'?q='+$('#RBANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link RB / Retur Beli"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-12">
              <label for="char">BK#</label>
              <input type="text" class="form-control" readonly name="BKANo" id="BKANo" placeholder="Nomor BK" value="<?php echo $BKANo ?>" />
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <label class="control-label">Gudang</label>
                <div class="input-group">
                  <div class="input-group-btn" style="min-width:120px">
                    <input type="text" class="form-control " readonly name="GdKd" value="<?php echo $GdKd ?>" placeholder="Kode Gudang" id="GdKd">
                  </div>
                  <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
                  <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <section class="col-md-offset-3 col-md-4">
            <div class="form-group">
              <label for="char">Kontra Bon</label>
              <div class="input-group">
                <input type="text" class="form-control sts" readonly name="kb" id="kb" value="<?php echo $kb ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("kontrabon") ?>?q='+$('#kb').val(),'_blank');" class="btn btn-default" title="Link Kontra Bon"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="char">Tanggal BK</label>
              <input type="text" class="form-control" readonly name="tgl" id="tgl" placeholder="Tanggal" value="<?php echo $BKTgl ?>" />
            </div>
          </section>

          <div class="nav-tabs-custom col-md-12" id="po_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab1">
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Keterangan</label>
                    <div class="col-sm-5">
                      <textarea class="form-control" readonly name="bkket" id="bkket" rows="3"><?php echo $BKKet ?></textarea>
                    </div>
                  </div>
                </div>
                <legend>Informasi Referensi RB</legend>
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">.</label>
                    <div class="col-sm-3">
                      <input readonly type="text" name="rbkonsi" id="rbkonsi" class="form-control" value="<?php echo $RBKonsy;?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Tanggal RB</label>
                    <div class="col-sm-3">
                      <input readonly type="text" name="tglrb" id="tglrb" class="form-control" value="<?php echo $RBTgl;?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Supplier</label>
                    <div class="col-sm-5">
                      <div class="input-group" style="width:100%">
                        <div class="input-group-btn" style="width:20%">
                          <input readonly type="text" name="spano" id="spano" class="form-control" value="<?php echo $spano;?>">
                        </div>
                        <input readonly type="text" name="spnm" id="spnm" class="form-control" value="<?php echo $spnm;?>">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#spano').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Ket. RB</label>
                    <div class="col-sm-5">
                      <textarea readonly class="form-control" name="rbket" id="rbket" rows="3"><?php echo $RBKet ?></textarea>
                    </div>
                  </div>
                </div>
              </div>

            <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab2">
              <legend>Detail Produk</legend>
              <div style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th class="text-center">Nomor Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <th class="text-center">Qty RB</th>
                        <th class="text-center">Belum BK</th>
                        <th class="text-center">Sudah BK</th>
                        <th class="text-center">Qty BK</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          <!-- end tab -->
        </div> <!-- konten -->
      </div>
    </div>
  </div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  tampil_pd();
  function tampil_pd() {
    BKANo = $('#BKANo').val();
    RBANo = $('#RBANo').val();
    $.ajax({
      url: site+"bkrefrb/get_produk/read",
      type: "post",
      data: {'BKANo':BKANo,'RBANo':RBANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }


</script>
