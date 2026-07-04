<style type="text/css">
  .dropdown-menu {
    z-index: 99999 !important;
    position: relative !important;
  }
  .table-responsive {
    overflow: visible !important;
  }

</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Master User
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="user">Data User</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="box box-danger">
      <div class="box-header">
        <div class="col-sm-6">
          <?php echo cek_akses('mu-1')?anchor(site_url('user/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary btn-sm"'):''; ?>
        </div>
        <div class="col-sm-6">
          <form action="<?php echo site_url('user/index'); ?>" class="form-inline" method="get">
            <div class="box-tools pull-right">
              <div class="input-group input-group-sm" >
                <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
                <div class="input-group-btn">
                  <?php 
                  if ($q <> '')
                  {
                    ?>
                    <a href="<?php echo site_url('user'); ?>" class="btn btn-default">Reset</a>
                    <?php
                  }
                  ?>
                  <button class="btn btn-danger" type="submit">Search</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>


      <div class="box-body">
        <?php if ($this->session->userdata('message')!=NULL): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
            <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
            <?php echo $this->session->userdata('message') ?>
          </div>
        <?php endif ?>
        <div class="">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Action</th>
                <th class="text-center">Cabang</th>
                <th class="text-center">Kode User</th>
                <th class="text-center">Nama User</th>
                <th class="text-center">Kode Group</th>
                <th class="text-center">Nama Group</th>
                <th class="text-center">Locked</th>
              </tr>
            </thead>
            <tbody><?php
            foreach ($user_data as $user)
            {
              ?>
              <tr class="tr-click" data-href="<?php echo site_url('user/read/'.$user->UsrANo) ?>">
               <td width="25px" class="text-center"><?php echo ++$start ?></td>
               <td width="110px" class="text-center">
                <a href="<?= site_url('user_cabang/index/'.$user->UsrANo) ?>" 
                 class="btn btn-warning btn-xs">Akses Cabang</a>

                 <div class="btn-group" role="button">
                  <button type="button" class="btn btn-primary btn-xs btn-flat dropdown-toggle" data-toggle="dropdown">
                    Action
                    <span class="caret"></span>
                    <span class="sr-only">Toggle Dropdown</span>
                  </button>
                  <ul class="dropdown-menu bg-white">
                    <li><?php echo anchor(site_url('user/read/'.$user->UsrANo),'<i class="fa fa-fw fa-eye"></i>Lihat');?></li>
                    <?php if (cek_akses('mu-2')): ?><li><?php echo anchor(site_url('user/update/'.$user->UsrANo),'<i class="fa fa-fw fa-pencil"></i>Edit');?></li><?php endif ?>
                    <?php if (cek_akses('mu-4')): ?><li><a href="javascript:void(0);" onclick="hapus('<?php echo $user->UsrANo?>')"><i class="fa fa-fw fa-trash-o"></i>Hapus</a></li><?php endif ?>
                    <?php if (cek_akses('mu-3')): ?>
                      <li>
                        <?php if ($user->UsrLock=='Y'): ?>
                          <a href="javascript:void(0);" onclick="lock('<?php echo $user->UsrANo?>','N')"><i class="fa fa-fw fa-unlock"></i>Unlock</a>
                        <?php else: ?>
                          <a href="javascript:void(0);" onclick="lock('<?php echo $user->UsrANo?>','Y')"><i class="fa fa-fw fa-lock"></i>Lock</a>
                        <?php endif ?>
                      </li>
                    <?php endif ?>
                  </ul>
                </div>
              </td>
              <td class="text-center"><?php echo $user->id_cabang ?></td>
              <td class="text-center"><?php echo $user->UsrKd ?></td>
              <td><?php echo $user->UsrNm ?></td>
              <td class="text-center"><?php echo $user->UsrGrpANo ?></td>
              <td class="text-center"><?php echo $user->UsrGrpNm ?></td>
              <td class="text-center"><?php echo $user->UsrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
              '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>' ?></td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="box-footer clearfix">
    <span class="pull-right">Total Record : <?php echo $total_rows ?></span>
    <?php echo $pagination ?>
  </div>
</div>
</section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus User ID</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("user/delete") ?>">
          <p>Yakin hapus User ID dengan nomor <strong><span id="id_hapus"></span></strong>?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("user/lock") ?>">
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
  function hapus(a){
    $('#modalHapus #id_hapus').text(a);
    $('#modalHapus #btnhapus').val(a);
    $('#modalHapus').modal('show');
  }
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
