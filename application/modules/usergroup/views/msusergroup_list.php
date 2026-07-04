
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
     User Group
   </h1>
   <ol class="breadcrumb">
    <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="usergroup">User Group</a></li>
  </ol>
</section>

<section class="content">
  <div class="box box-primary">
    <div class="box-header">
      <div class="col-sm-6">
        <?php echo cek_akses('mug-1')?anchor(base_url('usergroup/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary btn-sm"'):''; ?>
      </div>
      <div class="col-sm-6">
        <form action="<?php echo base_url('usergroup/index'); ?>" class="form-inline" method="get">
          <div class="box-tools pull-right">
            <div class="input-group input-group-sm" >
              <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
              <div class="input-group-btn">
                <?php 
                if ($q <> '')
                {
                  ?>
                  <a href="<?php echo base_url('usergroup'); ?>" class="btn btn-default">Reset</a>
                  <?php
                }
                ?>
                <button class="btn btn-danger" type="submit">Search</button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <?php if ($this->session->userdata('message')!=NULL): ?>
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
          <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
          <?php echo $this->session->userdata('message') ?>
        </div>
      <?php endif ?>
    </div>


    <div class="box-body">
      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="text-center">No</th>
              <th class="text-center">Action</th>
              <th class="text-center">Kode Group</th>
              <th class="text-center">Nama Group</th>
              <th class="text-center">Keterangan Group</th>
              <th class="text-center">Locked</th>
            </tr>
          </thead>
          <tbody><?php
          foreach ($usergroup_data as $data)
          {
            ?>
            <tr class="tr-click" data-href="<?php echo base_url('usergroup/read/'.$data->UsrGrpANo) ?>">
             <td width="25px" class="text-center"><?php echo ++$start ?></td>
             <td width="110px" class="text-center">
              <div class="btn-group" role="button">
                <button type="button" class="btn btn-info btn-sm btn-flat dropdown-toggle" data-toggle="dropdown">
                  Action
                  <span class="caret"></span>
                  <span class="sr-only">Toggle Dropdown</span>
                </button>
                <ul class="dropdown-menu bg-orange">
                  <li><?php echo anchor(base_url('usergroup/read/'.$data->UsrGrpANo),'<i class="fa fa-eye"></i> Lihat');?></li>
                  <?php if (cek_akses('mug-2')): ?><li><a href="<?php echo site_url('usergroup/update/'.$data->UsrGrpANo) ?>" ><i class="fa fa-pencil"></i> Edit</a></li><?php endif ?>
                  <?php if (cek_akses('mug-4')): ?><li><a href="javascript:void(0);" onclick="hapus('<?php echo $data->UsrGrpANo?>')"><i class="fa fa-trash-o"></i>Hapus</a></li><?php endif ?>
                  <?php if (cek_akses('mug-3')): ?>
                    <li>
                      <?php if ($data->UsrGrpLock=='Y'): ?>
                        <a href="javascript:void(0);" onclick="lock('<?php echo $data->UsrGrpANo?>','N')"><i class="fa fa-unlock"></i>Unlock</a>
                        <?php else: ?>
                          <a href="javascript:void(0);" onclick="lock('<?php echo $data->UsrGrpANo?>','Y')"><i class="fa fa-lock"></i>Lock</a>
                        <?php endif ?>
                      </li>
                    <?php endif ?>
                  </ul>
                </div>
              </td>
              <td class="text-center"><?php echo $data->UsrGrpANo ?></td>
              <td class="text-center"><?php echo $data->UsrGrpNm ?></td>
              <td class="text-left"><?php echo $data->UsrGrpKet ?></td>
              <td class="text-center"><?php echo $data->UsrGrpLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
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

<?php if (cek_akses('mug-4')): ?>
  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus User ID</h4>
        </div>
        <div class="modal-body">
          <form method="POST" action="<?php echo base_url("usergroup/delete") ?>">
            <p>Yakin hapus User Group dengan nomor <strong><span id="id_hapus"></span></strong>?</p>
            <p class="text-right">
              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
              <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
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
  </script>
<?php endif ?>

<?php if (cek_akses('mug-3')): ?>
  <div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
        </div>
        <div class="modal-body">
          <form method="POST" action="<?php echo base_url("usergroup/lock") ?>">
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