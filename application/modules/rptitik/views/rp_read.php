<style type="text/css">

  .input-group-addon {

    padding: 5px 5px;

    font-size: 12px;

  }

</style>

<div class="box box-danger">

  <div class="box-body form-horizontal">

    <?php if($RefPO!='') { ?>

      <div style="margin-bottom: 12px;">

        <span style="font-size: 14px">Permintaan ini sudah dibuatkan PO dengan Nomor : <a href="<?php echo base_url('po/?q='.$RefPO) ?>" target='_blank'><?php echo $RefPO ?></a></span>

      </div>

    <?php } ?>

    <div class="row no-margin">

      <input type="hidden" id="POANo" value="<?=$RefPO?>">

      <div class="form-group col-sm-6">

        <label class="col-sm-2 control-label text-left">RP#</label>

        <div class="col-sm-10">

          <input type="text" class="form-control input-sm" readonly name="RPANo" id="RPANo" placeholder="AUTO" value="<?php echo $RPANo ?>" />

        </div>

      </div>

      <div class="form-group col-sm-6">

        <label class="col-sm-4 control-label text-left text-<?=$stat_color?>">Status</label>

        <div class="col-sm-8">

          <div class="input-group" style="width: 100%">

            <input type="text" id="rpstatus" readonly class="form-control input-sm text-<?=$stat_color?>" value="<?= !empty($status) ? $status : "" ?>">

          </div>

        </div>

      </div>

    </div>



    <div class="row no-margin">

      <div class="form-group col-sm-6">

        <label class="col-sm-2 control-label text-left">Supplier</label>

        <div class="input-group">

          <div class="input-group-btn" style="width: 100px">

            <input type="text" readonly class="form-control input-sm border-radius-left" name="id_sup" id="id_sup" value="<?php echo $SpANo ?>" autocomplete="off">

          </div>

          <input required type="text" readonly class="form-control input-sm required" name="nama_sup" id="nama_sup" placeholder="Ketik nama Supplier" value="<?php echo $SpNm ?>">

          <div class="input-group-btn">

            <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#id_sup').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

          </div>

        </div>

      </div>

      <div class="form-group col-sm-6">

        <label class="col-sm-4 control-label text-left text-<?=$stat_color?>">Tgl <?=$status?></label>

        <div class="col-sm-8">

          <div class="input-group" style="width: 100%">

            <div class="input-group-btn" style="width: 93px">

              <input type="text" id="rpapptime" readonly class="form-control input-sm text-<?=$stat_color?>" value="<?=!empty($RPAppTime) ? $RPAppTime : ''?>">

            </div>

            <input type="text" id="rpappusr" readonly class="form-control input-sm text-<?=$stat_color?>" value="<?=!empty($RPAppUsrNm) ? $RPAppUsrNm : "" ?>">

          </div>

        </div>

      </div>

      <div class="col-sm-6 ndelik">

        <div class="form-group">

          <label class="col-sm-2 control-label text-left">Total</label>

          <div class="input-group">

            <span class="input-group-addon">Rp</span>

            <input type="text" id="total_rp" readonly class="form-control input-sm text-right" name="rp_total" id="rp_total" >

          </div>

        </div>

      </div>

    </div>



    <?php if($code=='0' || $code=='2') { ?>

      <div class="row no-margin">

        <div class="form-group col-sm-6">

        </div>

        <div class="form-group col-sm-6">

          <label class="col-sm-4 control-label text-left text-<?=$stat_color?>">Alasan</label>

          <div class="col-sm-8">

            <textarea class="form-control text-<?=$stat_color?>" disabled><?=$RPAppAlsn?></textarea>

          </div>

        </div>

      </div>

    <?php } ?>



    <div class="nav-tabs-custom no-margin" id="po_tab">

      <ul class="nav nav-tabs">

        <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

        <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>

        <?php if ($button!="Simpan"): ?>

          <!-- <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li> -->

        <?php endif ?>

      </ul>

      <div class="tab-content">

        <!-- /.tab-pane -->

        <div class="tab-pane active row" style="margin: 0" id="tab1">

          <div class="col-sm-6">

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Sales/Requester</label>

              <div class="col-sm-9">

                <div class="input-group">

                  <div class="input-group-btn" style="min-width:200px">

                    <input type="text" class="form-control input-sm " readonly name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" placeholder="ID/Nama Sales" id="SaANo" >

                  </div>

                  <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("sales/read") ?>/'+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>

            </div>

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Gudang</label>

              <div class="col-sm-9">

                <div class="input-group">

                  <div class="input-group-btn" style="min-width:200px">

                    <input type="text" class="form-control input-sm" readonly name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" placeholder="ID/Nama Gudang" id="GdKd">

                  </div>

                  <input type="text" class="form-control input-sm" name="gdnama" value="<?php echo $GdKd!=NULL?$GdNm:'' ?>" id="GdNama" readonly>

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>

                  </div>

                </div>

                <input type="hidden" name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">

              </div>

            </div>

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Alamat</label>

              <div class="col-sm-9">

                <textarea class="form-control input-sm" readonly name="po_alamat" required id="gdalamat" rows="3"><?php echo $RPAlmt ?></textarea>

              </div>

            </div>

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Keterangan</label>

              <div class="col-sm-9">

                <textarea class="form-control input-sm" readonly name="po_ket" required rows="3"><?php echo $RPKet ?></textarea>

              </div>

            </div>

          </div>

          <div class="col-sm-6">

            <div class="form-group">

              <div class="col-sm-3 control-label text-left"><label class="pointer" for="rp_manualso">Tipe SO</label></div>

              <div class="col-sm-9">

                <input disabled class="form-control input-sm" value="<?=$RPManualSO=='Y'? 'Manual' : 'Otomatis' ?>" />

              </div>

            </div>

            <!-- <div class="form-group so-man"> -->

              <!-- <label class="col-sm-3 control-label text-left">Nomor SO</label> -->

              <!-- <div class="col-sm-9"> -->

                <!-- <input disabled class="form-control input-sm" maxlength="10" name="rp_ketso" value="<?= $RPKetRefSO ?>" /> -->

              <!-- </div> -->

            <!-- </div> -->

            <div class="form-group so-aut">

              <label class="col-sm-3 control-label text-left">Nomor SO 1</label>

              <div class="col-sm-9">

                <input disabled class="form-control input-sm inp-autoso" name="rp_ketso1" value="<?= $RPKetRefSO1 ?>" />

              </div>

            </div>

            <div class="form-group so-aut">

              <label class="col-sm-3 control-label text-left">Nomor SO 2</label>

              <div class="col-sm-9">

                <input disabled class="form-control input-sm inp-autoso" name="rp_ketso2" value="<?= $RPKetRefSO2 ?>" />

              </div>

            </div>

            <div class="form-group so-aut">

              <label class="col-sm-3 control-label text-left">Nomor SO 3</label>

              <div class="col-sm-9">

                <input disabled class="form-control input-sm inp-autoso" name="rp_ketso3" value="<?= $RPKetRefSO3 ?>" />

              </div>

            </div>



            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Tag</label>

              <div class="col-sm-9">

                <input type="text" class="form-control input-sm" readonly name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $RPTag ?>" />

              </div>

            </div>

          </div>

        </div>

        <!-- /.tab-pane -->

        <div class="tab-pane row" style="margin: 0" id="tab2">

          <legend>Detail Produk </legend>

          <div class="panel-action" style="width: 50px; display: block; height: 110px; background: #eee; padding: 2px; float: left;">

            <button type="button" disabled class="btn btn-default btn-block btn-sm" title="Refresh"><i class="fa fa-plus-circle "></i></button>

            <button type="button" disabled class="btn btn-default btn-block btn-sm" title="Simpan Detail" style="color: #219c64;"><i class="fa fa-check "></i></button>

          </div>

          <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">

            <div class="form-group">

              <div class="input-group">

                <span class="input-group-addon"><strong>Produk : </strong></span>

                <div class="input-group-btn">

                  <button type="button" onclick="cari_produk()" class="btn btn-default btn-sm" title="Link Produk" style="border-radius: 7px 0 0 7px;" disabled><i class="fa fa-search"></i></button>

                </div>

                <input style="width: 30%" type="search" readonly class="form-control input-sm" name="produk" id="produk" autocomplete="off">

                <input style="width: 30%" type="search" readonly class="form-control input-sm" name="namaproduk" id="namaproduk">

                <input style="width: 20%" type="search" readonly class="form-control input-sm" name="merk" id="merk">

                <input style="width: 20%" type="search" readonly class="form-control input-sm" name="satuan" id="satuan">

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

            <div class="form-group">

              <div class="input-group">

                <span class="input-group-addon"><strong>QTY : </strong></span>

                <input placeholder="Qty" readonly type="text" class="form-control input-sm enter" name="qty" id="qty"/>



                <span class="input-group-addon"><strong>Seri : </strong></span>

                <input type="text" readonly class="form-control input-sm" name="seri" id="seri" style="width: 130px">



                <span class="input-group-addon ndelik"><strong>Harga Rp : </strong></span>

                <input type="text" readonly name="hrg_beli" id="hrg_beli" style="width: 130px" class="form-control input-sm currency text-right ndelik" value="0">

                <input type="hidden" name="qtybm" id="qtybm" value="0">

                <input type="hidden" name="hjknet" id="hjknet" value="0">

                <input type="hidden" name="pdfml" id="pdfml" value="N">

                <input type="hidden" name="inseq" id="inseq" value="0">



                <span class="input-group-addon ndelik"><strong>Disc:</strong></span>

                <input type="number" readonly max="100" name="dis1" id="dis1" class="form-control input-sm ndelik" value="0">

                <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">%</span>

                <input type="number" readonly max="100" name="dis2" id="dis2" class="form-control input-sm ndelik" value="0">

                <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">%</span>

                <input type="number" readonly max="100" name="dis3" id="dis3" class="form-control input-sm ndelik" value="0">

                <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">% Rp</span>

                <input type="text" readonly name="disrp" id="disrp" class="form-control input-sm currency ndelik" value="0">

              </div>

            </div>

          </div>

          <div class="form-group ndelik">

            <div class="input-group">

              <span class="input-group-addon"><strong>DPP : </strong></span>

              <input type="text" name="dpp" id="dpp" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

              <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>

              <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

              <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>

              <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

              <span class="input-group-addon"><strong>Nett Rp : </strong></span>

              <input type="text" name="nett" id="nett" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

            </div>

          </div>

          <div style="margin-top:15px;">

            <div class="table-responsive">

              <table class="table table-bordered " id="tbl_produk">

                <thead>

                  <tr>

                    <?php if(cek_akses('apvrp')=='1' || $code=='2') { ?>

                      <th class="text-center">Aprv</th>

                    <?php } ?>

                    <th class="text-center" width="30">No.</th>

                    <th class="text-center ndelik">Aksi</th>

                    <th class="text-center ndelik">Fml</th>

                    <th class="text-center">Kode Produk</th>

                    <th class="text-center">Nama Produk</th>

                    <th class="text-center">Merk</th>

                    <th class="text-center">Satuan</th>

                    <th class="text-center">Seri</th>

                    <th class="text-center ndelik">%1</th>

                    <th class="text-center ndelik">%2</th>

                    <th class="text-center ndelik">%3</th>

                    <th class="text-center ndelik">Disc Rp</th>

                    <th class="text-center ndelik">Nett</th>

                    <th class="text-center">Stok</th>

                    <th class="text-center">Qty</th>

                    <th class="text-center">BM</th>

                    <th class="text-center ndelik">Total</th>

                    <th class="text-center">SJ</th>

                  </tr>

                </thead>

                <tbody>

                </tbody>

              </table>

            </div>

          </div>

        </div>



        <div class="tab-pane row" style="margin: 0" id="tab3">

          <legend>Shortcut</legend>

          <div class="form-group">

            <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#POANo').val()),'_blank');">BM / Barang Masuk</button>

            <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo/create") ?>/'+$('#POANo').val().replace('/','_'),'_blank');">Buat Baru : BM / Barang Masuk</button>

          </div>

        </div>

      </div> 

    </div>

  </div>

  <div class="box-footer">

    <i>Terakhir diakses oleh : <strong><?= $RPLsUsrNm ?></strong> Pada <strong><?= last_tgl($RPLsUpd) ?></strong></i>

  </div>

</div>



<script type="text/javascript">

  $(function() {

    tampil_pd()



    <?php if($RPManualSO=='N') { ?>

      $('.so-aut').show()

      $('.so-man').hide()

    <?php } else { ?>

      $('.so-aut').hide()

      $('.so-man').show()

    <?php } ?>

  })



  function tampil_pd() {

    RPANo = $('#RPANo').val();

    $.ajax({

      url: site+"rptitik/get_produk_rp/read",

      type: "post",

      data: {'RPANo':RPANo}

    }).done(function (data) {

      $("#tbl_produk tbody").html(data)

      td_check()

    }).fail(function (jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+ textStatus, errorThrown)

      console.log(jqXHR)

    });

  }



  function td_check() {

    $(".td-apv").click(function(e) {

      var chk = $(this).find(".cb-apv").get(0);

      if(e.target != chk) {

        chk.checked = !chk.checked;

      }

    })

  }



  function edit_pdpo() {}



</script>

