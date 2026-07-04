 <style type="text/css">
 .tab-content .form-control {
  background: #e0e0e0;
}
</style>

<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah Usergroup</h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url(); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('usergroup') ?>"> Usergroup</a></li>
    </ol>
  </section>

  <section class="content">
    <form action="<?php echo $action; ?>" method="post">
      <div class="box box-primary">
        <div class="box-header with-border">
         <input type="hidden" name="UsrGrpANo" value="<?php echo $UsrGrpANo; ?>" /> 
         <a href="<?php echo site_url('usergroup') ?>" class="btn btn-sm btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
         <button type="submit" class="btn btn-sm btn-primary"><?php echo $button ?></button> 
         <?php if (isset($UsrGrpLock) && $UsrGrpLock=='Y'): ?>
          <a href="javascript:void(0);" class="btn btn-sm btn-success" onclick="lock('<?php echo $UsrGrpANo?>','N')"><i class="fa fa-unlock"></i> Unlock</a>
          <?php elseif(isset($UsrGrpLock)): ?>
            <a href="javascript:void(0);" class="btn btn-sm btn-danger" onclick="lock('<?php echo $UsrGrpANo?>','Y')"><i class="fa fa-lock"></i> Lock</a>
          <?php endif ?>
        </div>
        <div class="box-body">
          <input type="hidden" name="UsrGrpANo" value="<?php echo $UsrGrpANo; ?>" /> 
          <div class="well well-sm">
            <div class="row" style="margin:0;">
              <div class="col-sm-8 form-horizontal">
                <div class="form-group">
                  <label class="col-sm-3 control-label text-left">Group</label>
                  <div class="col-sm-9">
                    <div class="input-group">
                      <input type="text" name="UsrGrpANo" class="form-control input-sm" placeholder="(Auto)" readonly value="<?php echo $UsrGrpANo ?>">
                      <div class="input-group-btn" style="width: 80%">
                        <input type="text" name="UsrGrpNm" class="form-control input-sm" placeholder="Nama Group" value="<?php echo $UsrGrpNm ?>" required>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-3 control-label text-left">Keterangan</label>
                  <div class="col-sm-9">
                    <input type="text" name="UsrGrpKet" class="form-control input-sm" placeholder="Keterangan" value="<?php echo $UsrGrpKet ?>">
                  </div>
                </div>
              </div>
              <div class="col-sm-4 text-right">
                <button type="button" class="btn btn-primary btn-sm" onclick="$('input[type=checkbox]').prop('checked',true);">Pilih Semua</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="$('input[type=checkbox]').removeAttr('checked');">Kosongkan Semua</button>
              </div>
            </div>
          </div>

          <div class="nav-tabs-custom">
            <ul class="nav nav-tabs" role="tablist">
              <li role="presentation" class="active"><a href="#master" aria-controls="master" role="tab" data-toggle="tab">Master</a></li>
              <li role="presentation"><a href="#pembelian" aria-controls="pembelian" role="tab" data-toggle="tab">Pembelian</a></li>
              <li role="presentation"><a href="#penjualan" aria-controls="penjualan" role="tab" data-toggle="tab">Penjualan</a></li>
              <li role="presentation"><a href="#stok" aria-controls="stok" role="tab" data-toggle="tab">Stok</a></li>
              <li role="presentation"><a href="#pengiriman" aria-controls="pengiriman" role="tab" data-toggle="tab">Pengiriman</a></li>
              <li role="presentation"><a href="#keuangan" aria-controls="keuangan" role="tab" data-toggle="tab">Keuangan & Akunting</a></li>
              <li role="presentation"><a href="#laporan" aria-controls="laporan" role="tab" data-toggle="tab">Laporan</a></li>
              <li role="presentation"><a href="#crm" aria-controls="crm" role="tab" data-toggle="tab">CRM</a></li>
              <li role="presentation"><a href="#pajangan" aria-controls="pajangan" role="tab" data-toggle="tab">Pajangan</a></li>  
              <li role="presentation"><a href="#system" aria-controls="system" role="tab" data-toggle="tab">System</a></li>
              <li role="presentation"><a href="#notif" aria-controls="notif" role="tab" data-toggle="tab">Notifikasi</a></li>
              <li role="presentation"><a href="#stockdigital" aria-controls="stockdigital" role="tab" data-toggle="tab">stock digital</a></li>
              <li role="presentation"><a href="#gradeproduk" aria-controls="gradeproduk" role="tab" data-toggle="tab">Grade Produk</a></li>
            </ul>

            <?php 
            function cekakses($aks_id,$akses)
            {
              if ($akses!=null) {
                $ex = explode(',', $akses);
                $found = array_search($aks_id, $ex);
                if ($found !== false) {
                  return "checked";
                } else {
                  return "";
                }
              } else {
                return "";
              }
            }
            ?>

            <div class="tab-content" style="border: 1px solid #d60c0e;">
              <div role="tabpanel" class="tab-pane active" id="master" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_master as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                  <?php foreach ($data_pembukuan as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <div role="tabpanel" class="tab-pane" id="pembelian" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_pembelian as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <div role="tabpanel" class="tab-pane" id="penjualan" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_penjualan as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="stok" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_stok as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="pengiriman" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_pengiriman as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="keuangan" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_keuangan as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox" style="overflow: visible;height: auto;">
                              <div style="overflow: visible;">
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                                <?php if($row->groupakses=='tt'){ ?>
                                <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'6'; ?>]" value="6" <?php echo cekakses($row->groupakses.'-6',$row->akses) ?>>Upload Bukti Bayar</label>&nbsp;
                                <?php } ?>
                              </div>
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                  <?php foreach ($data_giro as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="laporan" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_laporan as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="crm" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_crm as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="pajangan" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_pajangan as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <div role="tabpanel" class="tab-pane" id="system" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_system as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="notif" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_notif as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <div role="tabpanel" class="tab-pane" id="stockdigital" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_stockdigital as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'5'; ?>]" value="4" <?php echo cekakses($row->groupakses.'-5',$row->akses) ?>>Cetak Ulang</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <div role="tabpanel" class="tab-pane" id="gradeproduk" style="padding: 0 15px;">
                <div class="row">
                  <?php foreach ($data_grade as $row) { ?>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <div class="col-lg-4">
                          <div class="checkbox">
                            <label class="text-red">
                              <input type="checkbox" name="menu[]" value="<?php echo $row->groupakses ?>" <?php echo isset($row->checked)?$row->checked:''; ?>>
                              <strong><?php echo $row->sub ?></strong>
                            </label>
                          </div>
                        </div>
                        <div class="col-lg-8">
                          <?php if ($row->crud=="Y") { ?>
                            <div class="form-control input-sm checkbox">
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'1'; ?>]" value="1" <?php echo cekakses($row->groupakses.'-1',$row->akses) ?>>Tambah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'2'; ?>]" value="3" <?php echo cekakses($row->groupakses.'-2',$row->akses) ?>>Ubah</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'3'; ?>]" value="5" <?php echo cekakses($row->groupakses.'-3',$row->akses) ?>>Lock</label>&nbsp;
                              <label><input type="checkbox" class='sub' name="sub[<?php echo $row->groupakses.'4'; ?>]" value="2" <?php echo cekakses($row->groupakses.'-4',$row->akses) ?>>Hapus</label>&nbsp;
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>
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
        <form method="POST" action="<?php echo site_url("usergroup/delete") ?>">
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

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?php echo site_url("usergroup/lock/read") ?>">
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
  function hapus(a){
    $('#modalHapus #id_hapus').text(a);
    $('#modalHapus #btnhapus').val(a);
    $('#modalHapus').modal('show');
  }

  $("input[name='menu[]']").change(function() {
    subs = $(this).closest('.form-group').find('input[type=checkbox].sub');
    if ($(this).is(':checked')==false) {
      $(subs).removeAttr('checked');
    }
  });
</script>
