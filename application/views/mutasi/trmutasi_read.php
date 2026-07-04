<div class="box box-primary">
  <div class="box-body">
    <div class="form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label text-left col-sm-3">Mutasi #</label>
          <div class="col-sm-4">
            <input type="text" class="form-control input-sm"  name="MuANo" id="MuANo" placeholder="Nomor Mutasi" value="<?php echo $MuANo; ?>" readonly>
          </div>  
          <label class="control-label col-sm-2">Tanggal : <span class="msg text-danger"></span></label>
          <div class="col-sm-3">
            <input type="text" class="form-control input-sm" name="MuTgl" id="MuTgl" placeholder="Tanggal Mutasi" value="<?php echo $MuTgl; ?>" readonly>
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
              <input type="text" class="form-control input-sm" name="GdNama2" value="<?php echo $GdKd2 ?>" id="GdNama2" readonly>
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo2').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label text-left col-sm-3">Requester</label>
          <div class="col-sm-9">
            <input type="text" readonly class="form-control input-sm" name="SaNm" value="<?php echo $SaNm ?>" placeholder="" id="SaNm">
          </div>
        </div>
      </div>
      <!-- Colom 2 -->
      <div class="col-md-6">
        <div class="form-group">
          <label class="control-label text-left col-sm-3 red">Tgl Konfirmasi <span class="msg text-danger"></span></label>
          <div class="col-sm-4">
            <input readonly type="text" class="form-control input-sm text-red" name="MuKonfTgl" id="MuKonfTgl" value="<?php echo $MuKonfTgl==""?"BELUM KONFIRMASI":$MuKonfTgl; ?>">
          </div>  
          <div class="col-sm-5">
            <input readonly type="text" class="form-control input-sm text-red" name="MuKonfUsr" id="MuKonfUsr" value="<?php echo $MuKonfUsr; ?>">
          </div>  
        </div>
        <div class="form-group">
          <label class="control-label text-left col-sm-3">Keterangan <span class="msg text-danger"></span></label>
          <div class="col-sm-9">
            <textarea class="form-control input-sm" name="MuKet" rows="3" readonly><?php echo $MuKet ?></textarea>
          </div>  
        </div>
        <div class="form-group">
          <label class="control-label text-left col-sm-3">Sopir</label>
          <div class="col-sm-9">
            <input type="text" readonly class="form-control input-sm" name="MuSopir" value="<?php echo $MuSopir ?>" placeholder="" id="MuSopir">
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
      <p class="pull-right">
        Akses Terakhir : <?php echo $user.' '.last_tgl($tgl); ?>
      </p>
    </div>
  </div>

  <script type="text/javascript">
    var site = "<?php echo site_url();?>";

    tampil_pd();
    function tampil_pd() {
      MuANo = $('#MuANo').val();
      if (MuANo!='') {
        $.ajax({
          url: site+"mutasi/get_produk/read",
          type: "post",
          data: {'MuANo':MuANo}
        })
        .done(function (data){
          $("#tbl_produk tbody").html(data);
          $(".edt").hide();
          $(".sp").show();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }
    }
  </script>