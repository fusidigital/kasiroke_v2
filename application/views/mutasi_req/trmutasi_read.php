<div class="box box-primary">

  <div class="box-body">

    <?php if($RefMu!='') { ?>

      <div style="margin-bottom: 12px;">

        <span style="font-size: 14px">Permintaan ini sudah dibuatkan Mutasi dengan Nomor : <a href="<?php echo base_url('mutasi/?q='.$RefMu) ?>" target='_blank'><?php echo $RefMu ?></a></span>

      </div>

    <?php } ?>

    <div class="form-horizontal">

      <input type="hidden" id="MuANo" value="<?=$RefMu?>">

      <div class="col-md-6">

        <div class="form-group">

          <label class="control-label text-left col-sm-3">Perm Mutasi #</label>

          <div class="col-sm-4">

            <input type="text" class="form-control input-sm"  name="RMuANo" id="RMuANo" placeholder="Nomor Perm Mutasi" value="<?php echo $RMuANo; ?>" readonly>

          </div>  

          <label class="control-label col-sm-2">Tanggal : <span class="msg text-danger"></span></label>

          <div class="col-sm-3">

            <input type="text" class="form-control input-sm" name="RMuTgl" id="RMuTgl" placeholder="Tanggal Mutasi" value="<?php echo $RMuTgl; ?>" readonly>

          </div>

        </div>

        <div class="form-group">

          <label class="control-label text-left col-sm-3">Gudang Sumber</label>

          <div class="col-sm-9">

            <div class="input-group">

              <div class="input-group-btn" style="min-width:150px">

                <input type="text" class="form-control input-sm " name="GdKd1" readonly value="<?php echo $GdKd1!=NULL?$GdKd1:'' ?>" placeholder="ID/Nama Gudang" id="GdKd1">

              </div>

              <input type="hidden" class="form-control input-sm" name="GdANo1" id="GdANo1" value="<?php echo $GdANo1 ?>">

              <input type="text" class="form-control input-sm" name="GdNama1" value="<?php echo $GdKd1!=NULL?$GdNm1:'' ?>" id="GdNama1" readonly>

              <div class="input-group-btn">

                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo1').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

              </div>

            </div>

          </div>

        </div>

        <div class="form-group">

          <label class="control-label text-left col-sm-3">Gudang Tujuan</label>

          <div class="col-sm-9">

            <div class="input-group">

              <div class="input-group-btn" style="min-width:150px">

                <input type="text" class="form-control input-sm " name="GdKd2" readonly value="<?php echo $GdKd2 ?>" placeholder="Gudang" id="GdKd2">

              </div>

              <input type="hidden" class="form-control input-sm" name="GdANo2" id="GdANo2" value="<?php echo $GdANo2 ?>">

              <input type="text" class="form-control input-sm" name="GdNama2" value="<?php echo $GdKd2!=NULL?$GdNm2:'' ?>" id="GdNama2" readonly>

              <div class="input-group-btn">

                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo2').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

              </div>

            </div>

          </div>

        </div>

      </div>

      <!-- Colom 2 -->

      <div class="col-md-6">

        <div class="form-group">

          <label class="control-label text-left col-sm-3">Requester</label>

          <div class="col-sm-9">

            <input type="text" class="form-control input-sm" name="SaNm" id="SaNm" value="<?php echo $SaNm; ?>" readonly>

          </div>   

        </div>

        <div class="form-group">
          <label class="control-label text-left col-sm-3">Status</label>
          <div class="col-sm-5">
            <select class="form-control input-sm text-left" name="StsReq" id="StsReq" readonly>
              <option value="" <?=$StsReq=='' ? 'selected' : '' ?> ></option>
              <option value="BWL" <?=$StsReq=='STOK' ? 'selected' : '' ?> >STOK</option>
              <option value="KIRIM" <?=$StsReq=='DISPLAY' ? 'selected' : '' ?> >DISPLAY</option>
              <option value="DOAMBIL" <?=$StsReq=='DOAMBIL' ? 'selected' : '' ?> >DO AMBIL</option>
            </select>
          </div>   
        </div>

        <div class="form-group">

          <label class="control-label text-left col-sm-3">Keterangan <span class="msg text-danger"></span></label>

          <div class="col-sm-9">

            <textarea class="form-control input-sm" name="RMuKet" rows="3" readonly><?php echo $RMuKet ?></textarea>

          </div>  

        </div>

      </div>

    </div>



    <div class="nav-tabs-custom col-md-12" id="do_tab">

      <ul class="nav nav-tabs">

        <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Produk</a></li>

      </ul>

      <div class="tab-content" style="border: 1px solid #ddd">

        <div class="tab-pane active" id="tab1">

          <div class="table-responsive">

            <table class="table table-bordered " id="tbl_produk">

              <thead>

                <tr>

                  <th class="text-center">No</th>

                  <th class="text-center">Nomor Produk</th>

                  <th class="text-center">Nama Produk</th>

                  <th class="text-center">Merk</th>

                  <th class="text-center">Satuan</th>

                  <th class="text-center">Seri</th>

                  <th class="text-center">Qty</th>

                </tr>

              </thead>

              <tbody>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

                <td class="text-center">&nbsp;</td>

              </tbody>

            </table>

          </div>

        </div>

      </div>

    </div>

    <div class="box-footer">
      <div class="col-sm-4">
        <div class="col-sm-6">
          Akses Terakhir : <br><?php echo $user.' '.last_tgl($tgl); ?>
        </div>
        <div class="col-sm-6 text-right">
        <?php

        if(empty($RMDibuatOleh)){
          $usrnm_buat = "";
          $tglBuat = "";
          $jamBuat = "";
          $jam = "";
          $mnt = "";
        }else{
          $pch1 = explode("-", $RMDibuatOleh);
          $usrnm_buat = get_usrnm($pch1[1]);
          $tglBuat = substr($pch1[0],0,8);
          $jamBuat = substr($pch1[0],8,11);
          $jam = substr($jamBuat,0,2);
          $mnt = substr($jamBuat,2,4);
        }
        
        ?>
        <p>Dibuat : <b><?= $usrnm_buat ?></b> <br> Pada : <b><?= tgl($tglBuat)." " . $jam.":".$mnt ?></b> </p>
        </div>  
      </div>

      <div class="col-sm-8">
        <div class="col-sm-4 text-right">
        <?php
        if(empty($RMApprvSatu)){
          $usrnm_buat2 = "";
          $tglBuat2 = "";
          $jamBuat2 = "";
          $jam2 = "";
          $mnt2 = "";
        }else{
          $pch2 = explode("-", $RMApprvSatu);
          $usrnm_buat2 = get_usrnm($pch2[1]);
          $tglBuat2 = substr($pch2[0],0,8);
          $jamBuat2 = substr($pch2[0],8,11);
          $jam2 = substr($jamBuat2,0,2);
          $mnt2 = substr($jamBuat2,2,4);
        } 
        
        ?>
          <p>Diapprove Head Store : <b><?= $usrnm_buat2 ?></b> <br> Pada : <b><?= tgl($tglBuat2)." " . $jam2.":".$mnt2 ?></b> </p>
        </div>
        <div class="col-sm-4 text-right">
        <?php
        if(empty($RMApprvDua)){
          $usrnm_buat3 = "";
          $tglBuat3 = "";
          $jamBuat3 = "";
          $jam3 = "";
          $mnt3 = "";
        }else{
          $pch3 = explode("-", $RMApprvDua);
          $usrnm_buat3 = get_usrnm($pch3[1]);
          $tglBuat3 = substr($pch3[0],0,8);
          $jamBuat3 = substr($pch3[0],8,11);
          $jam3 = substr($jamBuat3,0,2);
          $mnt3 = substr($jamBuat3,2,4);
        } 
        
        ?>

        <p>Diapprove Head Gudang Sumber : <b><?= $usrnm_buat3 ?></b> <br> Pada : <b><?= tgl($tglBuat3)." " . $jam3.":".$mnt3 ?></b> </p>
        </div>
        <div class="col-sm-4 text-right">
        <?php
        if(empty($RMApprvTiga)){
          $usrnm_buat4 = "";
          $tglBuat4 = "";
          $jamBuat4 = "";
          $jam4 = "";
          $mnt4 = "";
        }else{
          $pch4 = explode("-", $RMApprvTiga);
          $usrnm_buat4 = get_usrnm($pch4[1]);
          $tglBuat4 = substr($pch4[0],0,8);
          $jamBuat4 = substr($pch4[0],8,11);
          $jam4 = substr($jamBuat4,0,2);
          $mnt4 = substr($jamBuat4,2,4);
        } 
        
        ?>

        
        
        </div>
      </div>
      
    </div>

  </div>



  <script type="text/javascript">

    var site = "<?php echo site_url();?>";

    tampil_pd()

    function tampil_pd() {

      RMuANo = $('#RMuANo').val()

      if(RMuANo!='') {

        $.ajax({

          url: site+"mutasi_req/get_produk/read",

          type: "post",

          data: {'RMuANo':RMuANo}

        }).done(function (data){

          $("#tbl_produk tbody").html(data)

          $(".edt").hide()

          $(".sp").show()

        }).fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown)

        })

      }

    }

  </script>