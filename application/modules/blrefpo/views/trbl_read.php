      <div class="box box-primary">
        <div class="box-header">
        </div>
        <div class="box-body">
          <section class="col-md-4">
            <div class="form-group col-md-12">
              <label for="char">Ref. PO #</label>
              <div class="input-group">
                <input type="text" class="form-control" name="BLANo" readonly id="BLANo" placeholder="Nomor PO Referensi" value="<?php echo $BLANo ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("porefso") ?>?q='+$('#BLANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link PO / Purchase Order"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-md-12">
                <label class="control-label">Keterangan</label>
                <div class="input-group">
                  <div class="input-group-btn" style="min-width:120px">
                    <textarea class="form-control " readonly name="BLKet" rows="4" id="BLKet"><?php echo $BLKet ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <section class="col-md-4">
            <div class="form-group">
              <label for="char">Tanggal BL</label>
              <input type="text" class="form-control" readonly name="bl_tgl" id="bl_tgl" placeholder="Tanggal" value="<?php echo $BLTgl ?>" />
            </div>
            <div class="form-group">
              <label for="char">No. Invoice</label>
              <input type="text" class="form-control" readonly name="invoice" id="invoice" placeholder="No Invoice" value="<?php echo $BLInvoice ?>" />
            </div>
          </section>
          <section class="col-md-4">
            <div class="form-group">
              <label for="char">Kontra Bon</label>
              <div class="input-group">
                <input type="text" class="form-control" readonly name="sts_kb" id="sts_kb" value="<?php echo $sts_kb ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("kontrabon") ?>?q='+$('#sts_kb').val().replace('/','_'),'_blank');" class="btn btn-default" onclick=""><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label for="char">Total</label>
              <input type="text" class="form-control input-lg text-right" readonly name="total" id="total" value="0" />
            </div>
          </section>

          <div class="nav-tabs-custom col-md-12" id="po_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Referensi PO</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab1">
                <legend>Informasi Referensi PO</legend>
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Ref. PO #</label>
                    <div class="col-sm-3">
                      <div class="input-group">
                        <input readonly type="text" name="PSANo" id="PSANo" class="form-control" value="<?php echo $PSANo;?>">
                        <div class="input-group-btn">
                          <button type="button" class="btn btn-default" onclick="javascript:window.open('<?php echo site_url("porefso") ?>?q='+$('#PSANo').val().replace('/','_'),'_blank');"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label">. : <b> <?php echo $POKonsi ?></b></label>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-1 text-left">Tanggal PO</label>
                    <div class="col-sm-3">
                      <div class="input-inline">
                        <input readonly type="text" name="tglpo" id="tglpo" class="form-control" value="<?php echo $POTgl;?>">
                      </div>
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
                      <textarea class="form-control" name="POKet" readonly rows="3" id="POKet"><?php echo $POKet ?></textarea>
                    </div>
                  </div>
                </div>
              </div>

              <!-- /.tab-pane -->
              <div class="tab-pane active" id="tab2">
                <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
                <div style="margin-top:15px;">
                  <div class="table-responsive">
                    <table class="table table-bordered " id="tbl_produk">
                      <thead>
                        <tr>
                          <?php if (cek_akses('fpbl')=='1'): ?>
                            <th class="text-center">No Faktur PJK</th>
                          <?php endif ?>
                          <th class="text-center">Nomor Produk</th>
                          <th class="text-center">Nama Produk</th>
                          <th class="text-center">Merk</th>
                          <th class="text-center">Satuan</th>
                          <th class="text-center">Seri</th>
                          <th class="text-center">Qty PO</th>
                          <th class="text-center">Qty BM</th>
                          <th class="text-center">Harga</th>
                          <th class="text-center">Total</th>
                          <th class="text-center" style="min-width: 150px">Penyesuaian</th>
                          <th class="text-center">TOTAL</th>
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
      
      <script type='text/javascript'>
        var site = "<?php echo site_url();?>";
        var local = "en-US";

        tampil_pd();
        function tampil_pd() {
          BLANo = $('#BLANo').val();
          if (BLANo!="") {
            $.ajax({
              url: site+"blrefpo/get_produk/read",
              type: "post",
              data: {'BLANo':BLANo}
            })
            .done(function (data){
              $("#tbl_produk tbody").html(data);
              hitung_total();
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+ textStatus, errorThrown);
              console.log(jqXHR);
            });
          }
        }

        function hitung_total(){
          data = $("#tbl_produk tr td.tot");
          jml = 0;
          for (var i = 0; i < data.length; i++) {
            jml += parseFloat($(data[i]).text().replace(/[^0-9-.]/g,''));
          }
          $("#total").val(jml.toLocaleString(local, {minimumFractionDigits:2}));
        }
      </script>