<style type="text/css">

  .input-group-addon {

    padding: 5px 5px;

    font-size: 12px;

  }

</style>

<div class="box box-primary">

  <div class="box-header">

    <?php

    $locked = ($POLock=="Y"?"":"display:none;");

    if ($POLock=="Y") {

      echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";

    } else {

      echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";

    }

    ?>

    <button type="button" id="btnstslock" value="<?php echo $POLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>

  </div>

  <div class="box-body form-horizontal">

    <div class="row no-margin">

      <div class="form-group col-sm-5">

        <label class="col-sm-2 control-label text-left">PO#</label>

        <div class="col-sm-10">

          <input type="text" class="form-control input-sm" readonly name="POANo" id="POANo" placeholder="AUTO" value="<?php echo $POANo ?>" />

        </div>

      </div>

      <div class="form-group col-sm-1">

        <label class="checkbox-inline">

          <input type="checkbox" disabled name="pajangan" id="pajangan" value="Y" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan

        </label>

      </div>

      <div class="form-group col-sm-2">

        <label class="col-sm-5 control-label text-left">Tanggal</label>

        <div class="col-sm-7  ">

          <input type="text" readonly class="form-control input-sm" name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />

        </div>

      </div>

      <div class="col-sm-4">

        <div class="form-group">

          <?php 

                  $last_dtaprove='';$last_nmaprove='';

                  $nmAprove=''; $tglAprove = '';

                  $nmMd='';$tglMd='';

                  $text_aprove='text-red';

                  if($poapptimedir!=""){

                    $exdir=explode('-',$poapptimedir);

                    $text_aprove='text-green';

                    if(count($exdir)==3){

                      $last_dtaprove=$exdir[1];

                      $tglAprove = substr($exdir[1],-2).'/'.substr($exdir[1],4,2).'/'.substr($exdir[1],0,4) ;

                      $last_nmaprove=$exdir[2];

                      $nmAprove =$exdir[2];

                    }else{

                      $last_dtaprove=$exdir[0];

                      $tglAprove = last_tgl($exdir[0]);

                      $last_nmaprove=$exdir[1];

                      $nmAprove =$exdir[1];

                    }

                    

                  }

                  //$poappusr

                ?>

          <label class="col-sm-3 control-label text-left <?=$text_aprove?>">Approve</label>

          <div class="col-sm-9">

            <div class="input-group" style="width: 100%">

              <div class="input-group-btn" style="width: 135px">

                

                <input type="text" name="poapptime" id="poapptime" readonly class="form-control input-sm <?=$text_aprove?>" value="<?= $tglAprove==""?"Pending":$tglAprove ?>">

                <input type="hidden" name="poapptimestore" id="poapptimestore" value="<?= last_tgl($poapptimestore)==""?"Pending":last_tgl($poapptimestore) ?>">

                <input type="hidden" name="poapptimemp" id="poapptimemp" value="<?= last_tgl($poapptimemp)==""?"Pending":last_tgl($poapptimemp) ?>">

                <input type="hidden" name="poapptimedir" id="poapptimedir" value="<?= last_tgl($poapptimedir)==""?"Pending":last_tgl($poapptimedir) ?>">

                <input type="hidden" name="poapptimemd" id="poapptimemd" value="<?= last_tgl($poapptime)==""?"Pending":last_tgl($poapptime) ?>">

              </div>

              <input type="text" name="poappusr" id="poappusr" readonly class="form-control input-sm <?=$text_aprove?>" value="<?= $nmAprove!=""?"Oleh: ".$nmAprove:"" ?>">

            </div>

          </div>

        </div>

      </div>

    </div>



    <div class="row no-margin">

      <div class="form-group col-sm-5">

        <?php if(cek_akses('spls')=='1'){ ?>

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

        <input type="hidden" name="po_konsy" id="sp_konsy" value="<?php echo $POKonsy ?>">

        <?php } ?>

      </div>

      <div class="col-sm-3">

        <div class="form-group">

          <label class="col-sm-3 control-label text-left">Status</label>

          <div class="col-sm-9">

            <input type="text" readonly class="form-control input-sm sts" name="po_status" id="po_status" value="<?php echo $status_bm ?>">

          </div>

        </div>

      </div>

      <div class="col-sm-3 col-sm-offset-1">

        <?php if(cek_akses('spls')=='1'){ ?>

        <div class="form-group">

          <label class="col-sm-3 control-label text-left">Total</label>

          <div class="input-group">

            <span class="input-group-addon">Rp</span>

            <input type="text" id="total_po" readonly class="form-control input-sm text-right" name="po_total" id="po_total" >

          </div>

        </div>

        <?php } 

	if($POAlsnLU!=''){	

?>

<div class="form-group">

          <label class="col-sm-3 control-label text-left">Alasan Lock / Unlock</label>

              <div class="col-sm-9">

              <textarea class="form-control input-sm" name="po_alsnLU" id="po_alsnLU" readonly rows="3"><?php echo $POAlsnLU ?></textarea>

              </div>

        </div>

<?php } ?>

      </div>







    </div>



    <div class="nav-tabs-custom no-margin" id="po_tab">

      <ul class="nav nav-tabs">

        <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

        <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>

        <?php if ($button!="Simpan"): ?>

          <?php if(cek_akses('apvpostr')!='1'){ ?>

          <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>

          <?php } ?>

        <?php endif ?>

      </ul>

      <div class="tab-content">

        <!-- /.tab-pane -->

        <div class="tab-pane active row" style="margin: 0" id="tab1">

          <div class="col-sm-6">

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Sales</label>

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

                <textarea class="form-control input-sm" readonly name="po_alamat" required id="gdalamat" rows="3"><?php echo $POAlmt ?></textarea>

              </div>

            </div>

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">MD</label>

              <div class="col-sm-9">

                <input type="text" class="form-control input-sm" readonly name="po_sopir" id="po_sopir" value="<?php echo $POSopir ?>" />

              </div>

            </div>

          </div>

          <div class="col-sm-6">

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Ket Nomor SO</label>

              <div class="col-sm-9">

                <input class="form-control input-sm" readonly name="po_ketso" value="<?php echo $POKetRefSO ?>">

              </div>

            </div>

            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Keterangan</label>

              <div class="col-sm-9">

                <textarea class="form-control input-sm" readonly name="po_ket" required rows="3"><?php echo $POKet ?></textarea>

              </div>

            </div>



            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Tag</label>

              <div class="col-sm-9">

                <input type="text" class="form-control input-sm" readonly name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $POTag ?>" />

              </div>

            </div>



            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Stat</label>

              <div class="col-sm-9">

                <input type="text" class="form-control input-sm" readonly name="POStat" id="POStat" value="<?= $POStat ?>" />

              </div>

            </div>



            <div class="form-group">

              <label class="col-sm-3 control-label text-left">Alasan Approve</label>

              <div class="col-sm-9">

                <textarea class="form-control" name="POAppKet" id="POAppKet" rows="3" readonly><?php echo $POAppKet ?></textarea>

              </div>

            </div>

          </div>

        </div>

        <!-- /.tab-pane -->

        <div class="tab-pane row" style="margin: 0" id="tab2">

          <legend>Detail Produk </legend>

          <div class="panel-action" style="width: 50px;

          display: block;

          height: 110px;

          background: #eee;

          padding: 2px;

          float: left;">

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

              <?php if(cek_akses('spls')=='1'){ ?>

              <span class="input-group-addon"><strong>Harga Rp : </strong></span>

              <input type="text" readonly name="hrg_beli" id="hrg_beli" style="width: 130px" class="form-control input-sm currency text-right" value="0">

              <?php } ?>

              <input type="hidden" name="qtybm" id="qtybm" value="0">

              <input type="hidden" name="hjknet" id="hjknet" value="0">

              <input type="hidden" name="pdfml" id="pdfml" value="N">

              <input type="hidden" name="inseq" id="inseq" value="0">

              <?php if (cek_akses('hpp')=='1'){ if(cek_akses('spls')=='1'){ ?>

              <span class="input-group-addon"><strong>Disc:</strong></span>

              <input type="number" readonly max="100" name="dis1" id="dis1" class="form-control input-sm" value="0">

              <span class="input-group-addon" style="background: #eeeeee;border: none;">%</span>

              <input type="number" readonly max="100" name="dis2" id="dis2" class="form-control input-sm" value="0">

              <span class="input-group-addon" style="background: #eeeeee;border: none;">%</span>

              <input type="number" readonly max="100" name="dis3" id="dis3" class="form-control input-sm" value="0">

              <span class="input-group-addon" style="background: #eeeeee;border: none;">% Rp</span>

              <input type="text" readonly name="disrp" id="disrp" class="form-control input-sm currency" value="0">

              <?php } } ?>

            </div>

          </div>

        </div>

        <div class="form-group">

          <?php if(cek_akses('spls')=='1'){ ?>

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

          <?php } ?>

        </div>

        <div class="form-group">
          <?php 
          if($POLampiranFoto != ''){
            ?>
            <?php if(cek_akses('lmprpo')=='1'){ ?>
            <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($POLampiranFoto) ?>">Lihat Lampiran</a>
             <?php } ?>

            <?php
          }
          
          ?>
        </div>

        <div style="margin-top:15px;">

          <div class="table-responsive">

            <table class="table table-bordered " id="tbl_produk">

              <thead>

                <tr>

                  <th class="text-center" width="30">No.</th>

                  <th class="text-center" style="display: none">Aksi</th>

                  <th class="text-center">Fml</th>

                  <th class="text-center">Kode Produk</th>

                  <th class="text-center">Nama Produk</th>

                  <th class="text-center">Merk</th>

                  <th class="text-center">Satuan</th>

                  <th class="text-center">Seri</th>

                  <?php if(cek_akses('spls')=='1'){ ?>

                  <th class="text-center">%1</th>

                  <th class="text-center">%2</th>

                  <th class="text-center">%3</th>

                  <th class="text-center">Disc Rp</th>

                  <th class="text-center">Nett</th>

                  <?php } ?>

                  <th class="text-center">Qty</th>

                  <th class="text-center">BM</th>

                  <?php if(cek_akses('spls')=='1'){ ?>

                  <th class="text-center">Total</th>

                  <?php } ?>

                  <th class="text-center">SJ</th>

                </tr>

              </thead>

              <tbody>

              </tbody>

            </table>

          </div>

        </div>

      </div>

      <?php if(cek_akses('apvpostr')!='1'){ ?>

      <div class="tab-pane row" style="margin: 0" id="tab3">

        <legend>Shortcut</legend>

        <div class="form-group">

          <?php if($tglAprove!=""){ ?>

            <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#POANo').val()),'_blank');">BM / Barang Masuk</button>

            <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo/create") ?>/'+$('#POANo').val().replace('/','_'),'_blank');">Buat Baru : BM / Barang Masuk</button>

          <?php } ?>

        </div>

      </div>

      <?php } ?>

    </div> 

  </div>

</div>

<div class="box-footer">

  <div class="col-sm-4">

    

    <div class="col-sm-6">

      <i>Terakhir diakses oleh : <strong><?= $POLsUsrNm ?></strong> <br />Pada <strong><?= last_tgl($POLsUpd) ?></strong></i>

    </div>

    <div class="col-sm-6 text-right">

      <?php 

        if($poapptimedibuat!=""){

          $exstr=explode('-',$poapptimedibuat);

          $idBuat=$exstr[0];

          $nmBuat=$exstr[1];

          echo 'Dibuat : <b>'.$nmBuat.'</b><br />Pada : <b>'.$POTgl.'</b>';

        }

      ?>

    </div>

  </div>

  <div class="col-sm-8">

    <div class="col-sm-4 text-right">

      <?php echo ($poapptime!='')?'Diapprove SPV MD : <b>'.$poappusr.'</b><br />Pada : <b>'.last_tgl($poapptime).'</b>':''; ?>

    </div>

    <div class="col-sm-4 text-right">

      <?php 

        if($poapptimestore!=""){

          $exstr=explode('-',$poapptimestore);

          $dtaproveStore=$exstr[0];

          $nmaproveStore=$exstr[1];

          echo 'Diapprove Store : <b>'.$nmaproveStore.'</b><br />Pada : <b>'.last_tgl($dtaproveStore).'</b>';

        }

       ?>

    </div>

    <div class="col-sm-4 text-right">

      <?php 

        if($poapptimemp!=""){

          $exmp=explode('-',$poapptimemp);

          $dtaproveMp=$exmp[0];

          $nmaproveMp=$exmp[1];

                  

          echo 'Diapprove Exc MP : <b>'.$nmaproveMp.'</b><br />Pada : <b>'.last_tgl($dtaproveMp).'</b>';

        } 

      ?>

    </div>

  </div>

</div>

</div>



<script type="text/javascript">

  $(document).ready(function() {

    tampil_pd();

  });



  function tampil_pd() {

    POANo = $('#POANo').val();

    $.ajax({

      url: site+"po/get_produk_po/read",

      type: "post",

      data: {'POANo':POANo}

    })

    .done(function (data){

      $("#tbl_produk tbody").html(data);

      hitung_total_po();

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }



  function hitung_total_po(){

    row = $('#tbl_produk tbody>tr');

    total = 0;

    for (var i = 0; i < row.length; i++) {

      hrg = $($(row[i]).find("td")[15]).text();

      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));

      total += isNaN(hrg)?0:hrg;

    }

    $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 0}));

  }

</script>

