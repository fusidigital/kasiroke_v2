 <div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Lihat User</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="User"> User</a></li>
    </ol>
  </section>

  <section class="content">
    <input style="display:none" type="text" name="fakeusernameremembered"/>
    <input style="display:none" type="password" name="fakepasswordremembered"/>

    <div class="col-md-offset-2 col-md-8">
      <div class="box box-primary">
        <div class="box-header with-border">
         <input type="hidden" name="UsrANo" value="<?php echo $UsrANo; ?>" /> 
         <a href="<?php echo site_url('user') ?>" class="btn btn-sm btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
         <a href="#" onclick="ubah_pwd('<?php echo $UsrANo?>')" class="btn btn-sm btn-info"><i class="fa fa-pencil"></i> Ubah Password</a>
         <?php if (cek_akses('mu-2')): ?><a href="<?php echo site_url('user/update/'.$UsrANo) ?>" class="btn btn-sm btn-primary"><i class="fa fa-pencil"></i> Edit</a><?php endif ?>
         <?php if (cek_akses('mu-3')): ?>
          <?php if ($UsrLock=='Y'): ?>
            <a href="javascript:void(0);" class="btn btn-sm btn-success" onclick="lock('<?php echo $UsrANo?>','N')"><i class="fa fa-unlock"></i> Unlock</a>
            <?php else: ?>
              <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="lock('<?php echo $UsrANo?>','Y')"><i class="fa fa-lock"></i> Lock</a>
            <?php endif ?>
          <?php endif ?>
        </div>
        <div class="box-body form-horizontal">

          <?php if ($this->session->userdata('message')!=NULL): ?>
            <div class="alert alert-success alert-dismissible">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
              <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
              <?php echo $this->session->userdata('message') ?>
            </div>
          <?php endif ?>

          <div class="col-md-3 text-center" style="padding: 0px 10px; max-height: 200px">
            <img src="<?php echo substr($foto,0,10)!='data:image'?site_url('assets/images/no_photo.jpg'):$foto ?>" alt="User Picture" id="img" class="img-thumbnail img-circle" style="max-height: 180px">
          </div>
          <div class="col-md-9">
<!--             <div class="form-group">
              <label class="control-label col-sm-3 text-left">Nomor Aproval</label>
              <div class="col-sm-9">
                <input type="text" class="bg-yellow form-control" name="UsrKd" id="UsrKd" placeholder="Kode User" value="<?php echo $aproval; ?>" readonly />
              </div>
            </div> -->
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Id User</label>
              <div class="col-sm-9">
                <input type="hidden" id="UsrANo" name="UsrANo" value="<?php echo $UsrANo ?>">
                <input type="text" class="form-control" name="UsrKd" id="UsrKd" placeholder="Kode User" value="<?php echo $UsrKd; ?>" readonly />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Nama User</label>
              <div class="col-sm-9">
                <input type="text" class="form-control" name="UsrNm" id="UsrNm" placeholder="Nama User" value="<?php echo $UsrNm; ?>" readonly />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Password</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <input type="password" class="form-control" name="UsrPswd_hd" id="UsrPswd_hd" autocomplete="off" value="<?php echo crc32($this->encrypt->encode($UsrPswd)); ?>" readonly />
                  <div class="input-group-btn">
                    <button id="toggle_pass" type="button" class="btn btn-default"><i class="fa fa-eye-slash"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">User Group</label>
              <div class="col-sm-9">
                <input type="hidden" name="UsrGrpANo" id="UsrGrpANo" value="<?php echo $UsrGrpANo; ?>"  />
                <input type="text" class="form-control" name="usrgrp" id="usrgrp" value="<?php echo $UsrGrpNm.($UsrGrpKet!=''?'('.$UsrGrpKet.')':''); ?>" readonly placeholder="Nama User Group">
              </div>
            </div>
          </div>
        </div>      
        <div class="box-footer">
        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalpassword" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Ubah Password</h4>
      </div>
      <div class="modal-body">
          <div class="form-group">
            <label>Password Lama</label>
         <input type="password" class="form-control" name="password1" id="password1" value="">
       </div>
         <div class="form-group">
           <label>Password Baru</label>
         <input type="password" class="form-control" name="password2" id="password2" value="">
       </div>
         <p class="text-right">
          <input type="hidden" name="lock" id="in_lock">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" onclick="simpan_pass()" name="id_lock" id="btnlock" value="" class="btn btn-danger"><i class="fa fa-lock"></i> Proses</button>
        </p>
    </div>
  </div>
</div>
</div>

<?php if (cek_akses('mu-3')): ?>
  <div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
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

  <script type="text/javascript">
    function lock(a,l){
      if (l=='Y') {
        $('#modalLock #lock_ket').text('mengunci (lock)');
        $('#modalLock #btnlock').html('<i class="fa fa-lock"></i> Lock');
      } else {
        $('#modalLock #lock_ket').text('membuka (unlock)');
        $('#modalLock #btnlock').html('<i class="fa fa-unlock-alt"></i> Unlock');
      }
      $('#modalLock #id_lock').text(a);
      $('#modalLock #btnlock').val(a);
      $('#modalLock #in_lock').val(l);
      $('#modalLock').modal('show');
    }
  </script>
<?php endif ?>
<script type="text/javascript"> 
 function ubah_pwd(id=null){
  $('#modalpassword').modal('show');
}
function simpan_pass() {
  pas1 = $("#password1").val();
  pas2 = $("#password2").val();
  usr = $("#UsrANo").val();
  $.ajax({
    url: site+"user/update_pass",
    type: "post",
    data: {'pas1':pas1,'pas2':pas2,'usr':usr},
    beforeSend: function(){
      $("#loading").show();
    }
  })
  .done(function (data){
    $("#loading").hide();
    dt = data.split('|');
    if (dt[0]=='S') {
      showMsg('Informasi',dt[1]);
      $('#modalpassword').modal('hide');
    } else {
      showMsg('Peringatan',dt[1]);
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.log(jqXHR.responseText);
    $("#loading").hide();
  });
}

</script>