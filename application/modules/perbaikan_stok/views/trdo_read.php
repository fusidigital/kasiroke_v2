<div class="box box-danger">
  <div class="box-body">
    <section class="col-md-6">
      <input type="hidden" id="final" value="<?php echo $final; ?>" />
      <div class="col-md-9">
        <label>Ref. SO</label>
        <div class="input-group">
          <input type="search" class="form-control" readonly name="so" id="so" value="<?php echo $so; ?>" />
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#so').val(),'_blank');" class="btn btn-default" title="Link SO"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="col-md-9">
        <label>DO# <?php echo form_error('DOANo') ?></label>
        <input type="hidden" name="doprint" id="doprint" value="<?php echo $doprint ?>">
        <input readonly type="text" class="form-control" name="DOANo" id="DOANo" value="<?php echo $DOANo; ?>" />
      </div>
      <div class="col-md-3">
        <label for="char">Tanggal DO <?php echo form_error('DOTgl') ?></label>
        <input type="text" class="form-control date" readonly name="DOTgl" id="DOTgl" value="<?php echo $DOTgl; ?>" />
      </div>
      <div class="col-md-12">
        <label class="control-label">Gudang</label>
        <div class="input-group">
          <div class="input-group-btn" style="min-width:120px">
            <input type="text" class="form-control " readonly name="GdKd" value="<?php echo $GdKd ?>" id="GdKd">
          </div>
          <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
          <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
    </section>

    <section class="col-md-offset-4 col-md-2">
      <div class="col-md-12">
        <label for="char">Tanggal BK <?php echo form_error('DOTglBK') ?></label>
        <input type="text" class="form-control date" readonly name="DOTglBK" id="DOTglBK" value="<?php echo $DOTglBK; ?>" />
      </div>
    </section>
    <section class="col-md-offset-4 col-md-2">
      <div class="col-md-12">
        <label for="char">Status Lunas</label>
        <input type="text" class="form-control date" readonly value="<?php echo $lunas; ?>" style="color: red" />
      </div>
    </section>

    <div class="nav-tabs-custom col-md-12">
      <ul class="nav nav-tabs">
        <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="true">Info Produk</a></li>
      </ul>
      <div class="tab-content bg">
        <div class="tab-pane row" style="margin: 0" id="tab1">
          <div class="form-horizontal">
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Sopir</label>
              <div class="col-md-2">
                <input type="text" readonly class="form-control" id="DONmSopir" name="DONmSopir" value="<?php echo $DONmSopir ?>" >
              </div>
              <div class="col-md-5">
                <label class="checkbox-inline form-inline" style="padding-top: 0">
                  <input type="checkbox" disabled name="booking" id="booking" value="1" <?php echo ($DOBookTgl!="" && $DOBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                  Booking: <input type="text" readonly <?php echo ($DOBookTgl!="" && $DOBookTgl!="//")?"":"disabled" ?> name="do_book_tgl" id="book_tgl" class="form-control date" value="<?php echo $DOBookTgl!='//'?$DOBookTgl:"" ?>">
                </label>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Keterangan</label>
              <div class="col-md-5">
                <textarea class="form-control" readonly id="DOKet" name="DOKet" rows="3"><?php echo $DOKet ?></textarea>
              </div>
            </div>
            <?php 
              $ft = $this->db->query("SELECT * from detso_foto where SOANo='$DOANo'")->row();
             ?>
            <div class="form-group">
                <img src="<?= base_url() ?>stock-digital/<?= @$ft->foto ?>">
            </div>

            <legend>Info SO Referensi</legend>
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Tanggal SO</label>
              <div class="col-md-2">
                <input class="form-control" readonly type="text" name="SOTgl" id="SOTgl" value="<?php echo $SOTgl ?>">
              </div>
              <div class="col-md-3">
                <label class="control-label col-md-5">Tgl Finalize :</label>
                <div class="col-md-7">
                  <input class="form-control" readonly type="text" name="SOTglFnlz" id="SOTglFnlz" value="<?php echo $SOTglFnlz ?>">
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Customer</label>
              <div class="col-md-5">
                <div class="input-group">
                  <input class="form-control" readonly type="text" name="SOCsNm" id="SOCsNm" value="<?php echo $SOCsNm ?>">
                  <input type="hidden" name="cust" id="cust" value="<?php echo $CsANo ?>">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#cust').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Alamat</label>
              <div class="col-md-5">
                <textarea class="form-control" readonly name="SOAlmt" id="SOAlmt" rows="3"><?php echo $SOAlmt ?></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-2 text-left">Keterangan SO</label>
              <div class="col-md-5">
                <textarea class="form-control" readonly name="SOKet" id="SOKet" rows="3"><?php echo $SOKet ?></textarea>
              </div>
            </div>
          </div>
        </div>
        <!-- tabs -->
        <div class="tab-pane active row" style="margin: 0" id="tab2">
          <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
          <div class="table-responsive">
            <table class="table table-bordered " id="tbl_produk">
              <thead>
                <tr>
                  <th class="text-center">No</th>
                  <?php if (cek_akses('fpdo')=='1'): ?>
                    <th class="text-center faktur">No Faktur Pajak</th>
                  <?php endif ?>
                  <th class="text-center">KO</th>
                  <th class="text-center">Kode Supp.</th>
                  <th class="text-center">Jasa</th>
                  <th class="text-center">No Produk</th>
                  <th class="text-center">Nama Produk</th>
                  <th class="text-center">Merk</th>
                  <th class="text-center">Satuan</th>
                  <th class="text-center">Seri 
                    <?php if (cek_akses('edtseri') && trim($DOTglBK)==""): ?>
                    <button class="btn btn-xs btn-success" id="btn_edtseri" title="Edit Seri" onclick="edit_seri()"><i class="fa fa-pencil"></i> Edit</button>
                  <?php endif ?>
                </th>
                <th class="text-center">Qty SO</th>
                <th class="text-center">Sudah Retur</th>
                <th class="text-center">Sudah Kirim</th>
                <th class="text-center">Qty DO</th>
                <th class="text-center">BL .</th>
                <th class="text-center">SJ</th>
                <th class="text-center">Gdg</th>

              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="box-footer" >
  <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  $(document).ready(function() {
    tampil_pd();
  });

  function tampil_pd() {
    so = $('#so').val();
    doid = $('#DOANo').val();
    if (so!='' && doid!='') {
      $.ajax({
        url: site+"delivery/get_produk/read",
        type: "post",
        data: {'so':so,'do':doid}
      })
      .done(function(data){
        $("#tbl_produk tbody").html(data);
        <?php if (cek_akses("fpdo")!=1): ?>
          $("td.faktur, th.faktur").hide(); 
        <?php endif ?>
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  <?php if (cek_akses('edtseri') && trim($DOTglBK)==""): ?>
  function edit_seri() {
    tr = $("#tbl_produk tbody>tr");
    if ($("#btn_edtseri").text().trim()=="Edit") {
      for (var i = 0; i < tr.length; i++) {
        if ($($(tr[i]).find('td')[13]).text().trim() != 0) {
          td = $($(tr[i]).find('td')[9]).text().trim();
          td = '<input type="text" name="doseri['+i+']" class="form-control edtseri input-sm" value="'+td+'">';
          $($(tr[i]).find('td')[9]).html(td);
        }
      }
      $("#btn_edtseri").html('<i class="fa fa-save"></i> Simpan');
    } else {
      doid = $('#DOANo').val();
      var post = {};
      inp  = $("#tbl_produk input");
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      post['doid'] = $('#DOANo').val();
      $.ajax({
        url: site+"delivery/save_seri",
        type: "post",
        data: post,
      })
      .done(function(data){
        if (data.trim()=="ok") {
          for (var i = 0; i < tr.length; i++) {
            if ($($(tr[i]).find('td')[13]).text().trim() != 0) {
              td = $(tr[i]).find('td>.edtseri').val().trim();
              $($(tr[i]).find('td')[9]).html(td);
            }
          }
          $("#btn_edtseri").html('<i class="fa fa-pencil"></i> Edit');
          showMsg('Informasi','Data DO <strong>'+doid+'</strong> berhasil diubah seri');
        } else {
          showMsg('Peringatan','Perubahan Seri pada DO <strong>'+doid+'</strong> gagal disimpan');
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
<?php endif ?>

function copy_faktur(a) {
  console.log("SUCCESS")
  fktr = $(a).closest(".input-group").find('input').val();
  tr = $('#tbl_produk>tbody tr');
  for (var i = 0; i < tr.length; i++) {
    $(tr[i]).find('input.no_faktur').val(fktr);
  }
}
</script>