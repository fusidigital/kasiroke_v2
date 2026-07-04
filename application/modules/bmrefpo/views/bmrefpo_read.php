      <div class="box box-primary">
        <div class="box-header">
        </div>
        <div class="box-body">
          <section class="col-md-5">
            <div class="form-group col-md-12">
              <label for="char">Ref. PO #</label>
              <div class="input-group">
                <input type="text" class="form-control" readonly name="POANo" <?php echo $button=="Update"?"readonly":"" ?> required id="POANo" placeholder="Nomor PO Referensi" value="<?php echo substr($BMANo,0,15) ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+($('#POANo').val().substr(3,2)=='PK'?'potitik':'po')+'?q='+$('#POANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link PO / Purchase Order"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-12">
              <label for="char">BM#</label>
              <input type="text" class="form-control" readonly name="BMANo" id="BMANo" placeholder="Nomor BM" value="<?php echo $BMANo ?>" />
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <label class="control-label">Gudang</label>
                <div class="input-group">
                  <div class="input-group-btn" style="min-width:120px">
                    <input type="text" class="form-control" readonly name="GdKd" value="<?php echo $GdKd ?>" placeholder="Kode Gudang" id="GdKd">
                  </div>
                  <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
                  <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <section class="col-md-4">
            <div class="form-group">
              <label for="char">Nomor SJ Suplier</label>
              <input type="text" class="form-control" readonly name="BMSJSupp" id="BMSJSupp" value="<?php echo $BMSJSupp ?>" />
            </div>
            <div class="form-group">
              <label for="char">Keterangan</label>
              <textarea class="form-control" name="BMKet" readonly id="BMKet" rows="4"><?php echo $BMKet ?></textarea>
            </div>
          </section>
          <section class="col-md-3">
            <div class="form-group">
              <label for="char">Status</label>
              <input type="text" class="form-control sts" readonly name="bm_sts" id="bm_sts" value="<?php echo $bmsts ?>" />
            </div>
            <div class="form-group">
              <label for="char">Tanggal BM</label>
              <input type="text" class="form-control date" readonly name="bm_tgl" id="bm_tgl" placeholder="Tanggal" value="<?php echo $BMTgl ?>" />
            </div>
          </section>

          <div class="nav-tabs-custom col-md-12" id="po_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
              <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab1">
                <legend>Informasi Referensi PO</legend>
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Tanggal PO</label>
                    <div class="col-sm-3">
                      <input readonly type="text" name="tglpo" id="tglpo" class="form-control" value="<?php echo $POTgl;?>">
                    </div>
                    <div class="col-sm-2">
                      <input readonly type="text" name="pokonsi" id="pokonsi" class="form-control" value="<?php echo $POKonsy;?>">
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
                    <label class="control-label col-sm-1 text-left">Keterangan PO</label>
                    <div class="col-sm-5">
                      <textarea readonly class="form-control" name="poket" id="poket" rows="3"><?php echo $POKet ?></textarea>
                    </div>
                  </div>
                </div>
              </div>

              <!-- /.tab-pane -->
              <div class="tab-pane active" id="tab2">
                <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th class="text-center">Nomor Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <th class="text-center">Qty PO</th>
                        <th class="text-center">Belum BM</th>
                        <th class="text-center">Sudah BM</th>
                        <th class="text-center">Qty BM</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- tab 3 -->
              <div class="tab-pane" id="tab3">
                <legend>Shotcut</legend>
                <div class="form-group">
                  <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("blrefbm?q=") ?>'+encodeURIComponent($('#BMANo').val()),'_blank');">Referensi Faktur PO</button>
                  <!-- <button type="button" class="btn btn-danger" onclick="shorcut()">Buat Baru : BL / Pengakuan Pembelian</button> -->
                </div>
              </div>
              <!-- end tab -->
            </div> <!-- konten -->
          </div>
        </div>
        <div class="box-footer">
          <p>Akses Terakhir : <?php echo $user; ?> | <?php echo $tgl; ?></p>
        </div>
      </div>

      <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

      <script type='text/javascript'>
        var site = "<?php echo site_url();?>";

        tampil_pd();

        function tampil_pd() {
          BMANo = $('#BMANo').val();
          POANo = $('#POANo').val();
          $.ajax({
            url: site+"bmrefpo/get_produk/read",
            type: "post",
            data: {'BMANo':BMANo,'POANo':POANo}
          })
          .done(function (data){
            $("#tbl_produk tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR);
          });
        }

        function shorcut(){
          if ($('#bm_sts').val().trim()=="SUDAH BL") {
            showMsg("Peringatan","BM Sudah Ada BLnya");
          }else if($('#pokonsi').val().trim()=='Y'){
            showMsg("Peringatan","Tidak Bisa Membuka Link PO .");
          }else{
            window.open('<?php echo site_url("blrefbm/create") ?>/'+$('#BMANo').val().replace('/','_'),'_blank');
          }
        }
      </script>
