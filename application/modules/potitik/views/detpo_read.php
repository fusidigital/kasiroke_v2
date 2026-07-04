      <div class="box box-danger">

        <div class="box-header">

          <p class="pull-right" style="max-width: 100%"><i class="fa fa-info-circle"></i> Catatan : Syarat penagihan ke <strong><u>Finance</u></strong> harap membawa <strong>Invoice/Faktur Asli, Surat Jalan Asli / Faktur Pajak Copy</strong></p>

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

        <div class="box-body">

          <section class="col-md-6">

            <div class="form-group col-md-12">

              <label for="char">PO#</label>

              <input type="text" class="form-control input-sm" disabled name="POANo" id="POANo" placeholder="Nomor PO" value="<?php echo $POANo ?>" />

            </div>

            <div class="form-group">

              <div class="col-md-3">

                <label for="varchar">ID Supplier</label>

                <input type="text" class="form-control input-sm" disabled required name="id_sup" id="id_sup" placeholder="ID Supplier" value="<?php echo $SpANo ?>" />

              </div>

              <div class="col-md-9">

                <label for="varchar">Supplier</label>

                <div class="input-group">

                  <input type="text" class="form-control input-sm" disabled name="nama_sup" id="nama_sup" placeholder="Nama Supplier" value="<?php echo $SpNm ?>" />

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#id_sup').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>

            </div>

          </section>

          <section class="col-md-3">

            <div class="form-group">

              <label for="char">Tanggal</label>

              <input type="text" class="form-control input-sm" disabled name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />

            </div>

            <div class="form-group">

              <label for="char">Tag</label>

              <input type="text" class="form-control input-sm" disabled name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $POTag ?>" />

            </div>

          </section>

          <section class="col-md-3">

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

              <div class="form-group">

                <label class="col-sm-3 control-label text-left <?= $text_aprove ?>"> Approve</label>

                <div class="col-sm-9">

                  <div class="input-group" style="width: 100%">

                    <div class="input-group-btn" style="width: 135px">

                      <input type="text" name="poapptime" id="poapptime" readonly class="form-control input-sm <?= $text_aprove ?>" value="<?= $poapptimedir==""?"Pending":last_tgl($poapptimedir) ?>">

                      <input type="hidden" name="poapptimestore" id="poapptimestore" value="<?= $poapptimestore==""?"Pending":$poapptimestore ?>">

                      <input type="hidden" name="poapptimemp" id="poapptimemp" value="<?= $poapptimemp==""?"Pending":last_tgl($poapptimemp) ?>">

                      <input type="hidden" name="poapptimedir" id="poapptimedir" value="<?= $poapptimedir==""?"Pending":last_tgl($poapptimedir) ?>">

                      <input type="hidden" name="poapptimemd" id="poapptimemd" value="<?= last_tgl($poapptime)==""?"Pending":last_tgl($poapptime) ?>">

                    </div>

                    <input type="text" name="poappusr" id="poappusr" readonly class="form-control input-sm <?= $text_aprove ?>" value="<?= $nmAprove!=""?"Oleh: ".$nmAprove:"" ?>">

                  </div>

                </div>

              </div>

            <div class="form-group">

              <label for="char">Status</label>

              <input type="text" readonly class="form-control input-sm sts" name="po_status" id="po_status" value="<?php echo $status_bm ?>">

            </div>

            <div class="form-group">

              <label for="char">Total</label>

              <div class="input-group">

                <span class="input-group-addon">Rp</span>

                <input type="text" id="total_po" disabled class="form-control input-sm text-right" name="po_total" id="po_total" >

              </div>

            </div>

<?php

if($POAlsnLU!=''){	

?>

<div class="form-group">

          <label class="col-sm-3 control-label text-left">Alasan Lock / Unlock</label>

              <div class="col-sm-9">

              <textarea class="form-control input-sm" name="po_alsnLU" id="po_alsnLU" readonly rows="3"><?php echo $POAlsnLU ?></textarea>

              </div>

        </div>

<?php } ?>

          </section>



          <div class="nav-tabs-custom col-md-12">

            <ul class="nav nav-tabs">

              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>

              <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>

            </ul>

            <div class="tab-content">

              <!-- /.tab-pane -->

              <div class="tab-pane row" style="margin:0" id="tab1">

                <legend>Keterangan PO</legend>

                <div class="form-group">

                  <label class="checkbox-inline"><input type="checkbox" disabled name="memo" id="memo"  value="1" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>

                  <label class="checkbox-inline"><input type="checkbox" disabled name="pajangan" id="pajangan"  value="1" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan</label>

                  <label class="checkbox-inline form-inline">

                    <input type="checkbox" name="booking" disabled id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 

                    Booking: <input type="text" disabled name="po_book_tgl" id="book_tgl" class="form-control input-sm date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">

                  </label>

                </div>

                <div class="form-group">

                  <div class="col-md-9">

                    <label class="control-label">Sales</label>

                    <div class="input-group">

                      <div class="input-group-btn" style="min-width:200px">

                        <input type="text" class="form-control input-sm" disabled name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" placeholder="ID/Nama Sales" id="SaANo">

                      </div>

                      <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>

                      <div class="input-group-btn">

                        <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-sm btn-default" title="Link Sales"><i class="fa fa-link"></i></button>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="form-group">

                  <div class="col-md-9">

                    <label class="control-label">Gudang</label>

                    <div class="input-group">

                      <input type="text" class="form-control input-sm" disabled required name="GdKd" id="GdKd" placeholder="Ketik ID gudang atau nama gudang min 2 digit" value="<?php echo $GdKd.' - '.$GdNm ?>" />

                      <div class="input-group-btn">

                        <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdKd').val(),'_blank');" class="btn btn-sm btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

                      </div>

                    </div>

                  </div>

                  <div class="col-md-3">

                    <label class="control-label">ID Gudang</label>

                    <input type="text" disabled class="form-control input-sm" required name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">

                  </div>

                </div>

                <div class="form-group">

                  <div class="col-md-9">

                   <label class="control-label">Alamat</label>

                   <textarea class="form-control" disabled name="po_alamat" required id="gdalamat" rows="3"><?php echo $POAlmt ?></textarea>

                 </div>

                 <div class="col-md-3">

                   <label class="control-label">Keterangan Nomor SO</label>

                   <textarea class="form-control" disabled name="po_ketso" rows="3"><?php echo $POKetRefSO ?></textarea>

                 </div>

               </div>

               <div class="form-group">

                <div class="col-md-9">

                  <label class="control-label">Keterangan</label>

                  <textarea class="form-control" disabled name="po_ket" required rows="3"><?php echo $POKet ?></textarea>

                </div>

              </div>

              <div class="form-group">

                <div class="col-md-9">

                  <label class="control-label">Sopir</label>

                  <input type="text" class="form-control input-sm" disabled name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />

                </div>

              </div>

              <div class="form-group">

                <div class="col-md-9">

                  <label class="control-label">Stat</label>

                  <input type="text" class="form-control input-sm" disabled name="POStat" id="POStat"  value="<?php echo $POStat ?>" />

                </div>

              </div>

            </div>

            <!-- /.tab-pane -->

            <div class="tab-pane active row" style="margin:0" id="tab2">

              <div class="form-group">
                <?php 
                  if($POLampiranFoto != ''){
                    ?>
                    
                    <a class="btn btn-info btn-sm" target="_blank" href="<?php echo base_url($POLampiranFoto) ?>">Lihat Lampiran</a>
                    <?php
                  }
                  
                  ?>
              </div>

              <legend>Detail Produk</legend>

              <div class="datatable col-md-12">

                <div class="table-responsive">

                  <table class="table table-bordered " id="tbl_produk">

                    <thead>

                      <tr>

                        <th>No</th>

                        <th class="text-center">Formula</th>

                        <th class="text-center">Kode Produk</th>

                        <th class="text-center">Nama Produk</th>

                        <th class="text-center">Merk</th>

                        <th class="text-center">Satuan</th>

                        <th class="text-center">Seri</th>

                        <?php if (cek_akses('hpp')){ ?>

                          <th class="text-center">%1</th>

                          <th class="text-center">%2</th>

                          <th class="text-center">%3</th>

                          <th class="text-center">Disc Rp</th>

                          <th class="text-center">Nett</th>

                        <?php } ?>

                        <th class="text-center">Qty</th>

                        <th class="text-center">BM</th>

                        <?php if (cek_akses('hpp')){ ?>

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



            <!-- <tab 3> -->

            <div class="tab-pane row" style="margin:0" id="tab3">

              <legend>Shotcut</legend>

              <div class="form-group">

                <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#POANo').val()),'_blank');">Link BM / Barang Masuk</button>

                <!-- <button type="button" class="btn btn-danger" onclick="sortcut()">Buat Baru : BM / Barang Masuk</button> -->

              </div>

            </div>

            <end tab>

          </div> <konten>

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

  </section>



  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>



  <script type='text/javascript'>

    var site = "<?php echo site_url();?>";

    //var locale = navigator.language || navigator.userLanguage;

    var locale = "en-US";



    $(function() {

      tampil_pd();

      init();

    });



    function init() {

      $('input.currency').change(function(event) {

        if(event.which >= 37 && event.which <= 40) return;

        $(this).val(function(index, value) {

          if (value=='') {return '0';}

          else

            return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});

        });

      });

    }



    function tampil_pd() {

      POANo = $('#POANo').val();

      $.ajax({

        url: site+"potitik/get_produk_po/read",

        type: "post",

        data: {'POANo':POANo}

      })

      .done(function (data){

        $("#tbl_produk tbody").html(data);

        $(".edt").hide();

        $(".sp").show();

        hitung_total_po();

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.log("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      });

    }



    function hitung_total_po() {

      row = $('#tbl_produk tbody>tr');

      total = 0;

      for (var i = 0; i < row.length; i++) {

        hrg = $($(row[i]).find("td")[14]).text();

        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));

        total += isNaN(hrg)?0:hrg;

      }

      $("#total_po").val(total.toLocaleString(locale, {minimumFractionDigits: 2}));

    }



    function sortcut() {

      if ($('#btnstslock').val()=="Y") {

        showMsg('Peringatan','PO sudah di lock, tidak dapat di bm');

      } else{

        window.open('<?php echo site_url("bmrefpo/create") ?>/'+$('#POANo').val().replace('/','_'),'_blank');

      }

    }



  </script>

