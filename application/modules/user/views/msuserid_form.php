<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah User</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="User"> User</a></li>
    </ol>
  </section>

  <section class="content">
    <form action="<?php echo $action; ?>" method="post" autocomplete="off" enctype="multipart/form-data">
      <input style="display:none" type="text" name="fakeusernameremembered"/>
      <input style="display:none" type="password" name="fakepasswordremembered"/>

      <div class="col-md-offset-2 col-md-8">
        <div class="box box-primary">
          <div class="box-header with-border">
           <a href="<?php echo site_url('user') ?>" class="btn btn-sm btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
           <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
           <?php if (isset($UsrLock) && $UsrLock=='Y'): ?>
            <a href="javascript:void(0);" class="btn btn-sm btn-success" onclick="lock('<?php echo $UsrANo?>','N')"><i class="fa fa-unlock"></i> Unlock</a>
          <?php elseif(isset($UsrLock)) : ?>
            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="lock('<?php echo $UsrANo?>','Y')"><i class="fa fa-lock"></i> Lock</a>
          <?php endif ?>
        </div>
        <div class="box-body form-horizontal">
          <div class="col-md-3 text-center" style="padding: 0px 10px; max-height: 200px">
            <img src="<?php echo substr($foto,0,10)!='data:image'?site_url('assets/images/no_photo.jpg'):$foto ?>" alt="User Picture" id="img" class="img-thumbnail img-circle" style="max-height: 180px">
            <input type="file" accept="image/*" name="foto" id="inp" style="display: none;">
            <textarea id="foto" name="foto" style="display: none;"><?php echo $foto ?></textarea>
            <br>
            <div class="btn-group">
              <button type="button" class="btn btn-primary btn-xs" onclick="$('#inp').click()">Ganti Foto</button>
              <button type="button" class="btn btn-danger btn-xs" id="btn_clrimg">Hapus Foto</button>
            </div>
          </div>
          <div class="col-md-9">
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">ID</label>
              <div class="col-sm-9">
                <input type="text" readonly class="form-control" name="UsrANo" id="UsrANo" placeholder="Kode User" value="<?php echo $UsrANo; ?>" required />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Kode User</label>
              <div class="col-sm-9">
                <input type="hidden" name="UsrANo" value="<?php echo $UsrANo ?>">
                <input type="text" class="form-control" name="UsrKd" id="UsrKd" placeholder="Kode User" value="<?php echo $UsrKd; ?>" required />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Nama User</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="UsrNm" id="UsrNm" placeholder="Nama User" value="<?php echo $UsrNm; ?>" required />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Password</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <input type="text" class="form-control" name="UsrPswd" id="UsrPswd" autocomplete="off" value="<?php echo $UsrPswd; ?>" required />
                  <input type="password" class="form-control" name="UsrPswd_hd" id="UsrPswd_hd" autocomplete="off" value="<?php echo $UsrPswd; ?>" style="display: none;" />
                  <div class="input-group-btn">
                    <button id="toggle_pass" type="button" class="btn btn-default"><i class="fa fa-eye"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <?php  if (cek_akses('setusrgrp')=='1') { 
              $akses = "";
            }else{ 
              $akses = "readonly";
            }
            ?>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">User Group</label>
              <div class="col-sm-9">
                <input type="hidden" name="UsrGrpANo" id="UsrGrpANo" value="<?php echo $UsrGrpANo; ?>"  />
                <input type="text" <?php echo $akses ?> class="form-control" name="usrgrp" id="usrgrp" value="<?php echo $UsrGrpNm.($UsrGrpKet!=''?'('.$UsrGrpKet.')':''); ?>" required placeholder="Nama User Group">
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Cabang</label>
              <div class="col-sm-9">
                <select class="form-control input-sm" name="cabang" id="cabang" required>
                  <option value="">-- Pilih Cabang --</option>
                  <?php foreach ($cabang as $cb): ?>
                    <option <?= ($id_cabang == $cb->id ? 'selected' : '') ?> value="<?= $cb->id ?>">
                      <?= $cb->id . " - " . $cb->cabang ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>


            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Gudang Default</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="UsrGdKd" id="UsrGdKd" value="<?php echo $UsrGdKd ?>" placeholder="Gudang untuk stock digital">
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </form>
</section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("user/lock/read") ?>">
          <p>Yakin <span id="lock_ket">mengunci(lock)</span> User ID dengan nomor <strong><span id="id_lock"></span></strong>?</p>
          <p class="text-right">
            <input type="hidden" name="lock" id="in_lock">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="submit" name="id_lock" id="btnlock" value="" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script>
  var site = '<?php echo base_url(); ?>';
  $('#usrgrp').autocomplete({
    serviceUrl: site+'user/cari_usergroup',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#UsrGrpANo').val(data.id);
      ket = '';
      if (data.ket!='') {
        ket = ' ('+data.ket+')';
      }
      $('#usrgrp').val(data.nama+ket);
    }
  });

  $('#UsrGdKd').autocomplete({
    serviceUrl: site+'autocomplete/cari_gudang',
    autoSelectFirst:true,
    onSelect: function (data){
      $('#UsrGdKd').val(''+data.id);
    }
  });

  $('#UsrPswd').keyup(function() {
    $('#UsrPswd_hd').val($(this).val());
  });
  $('#UsrPswd_hd').keyup(function() {
    $('#UsrPswd').val($(this).val());
  });

  $('#toggle_pass').click(function() {
    i = $(this).find('i.fa.fa-eye')[0];
    if (i!=undefined) {
      $(this).html('<i class="fa fa-eye-slash"></i>');
      $('#UsrPswd').hide();
      $('#UsrPswd').removeAttr('required');
      $('#UsrPswd_hd').show();
      $('#UsrPswd').attr('required',true);
    } else {
      $(this).html('<i class="fa fa-eye"></i>');
      $('#UsrPswd').show();
      $('#UsrPswd').attr('required',true);
      $('#UsrPswd_hd').hide();
      $('#UsrPswd_hd').removeAttr('required');
    }
  });

  $('#btn_clrimg').click(function() {
    $('#img').attr('src',site+'assets/images/no_photo.jpg');
    $('#foto').html('');
  });

  function readFile() {
    if (this.files && this.files[0]) {
      var FR= new FileReader();
      FR.addEventListener("load", function(e) {
        document.getElementById("img").src       = e.target.result;
        document.getElementById("foto").innerHTML = e.target.result;
      }); 
      FR.readAsDataURL( this.files[0] );
    }
  }
  document.getElementById("inp").addEventListener("change", readFile);
</script>