<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi BK / Barang Keluar Ref. Mutasi
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data BK Ref. Mutasi</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-header">
      <?php echo cek_akses('bkm')?anchor(site_url('bkrefmutasi/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary"'):""; ?>
        <form action="<?php echo site_url('bkrefmutasi/search'); ?>" class="form-inline" method="get">
          <div class="box-tools pull-right">
            <div class="input-group input-group-sm" style="width: 250px;">
              <input type="text" placeholder="Search" class="form-control pull-right" name="q" value="<?php echo $q; ?>"> 
              <div class="input-group-btn">
                <?php 
                if ($q <> '')
                {
                  ?>
                  <a href="<?php echo site_url('bkrefmutasi') ?>" class="btn btn-default">Reset</a>
                  <?php
                }
                ?>
                <button class="btn btn-danger" type="submit">Search</button>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="box-body">

        <?php if ($this->session->userdata('message')!=NULL): ?>
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
          <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
          <?php echo $this->session->userdata('message') ?>
        </div>
        <?php endif ?>

        <div class="table-responsive">
          <table class="table table-bordered">
          <thead>
            <tr>
              <th class="text-center">No</th>
              <th class="text-center">Action</th>
              <th class="text-center">Tanggal</th>
              <th class="text-center">BK Ref. Mutasi #</th>
              <th class="text-center">Gudang Sumber</th>
              <th class="text-center">Gudang Tujuan</th>
              <th class="text-center">Keterangan</th>
              <th class="text-center">User</th>
            </tr>
          </thead>
          <tbody><?php
          if (isset($data)) {
            $i=0;
            foreach ($data as $row)
            { $i++;
              ?>
              <tr>
                <td width="20px"><?php echo ++$start ?></td>
                <td class="text-center">
                  <div class="btn-group <?php echo ($i>5)?"dropup":"" ?>" role="button">
                    <button type="button" class="btn btn-info btn-sm btn-flat dropdown-toggle" data-toggle="dropdown">
                      Action
                      <span class="caret"></span>
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu bg-orange">
                      <li>
                        <?php echo anchor(site_url('bkrefmutasi/read/'.str_replace("/","-",$row->MKANo)),'<i class="fa fa-eye"></i>Lihat'); ?>
                      </li>
                      <li>
                        <?php echo cek_akses('bkm3')?anchor(site_url('bkrefmutasi/update/'.str_replace("/","-",$row->MKANo)),'<i class="fa fa-edit"></i>Edit'):""; ?>
                      </li>
                      <li>
                        <?php echo cek_akses('bkm2')?'<a href="javascript:void(0);" onclick="hapus("'.$row->MKANo.'")"><i class="fa fa-trash-o"></i>Hapus</a>':''?>
                      </li>
                      <li>
                        <?php echo cek_akses('bkm4')?'<a href="'.site_url('bkrefmutasi/pdf/'.str_replace("/","-",$row->MKANo)).'" target="_blank"><i class="fa fa-print"></i>Print</a>':"";?>
                      </li>
                    </ul>
                  </div>
                </td>
                <td class="text-center"><?php echo $row->MKTgl ?></td>
                <td class="text-center"><?php echo $row->MKANo ?></td>
                <td class="text-center"><?php echo $row->GdKd1 ?></td>
                <td class="text-center"><?php echo $row->GdKd2 ?></td>
                <td><?php echo $row->MKKet ?></td>
                <td class="text-center"><?php echo $row->UsrNm ?></td>
              </tr>
              <?php
                }
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="box-footer">
        <div class="col-md-6">
        <?php echo $pagination ?>
        </div>
        <!-- <div class="col-md-6">
          <?php if(count($data)>0): ?>
          <h4 style="margin-top:0">Keterangan warna tabel:</h4>
          <table class="table table-bordered">
            <tr>
              <td>Putih</td>
              <td>BM Tersebut <strong>Belum BL/Pengakuan Pembelian</strong></td>
            </tr>
            <tr class="success">
              <td>Hijau</td>
              <td>BM Tersebut <strong>Sudah BL/Pengakuan Pembelian</strong></td>
            </tr>
          </table>
          <?php endif ?>
        </div> -->
      </div>

    </div>
  </section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus BK</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("bkrefmutasi/delete") ?>">
        <p>Yakin hapus transaksi BK Ref Mutasi dengan nomor <strong><span id="hps_bm"></span></strong>?</p>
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
    $('#modalHapus #hps_bm').text(a);
    $('#modalHapus #btnhapus').val(a);
    $('#modalHapus').modal('show');
  }

  <?php if (count($data)<5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    })
  <?php endif; ?>
</script>