<style type="text/css">
  .input-group {
    margin: 10px;
  }
  .input-group-btn.kredit {
    width: 200px;
  }
  b {
    color: red;
    text-decoration: underline;
    font-weight: 600;
  }
  button.btn {
    width: 200px;
    text-align: left;
  }
  .input-group input {
    margin: 3px;
  }
  .content-wrapper {
    margin-top: 33px;
  }
</style>
<div class="content-wrapper" id="form">
  <section class="content">
    <div class="action-container">
      <button id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o fa-2x"></i>
      </button> 
      <div class="action-devider"></div>
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check fa-2x"></i>
      </button>
      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close fa-2x"></i>
      </button>
    </div>
    <div class="box box-primary">
      <div class="nav-tabs-custom isi-container" id="rj_tab">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#laba" data-toggle="tab" aria-expanded="false"> Laba Rugi </a></li>
          <li><a href="#tab1" data-toggle="tab" aria-expanded="false"> POS</a></li>
          <li><a href="#tab2" data-toggle="tab" aria-expanded="false"> SO-Konsumen</a></li>
          <li><a href="#tab3" data-toggle="tab" aria-expanded="false"> SO-Distribusi</a></li>
          <li><a href="#tab4" data-toggle="tab" aria-expanded="false"> SO-Konsumen2</a></li>
          <li><a href="#tab5" data-toggle="tab" aria-expanded="false"> Pembelian</a></li>
          <li><a href="#tab6" data-toggle="tab" aria-expanded="false"> Kontrabon</a></li>
          <li><a href="#tab7" data-toggle="tab" aria-expanded="false"> Penyesuaian Stok</a></li>
          <li><a href="#tab8" data-toggle="tab" aria-expanded="false"> Transfer & Pencairan Giro</a></li>
          <li><a href="#tab9" data-toggle="tab" aria-expanded="false"> Retur Jual Tanpa Ref</a></li>
        </ul>
        <div class="tab-content">
          <!-- /.tab-pane -->
          <div class="tab-pane active" id="laba">
            <div class="table-responsive">
              <?php 
              $q = $this->db->join('msaccsub b','a.AcSKd=b.AcSKd')->get('mssetlr a');
              ?>
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Tipe</th>
                    <th>Sub Perkiraan</th>
                    <th>Perkiraan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach ($q->result() as $row): ?>
                  <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $row->KdHeadLR?></td>
                    <td><?php echo $row->AcSKd?></td>
                    <td><?php echo $row->AcSNm ?></td>
                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
          </div>
          <div>
            <div class="input-group">
              <div class="input-group-btn kredit"></div>
              <div class="input-group-btn">
                <button type="button" class="btn"> Laba Rugi Berjalan</button>
              </div>
              <div class="input-group-btn" style="width:164px">
                <input value="<?php echo $LRT ?>" type="text" readonly class="form-control input-sm" name="LRT" id="LRT">
              </div>
              <input value="<?php echo $LRTnm ?>" type="text" class="form-control input-sm ac">
            </div>
            <div class="input-group">
              <div class="input-group-btn kredit"></div>
              <div class="input-group-btn">
                <button type="button" class="btn"> Laba Rugi Ditahan</button>
              </div>
              <div class="input-group-btn" style="width:164px">
                <input value="<?php echo $LRJ ?>" type="text" readonly class="form-control input-sm" name="LRJ" id="LRJ">
              </div>
              <input value="<?php echo $LRJnm ?>" type="text" class="form-control input-sm ac">
            </div>
          </div>
        </div>

        <div class="tab-pane" id="tab1">
          <div class="row">
            <div class="col-md-12">
              <b>POS</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AD1 ?>" type="text" readonly class="form-control input-sm" name="AD1" id="AD1">
                </div>
                <input value="<?php echo $AD1nm ?>" type="text" class="form-control ac input-sm" name="AD1nm" id="AD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Penjualan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AK1 ?>" type="text" readonly class="form-control input-sm" name="AK1" id="AK1">
                </div>
                <input value="<?php echo $AK1nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AK4 ?>" type="text" readonly class="form-control input-sm" name="AK4" id="AK4">
                </div>
                <input value="<?php echo $AK4nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AK2 ?>" type="text" readonly class="form-control input-sm" name="AK2" id="AK2">
                </div>
                <input value="<?php echo $AK2nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AD2 ?>" type="text" readonly class="form-control input-sm" name="AD2" id="AD2">
                </div>
                <input value="<?php echo $AD2nm ?>" type="text" class="form-control ac input-sm" name="AD2nm" id="AD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $AK3 ?>" type="text" readonly class="form-control input-sm" name="AK3" id="AK3">
                </div>
                <input value="<?php echo $AK3nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <br>
              <br>
              <b>Retur Pos</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Retur Jual (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $BD1 ?>" type="text" readonly class="form-control input-sm" name="BD1" id="BD1">
                </div>
                <input value="<?php echo $BD1nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $BD3 ?>" type="text" readonly class="form-control input-sm" name="BD3" id="BD3">
                </div>
                <input value="<?php echo $BD3nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kas (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $BK1 ?>" type="text" readonly class="form-control input-sm" name="BK1" id="BK1">
                </div>
                <input value="<?php echo $BK1nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $BD2 ?>" type="text" readonly class="form-control input-sm" name="BD2" id="BD2">
                </div>
                <input value="<?php echo $BD2nm ?>" type="text" class="form-control ac input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $BK2 ?>" type="text" readonly class="form-control input-sm" name="BK2" id="BK2">
                </div>
                <input value="<?php echo $BK2nm ?>" type="text" class="form-control ac input-sm">
              </div>

            </div>
          </div>
        </div>
        <!-- tabs -->
        <div class="tab-pane " id="tab2">
          <div class="row">
            <div class="col-md-12">
              <b>Pembayaran Uang Muka SO - Konsumen</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CD1 ?>" type="text" readonly class="form-control input-sm" name="CD1" id="CD1">
                </div>
                <input value="<?php echo $CD1nm ?>" type="text"  class="form-control ac input-sm" name="CD1nm" id="CD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CK1 ?>" type="text" readonly class="form-control input-sm" name="CK1" id="CK1">
                </div>
                <input value="<?php echo $CK1nm ?>" type="text"  class="form-control ac input-sm" name="CK1nm" id="CK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CK5 ?>" type="text" readonly class="form-control input-sm" name="CK5" id="CK5">
                </div>
                <input value="<?php echo $CK5nm ?>" type="text"  class="form-control ac input-sm" name="CK5nm" id="CK5nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CK2 ?>" type="text" readonly class="form-control input-sm" name="CK2" id="CK2">
                </div>
                <input value="<?php echo $CK2nm ?>" type="text"  class="form-control ac input-sm" name="CK2nm" id="CK2nm">
              </div>
              <br>
              <b>Pembayaran Piutang SO - Konsumen</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CD2 ?>" type="text" readonly class="form-control input-sm" name="CD2" id="CD2">
                </div>
                <input value="<?php echo $CD2nm ?>" type="text"  class="form-control ac input-sm" name="CD2nm" id="CD2nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CK3 ?>" type="text" readonly class="form-control input-sm" name="CK3" id="CK3">
                </div>
                <input value="<?php echo $CK3nm ?>" type="text"  class="form-control ac input-sm" name="CK3nm" id="CK3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $CK4 ?>" type="text" readonly class="form-control input-sm" name="CK4" id="CK4">
                </div>
                <input value="<?php echo $CK4nm ?>" type="text"  class="form-control ac input-sm" name="CK4nm" id="CK4nm">
              </div>
              <br>
              <b>Pengiriman Barang SO - Konsumen</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $DD1 ?>" type="text" readonly class="form-control input-sm" name="DD1" id="DD1">
                </div>
                <input value="<?php echo $DD1nm ?>" type="text"  class="form-control ac input-sm" name="DD1nm" id="DD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Penjualan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $DK1 ?>" type="text" readonly class="form-control input-sm" name="DK1" id="DK1">
                </div>
                <input value="<?php echo $DK1nm ?>" type="text"  class="form-control ac input-sm" name="DK1nm" id="DK1nm">
              </div>
              <!-- ppn keluaran -->
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $DK3 ?>" type="text" readonly class="form-control input-sm" name="DK3" id="DK3">
                </div>
                <input value="<?php echo $DK3nm ?>" type="text"  class="form-control ac input-sm" name="DK3nm" id="DK3nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $DD2 ?>" type="text" readonly class="form-control input-sm" name="DD2" id="DD2">
                </div>
                <input value="<?php echo $DD2nm ?>" type="text"  class="form-control ac input-sm" name="DD2nm" id="DD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persedaiaan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $DK2 ?>" type="text" readonly class="form-control input-sm" name="DK2" id="DK2">
                </div>
                <input value="<?php echo $DK2nm ?>" type="text"  class="form-control ac input-sm" name="DK2nm" id="DK2nm">
              </div>
              <br>
              <b>Finalize SO - Konsumen</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ED1 ?>" type="text" readonly class="form-control input-sm" name="ED1" id="ED1">
                </div>
                <input value="<?php echo $ED1nm ?>" type="text"  class="form-control ac input-sm" name="ED1nm" id="ED1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Finalize (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ED2 ?>" type="text" readonly class="form-control input-sm" name="ED2" id="ED2">
                </div>
                <input value="<?php echo $ED2nm ?>" type="text"  class="form-control ac input-sm" name="ED2nm" id="ED2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $EK1 ?>" type="text" readonly class="form-control input-sm" name="EK1" id="EK1">
                </div>
                <input value="<?php echo $EK1nm ?>" type="text"  class="form-control ac input-sm" name="EK1nm" id="EK1nm">
              </div>
              <br>
              <b>Retur SO - Konsumen</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $FD3 ?>" type="text" readonly class="form-control input-sm" name="FD3" id="FD3">
                </div>
                <input value="<?php echo $FD3nm ?>" type="text"  class="form-control ac input-sm" name="FD3nm" id="FD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Retur Penjualan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $FD1 ?>" type="text" readonly class="form-control input-sm" name="FD1" id="FD1">
                </div>
                <input value="<?php echo $FD1nm ?>" type="text"  class="form-control ac input-sm" name="FD1nm" id="FD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kas (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $FK1 ?>" type="text" readonly class="form-control input-sm" name="FK1" id="FK1">
                </div>
                <input value="<?php echo $FK1nm ?>" type="text"  class="form-control ac input-sm" name="FK1nm" id="FK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $FD2 ?>" type="text" readonly class="form-control input-sm" name="FD2" id="FD2">
                </div>
                <input value="<?php echo $FD2nm ?>" type="text"  class="form-control ac input-sm" name="FD2nm" id="FD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $FK2 ?>" type="text" readonly class="form-control input-sm" name="FK2" id="FK2">
                </div>
                <input value="<?php echo $FK2nm ?>" type="text"  class="form-control ac input-sm" name="FK2nm" id="FK2nm">
              </div>
              <br>

            </div>
          </div>
        </div>
        <!-- so distribusi -->
        <div class="tab-pane " id="tab3">
          <div class="row">
            <div class="col-md-12">
              <b>Pembayaran Uang Muka SO - Distribusi</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GD1 ?>" type="text" readonly class="form-control input-sm" name="GD1" id="GD1">
                </div>
                <input value="<?php echo $GD1nm ?>" type="text"  class="form-control ac input-sm" name="GD1nm" id="GD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GK1 ?>" type="text" readonly class="form-control input-sm" name="GK1" id="GK1">
                </div>
                <input value="<?php echo $GK1nm ?>" type="text"  class="form-control ac input-sm" name="GK1nm" id="GK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GK2 ?>" type="text" readonly class="form-control input-sm" name="GK2" id="GK2">
                </div>
                <input value="<?php echo $GK2nm ?>" type="text"  class="form-control ac input-sm" name="GK2nm" id="GK2nm">
              </div>
              <br>
              <b>Pembayaran Piutang SO - Distribusi</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GD2 ?>" type="text" readonly class="form-control input-sm" name="GD2" id="GD2">
                </div>
                <input value="<?php echo $GD2nm ?>" type="text"  class="form-control ac input-sm" name="GD2nm" id="GD2nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GK3 ?>" type="text" readonly class="form-control input-sm" name="GK3" id="GK3">
                </div>
                <input value="<?php echo $GK3nm ?>" type="text"  class="form-control ac input-sm" name="GK3nm" id="GK3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $GK4 ?>" type="text" readonly class="form-control input-sm" name="GK4" id="GK4">
                </div>
                <input value="<?php echo $GK4nm ?>" type="text"  class="form-control ac input-sm" name="GK4nm" id="GK4nm">
              </div>
              <br>
              <b>Pengiriman Barang SO - Distribusi</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $HD1 ?>" type="text" readonly class="form-control input-sm" name="HD1" id="HD1">
                </div>
                <input value="<?php echo $HD1nm ?>" type="text"  class="form-control ac input-sm" name="HD1nm" id="HD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Penjualan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $HK1 ?>" type="text" readonly class="form-control input-sm" name="HK1" id="HK1">
                </div>
                <input value="<?php echo $HK1nm ?>" type="text"  class="form-control ac input-sm" name="HK1nm" id="HK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $HK3 ?>" type="text" readonly class="form-control input-sm" name="HK3" id="HK3">
                </div>
                <input value="<?php echo $HK3nm ?>" type="text"  class="form-control ac input-sm" name="HK3nm" id="HK3nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $HD2 ?>" type="text" readonly class="form-control input-sm" name="HD2" id="HD2">
                </div>
                <input value="<?php echo $HD2nm ?>" type="text"  class="form-control ac input-sm" name="HD2nm" id="HD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $HK2 ?>" type="text" readonly class="form-control input-sm" name="HK2" id="HK2">
                </div>
                <input value="<?php echo $HK2nm ?>" type="text"  class="form-control ac input-sm" name="HK2nm" id="HK2nm">
              </div>
              <br>
              <b>FInalize SO - Distribusi</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ID1 ?>" type="text" readonly class="form-control input-sm" name="ID1" id="ID1">
                </div>
                <input value="<?php echo $ID1nm ?>" type="text"  class="form-control ac input-sm" name="ID1nm" id="ID1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $IK1 ?>" type="text" readonly class="form-control input-sm" name="IK1" id="IK1">
                </div>
                <input value="<?php echo $IK1nm ?>" type="text"  class="form-control ac input-sm" name="IK1nm" id="IK1nm">
              </div>
              <br>
              <b>Retur SO - Distribusi</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Retur Penjualan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $JD1 ?>" type="text" readonly class="form-control input-sm" name="JD1" id="JD1">
                </div>
                <input value="<?php echo $JD1nm ?>" type="text"  class="form-control ac input-sm" name="JD1nm" id="JD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $JD3 ?>" type="text" readonly class="form-control input-sm" name="JD3" id="JD3">
                </div>
                <input value="<?php echo $JD3nm ?>" type="text"  class="form-control ac input-sm" name="JD3nm" id="JD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kas (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $JK1 ?>" type="text" readonly class="form-control input-sm" name="JK1" id="JK1">
                </div>
                <input value="<?php echo $JK1nm ?>" type="text"  class="form-control ac input-sm" name="JK1nm" id="JK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $JD2 ?>" type="text" readonly class="form-control input-sm" name="JD2" id="JD2">
                </div>
                <input value="<?php echo $JD2nm ?>" type="text"  class="form-control ac input-sm" name="JD2nm" id="JD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $JK2 ?>" type="text" readonly class="form-control input-sm" name="JK2" id="JK2">
                </div>
                <input value="<?php echo $JK2nm ?>" type="text"  class="form-control ac input-sm" name="JK2nm" id="JK2nm">
              </div>
              <br>

            </div>
          </div>
        </div>
        <!-- so Konsumen2 -->
        <div class="tab-pane " id="tab4">
          <div class="row">
            <div class="col-md-12">
              <b>Pembayaran Uang Muka SO - Konsumen2</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KD1 ?>" type="text" readonly class="form-control input-sm" name="KD1" id="KD1">
                </div>
                <input value="<?php echo $KD1nm ?>" type="text"  class="form-control ac input-sm" name="KD1nm" id="KD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KK1 ?>" type="text" readonly class="form-control input-sm" name="KK1" id="KK1">
                </div>
                <input value="<?php echo $KK1nm ?>" type="text"  class="form-control ac input-sm" name="KK1nm" id="KK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KK2 ?>" type="text" readonly class="form-control input-sm" name="KK2" id="KK2">
                </div>
                <input value="<?php echo $KK2nm ?>" type="text"  class="form-control ac input-sm" name="KK2nm" id="KK2nm">
              </div>
              <br>
              <b>Pembayaran Piutang SO - Konsumen2</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" readonly class="form-control input-sm" placeholder="sesuai tipe pembayaran">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KD2 ?>" type="text" readonly class="form-control input-sm" name="KD2" id="KD2">
                </div>
                <input value="<?php echo $KD2nm ?>" type="text"  class="form-control ac input-sm" name="KD2nm" id="KD2nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KK3 ?>" type="text" readonly class="form-control input-sm" name="KK3" id="KK3">
                </div>
                <input value="<?php echo $KK3nm ?>" type="text"  class="form-control ac input-sm" name="KK3nm" id="KK3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $KK4 ?>" type="text" readonly class="form-control input-sm" name="KK4" id="KK4">
                </div>
                <input value="<?php echo $KK4nm ?>" type="text"  class="form-control ac input-sm" name="KK4nm" id="KK4nm">
              </div>
              <br>
              <b>Pengiriman Barang SO - Konsumen2</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $LD1 ?>" type="text" readonly class="form-control input-sm" name="LD1" id="LD1">
                </div>
                <input value="<?php echo $LD1nm ?>" type="text"  class="form-control ac input-sm" name="LD1nm" id="LD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Penjualan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $LK1 ?>" type="text" readonly class="form-control input-sm" name="LK1" id="LK1">
                </div>
                <input value="<?php echo $LK1nm ?>" type="text"  class="form-control ac input-sm" name="LK1nm" id="LK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $LK3 ?>" type="text" readonly class="form-control input-sm" name="LK3" id="LK3">
                </div>
                <input value="<?php echo $LK3nm ?>" type="text"  class="form-control ac input-sm" name="LK3nm" id="LK3nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $LD2 ?>" type="text" readonly class="form-control input-sm" name="LD2" id="LD2">
                </div>
                <input value="<?php echo $LD2nm ?>" type="text"  class="form-control ac input-sm" name="LD2nm" id="LD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $LK2 ?>" type="text" readonly class="form-control input-sm" name="LK2" id="LK2">
                </div>
                <input value="<?php echo $LK2nm ?>" type="text"  class="form-control ac input-sm" name="LK2nm" id="LK2nm">
              </div>
              <br>
              <b>FInalize SO - Konsumen2</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Uang Muka (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $MD1 ?>" type="text" readonly class="form-control input-sm" name="MD1" id="MD1">
                </div>
                <input value="<?php echo $MD1nm ?>" type="text"  class="form-control ac input-sm" name="MD1nm" id="MD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $MK1 ?>" type="text" readonly class="form-control input-sm" name="MK1" id="MK1">
                </div>
                <input value="<?php echo $MK1nm ?>" type="text"  class="form-control ac input-sm" name="MK1nm" id="MK1nm">
              </div>
              <br>
              <b>Retur SO - Konsumen2</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Retur Penjualan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ND1 ?>" type="text" readonly class="form-control input-sm" name="ND1" id="ND1">
                </div>
                <input value="<?php echo $ND1nm ?>" type="text"  class="form-control ac input-sm" name="ND1nm" id="ND1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ND3 ?>" type="text" readonly class="form-control input-sm" name="ND3" id="ND3">
                </div>
                <input value="<?php echo $ND3nm ?>" type="text"  class="form-control ac input-sm" name="ND3nm" id="ND3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kas (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $NK1 ?>" type="text" readonly class="form-control input-sm" name="NK1" id="NK1">
                </div>
                <input value="<?php echo $NK1nm ?>" type="text"  class="form-control ac input-sm" name="NK1nm" id="NK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $ND2 ?>" type="text" readonly class="form-control input-sm" name="ND2" id="ND2">
                </div>
                <input value="<?php echo $ND2nm ?>" type="text"  class="form-control ac input-sm" name="ND2nm" id="ND2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Harga Pokok (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $NK2 ?>" type="text" readonly class="form-control input-sm" name="NK2" id="NK2">
                </div>
                <input value="<?php echo $NK2nm ?>" type="text"  class="form-control ac input-sm" name="NK2nm" id="NK2nm">
              </div>
              <br>

            </div>
          </div>
        </div>
        <div class="tab-pane " id="tab9">
          <div class="row">
            <div class="col-md-9">
              <b>BL Putus</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Retur Jual (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $OD1 ?>" type="text" readonly class="form-control input-sm" name="OD1" id="OD1">
                </div>
                <input value="<?php echo $OD1nm ?>" type="text"  class="form-control ac input-sm" name="OD1nm" id="OD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Keluaran (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $OD3 ?>" type="text" readonly class="form-control input-sm" name="OD3" id="OD3">
                </div>
                <input value="<?php echo $OD3nm ?>" type="text"  class="form-control ac input-sm" name="OD3nm" id="OD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kas (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $OK1 ?>" type="text" readonly class="form-control input-sm" name="OK1" id="OK1">
                </div>
                <input value="<?php echo $OK1nm ?>" type="text"  class="form-control ac input-sm" name="OK1nm" id="OK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $OD2 ?>" type="text" readonly class="form-control input-sm" name="OD2" id="OD2">
                </div>
                <input value="<?php echo $OD2nm ?>" type="text"  class="form-control ac input-sm" name="OD2nm" id="OD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> HPP (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $OK2 ?>" type="text" readonly class="form-control input-sm" name="OK2" id="OK2">
                </div>
                <input value="<?php echo $OK2nm ?>" type="text"  class="form-control ac input-sm" name="OK2nm" id="OK2nm">
              </div>
              <br>

            </div>
          </div>
        </div>
        <!-- PEMBELIAN -->
        <div class="tab-pane " id="tab5">
          <div class="row">
            <div class="col-md-9">
              <b>BL Putus</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $PD1 ?>" type="text" readonly class="form-control input-sm" name="PD1" id="PD1">
                </div>
                <input value="<?php echo $PD1nm ?>" type="text"  class="form-control ac input-sm" name="PD1nm" id="PD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $PD2 ?>" type="text" readonly class="form-control input-sm" name="PD2" id="PD2">
                </div>
                <input value="<?php echo $PD2nm ?>" type="text"  class="form-control ac input-sm" name="PD2nm" id="PD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Masukan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $PD3 ?>" type="text" readonly class="form-control input-sm" name="PD3" id="PD3">
                </div>
                <input value="<?php echo $PD3nm ?>" type="text"  class="form-control ac input-sm" name="PD3nm" id="PD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $PK1 ?>" type="text" readonly class="form-control input-sm" name="PK1" id="PK1">
                </div>
                <input value="<?php echo $PK1nm ?>" type="text"  class="form-control ac input-sm" name="PK1nm" id="PK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $PK2 ?>" type="text" readonly class="form-control input-sm" name="PK2" id="PK2">
                </div>
                <input value="<?php echo $PK2nm ?>" type="text"  class="form-control ac input-sm" name="PK2nm" id="PK2nm">
              </div>

              <br>
              <b>BL .</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $QD1 ?>" type="text" readonly class="form-control input-sm" name="QD1" id="QD1">
                </div>
                <input value="<?php echo $QD1nm ?>" type="text"  class="form-control ac input-sm" name="QD1nm" id="QD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $QD2 ?>" type="text" readonly class="form-control input-sm" name="QD2" id="QD2">
                </div>
                <input value="<?php echo $QD2nm ?>" type="text"  class="form-control ac input-sm" name="QD2nm" id="QD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN Masukan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $QD3 ?>" type="text" readonly class="form-control input-sm" name="QD3" id="QD3">
                </div>
                <input value="<?php echo $QD3nm ?>" type="text"  class="form-control ac input-sm" name="QD3nm" id="QD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $QK1 ?>" type="text" readonly class="form-control input-sm" name="QK1" id="QK1">
                </div>
                <input value="<?php echo $QK1nm ?>" type="text"  class="form-control ac input-sm" name="QK1nm" id="QK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $QK2 ?>" type="text" readonly class="form-control input-sm" name="QK2" id="QK2">
                </div>
                <input value="<?php echo $QK2nm ?>" type="text"  class="form-control ac input-sm" name="QK2nm" id="QK2nm">
              </div>
              <br>
              <b>RETUR PEMBELIAN</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $RD1 ?>" type="text" readonly class="form-control input-sm" name="RD1" id="RD1">
                </div>
                <input value="<?php echo $RD1nm ?>" type="text"  class="form-control ac input-sm" name="RD1nm" id="RD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $RD2 ?>" type="text" readonly class="form-control input-sm" name="RD2" id="RD2">
                </div>
                <input value="<?php echo $RD2nm ?>" type="text"  class="form-control ac input-sm" name="RD2nm" id="RD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $RK1 ?>" type="text" readonly class="form-control input-sm" name="RK1" id="RK1">
                </div>
                <input value="<?php echo $RK1nm ?>" type="text"  class="form-control ac input-sm" name="RK1nm" id="RK1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Selisih HPP (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $RK2 ?>" type="text" readonly class="form-control input-sm" name="RK2" id="RK2">
                </div>
                <input value="<?php echo $RK2nm ?>" type="text"  class="form-control ac input-sm" name="RK2nm" id="RK2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> PPN MASUKAN (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $RK3 ?>" type="text" readonly class="form-control input-sm" name="RK3" id="RK3">
                </div>
                <input value="<?php echo $RK3nm ?>" type="text"  class="form-control ac input-sm" name="RK3nm" id="RK3nm">
              </div>

            </div>
          </div>
        </div>
        <!-- kontrabon -->
        <div class="tab-pane " id="tab6">
          <div class="row">
            <div class="col-md-9">
              <b>Pembayaran Kontrabon</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $SD1 ?>" type="text" readonly class="form-control input-sm" name="SD1" id="SD1">
                </div>
                <input value="<?php echo $SD1nm ?>" type="text"  class="form-control ac input-sm" name="SD1nm" id="SD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $SD2 ?>" type="text" readonly class="form-control input-sm" name="SD2" id="SD2">
                </div>
                <input value="<?php echo $SD2nm ?>" type="text"  class="form-control ac input-sm" name="SD2nm" id="SD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pembayaran (K)</button>
                </div>
                <input type="text" class="form-control input-sm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Charge (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $SK1 ?>" type="text" readonly class="form-control input-sm" name="SK1" id="SK1">
                </div>
                <input value="<?php echo $SK1nm ?>" type="text"  class="form-control ac input-sm" name="SK1nm" id="SK1nm">
              </div>
              <b>Pengurangan Harga Pembelian</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Debit (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TD1 ?>" type="text" readonly class="form-control input-sm" name="TD1" id="TD1">
                </div>
                <input value="<?php echo $TD1nm ?>" type="text"  class="form-control ac input-sm" name="TD1nm" id="TD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kredit (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TK1 ?>" type="text" readonly class="form-control input-sm" name="TK1" id="TK1">
                </div>
                <input value="<?php echo $TK1nm ?>" type="text"  class="form-control ac input-sm" name="TK1nm" id="TK1nm">
              </div>
              <b>Penambahan Harga Pembelian</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Debit (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TD2 ?>" type="text" readonly class="form-control input-sm" name="TD2" id="TD2">
                </div>
                <input value="<?php echo $TD2nm ?>" type="text"  class="form-control ac input-sm" name="TD2nm" id="TD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kredit (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TK2 ?>" type="text" readonly class="form-control input-sm" name="TK2" id="TK2">
                </div>
                <input value="<?php echo $TK2nm ?>" type="text"  class="form-control ac input-sm" name="TK2nm" id="TK2nm">
              </div>
              <b>Pengurangan Harga Retur Pembelian</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Debit (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TD3 ?>" type="text" readonly class="form-control input-sm" name="TD3" id="TD3">
                </div>
                <input value="<?php echo $TD3nm ?>" type="text"  class="form-control ac input-sm" name="TD3nm" id="TD3nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kredit (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TK3 ?>" type="text" readonly class="form-control input-sm" name="TK3" id="TK3">
                </div>
                <input value="<?php echo $TK3nm ?>" type="text"  class="form-control ac input-sm" name="TK3nm" id="TK3nm">
              </div>
              <b>Penambahan Harga Retur Pembelian</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Debit (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TD4 ?>" type="text" readonly class="form-control input-sm" name="TD4" id="TD4">
                </div>
                <input value="<?php echo $TD4nm ?>" type="text"  class="form-control ac input-sm" name="TD4nm" id="TD4nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn  "></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Kredit (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $TK4 ?>" type="text" readonly class="form-control input-sm" name="TK4" id="TK4">
                </div>
                <input value="<?php echo $TK4nm ?>" type="text"  class="form-control ac input-sm" name="TK4nm" id="TK4nm">
              </div>

            </div>
          </div>
        </div>
        <!-- penyesuain stok -->
        <div class="tab-pane " id="tab7">
          <div class="row">
            <div class="col-md-9">
              <b>Penambahan Stok</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $UD1 ?>" type="text" readonly class="form-control input-sm" name="UD1" id="UD1">
                </div>
                <input value="<?php echo $UD1nm ?>" type="text"  class="form-control ac input-sm" name="UD1nm" id="UD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Pendapatan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $UK1 ?>" type="text" readonly class="form-control input-sm" name="UK1" id="UK1">
                </div>
                <input value="<?php echo $UK1nm ?>" type="text"  class="form-control ac input-sm" name="UK1nm" id="UK1nm">
              </div>
              <br>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Biaya (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $UD2 ?>" type="text" readonly class="form-control input-sm" name="UD2" id="UD2">
                </div>
                <input value="<?php echo $UD2nm ?>" type="text"  class="form-control ac input-sm" name="UD2nm" id="UD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Persediaan (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $UK2 ?>" type="text" readonly class="form-control input-sm" name="UK2" id="UK2">
                </div>
                <input value="<?php echo $UK2nm ?>" type="text"  class="form-control ac input-sm" name="UK2nm" id="UK2nm"> 
              </div>
              <br>

            </div>
          </div>
        </div>
        <div class="tab-pane " id="tab8">
          <div class="row">
            <div class="col-md-9">
              <b>Pencairan Giro Masuk</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Rek. Bank (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" class="form-control input-sm">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang Cek/Giro (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $VK1 ?>" type="text" readonly class="form-control input-sm" name="VK1" id="VK1">
                </div>
                <input value="<?php echo $VK1nm ?>"  type="text"  class="form-control ac input-sm" name="VK1nm" id="VK1nm">
              </div>
              <b>Pencairan Giro Keluar</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang Cek/Giro (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $VD1 ?>" type="text" readonly class="form-control input-sm" name="VD1" id="VD1">
                </div>
                <input value="<?php echo $VD1nm ?>" type="text"  class="form-control ac input-sm" name="VD1nm" id="VD1nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Rek. Bank (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" class="form-control input-sm">
                </div>
              </div>
              <b>Pencairan Transfer Masuk</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Rek. Bank (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" class="form-control input-sm">
                </div>
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Piutang Cek/Giro (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $VK2 ?>" type="text" readonly class="form-control input-sm" name="VK2" id="VK2">
                </div>
                <input value="<?php echo $VK2nm ?>" type="text"  class="form-control ac input-sm" name="VK2nm" id="VK2nm">
              </div>
              <b>Pencairan Transfer Keluar</b>
              <div class="input-group">
                <div class="input-group-btn">
                  <button type="button" class="btn"> Hutang Cek/Giro (D)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input value="<?php echo $VD2 ?>" type="text" readonly class="form-control input-sm" name="VD2" id="VD2">
                </div>
                <input value="<?php echo $VD2nm ?>" type="text"  class="form-control ac input-sm" name="VD2nm" id="VD2nm">
              </div>
              <div class="input-group">
                <div class="input-group-btn kredit"></div>
                <div class="input-group-btn">
                  <button type="button" class="btn"> Rek. Bank (K)</button>
                </div>
                <div class="input-group-btn" style="width:164px">
                  <input type="text" class="form-control input-sm">
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- tabs -->
  </div>
</section>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('input.form-control.ac').attr('readonly',true);
  });

  $('input.form-control.ac').autocomplete({
    serviceUrl: site+'autocomplete/cari_perkiraan',
    autoSelectFirst:true,
    onSelect: function (data){
      $(this).val(data.nama);
      $(this).closest("div.input-group").find('input[readonly]').val(data.id);
    }
  });
  function edit() {
    if (<?php echo cek_akses('sjt-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      $('input.form-control.ac').removeAttr('readonly');
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_close').removeAttr("disabled");
      $('#btn_edit').attr("disabled",true);
    }
  }
  function simpan() {
    if (<?php echo cek_akses('sjt-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      form = $('#form');
      inp = $(form).find('input');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"setjuoto/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        if (data.trim()=="simpan") {
          showMsg('Informasi','Setting jurnal transaksi berhasil disimpan');
          batal();
        }else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
  function batal() {
    $('input.form-control.ac').attr('readonly',true);
    $('#btn_simpan').attr("disabled",true);
    $('#btn_close').attr("disabled",true);
    $('#btn_edit').removeAttr("disabled");
  }
</script>