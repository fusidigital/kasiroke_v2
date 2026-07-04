
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-body form-horizontal">
      <div class="row" style="margin-top: -15px; background-color: #eee; padding: 15px 15px 0 15px;">
        <div class="col-sm-4">
          <div class="form-group">
            <label class="control-label col-sm-4 text-left">#Jurnal</label>  
            <div class="col-sm-8">
              <input type="hidden" name="btn" value="Simpan">
              <input type="text" readonly id="jmano" readonly name="jmano" class="form-control input-sm" placeholder="(AUTO)" value="">
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-4 text-left">Tanggal</label>  
            <div class="col-sm-8">
              <input type="text" readonly name="jmtgl" required class="form-control input-sm date" value="">
            </div>
          </div>
        </div>
        <div class="col-sm-8">
          <div class="form-group">
            <label class="control-label col-sm-2 text-left">Keterangan</label>  
            <div class="col-sm-10" >
              <textarea name="jmket" readonly class="form-control input-sm required" rows="3"></textarea>
            </div>
          </div>
        </div>
      </div>
      
      <div class="row" style="margin: 0;">
        <div class="col-sm-6">
          <h3 style="padding-right: 10px;">
            <u>ASET</u>
            <span class="pull-right total_activa" style="font-weight: bold;">0</span>
            <span class="pull-right" style="margin-right: 10px">TOTAL ASET : </span>
          </h3>
          <div class="form-group">
            <div class="input-group">
              <input type="text" readonly name="cari_act" class="form-control" placeholder="Kode / Nama Akun Perkiraan">
              <div class="input-group-btn">
                <button type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
              </div>
            </div>
          </div>
          <table class="table table-bordered table-stripped" id="tblact">
            <thead>
              <tr>
                <th class="text-center">NO</th>
                <th>#Akun</th>
                <th>Nama Akun Perkiraan</th>
                <th class="text-center">Nominal</th>
              </tr>
            </thead>
            <tbody>
              <?php $i=0; foreach ($activa as $row): $i++; ?>
              <tr>
                <td class="text-center"><?php echo $i ?></td>
                <td><?php echo $row->AcPKd ?></td>
                <td><?php echo $row->AcPNm ?></td>
                <td>
                  <input type="hidden" name="acpkd_a[<?php echo ($i-1) ?>]" value="<?php echo $row->AcPKd ?>">
                  <input type="text" readonly class="form-control input-sm currency" name="acpkdval_a[<?php echo ($i-1) ?>]">
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="text-right"><strong>TOTAL ASET:</strong></td>
              <td class="total_activa currency" style="font-weight: bold;"></td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="col-sm-6">
        <h3 style="padding-right: 10px;">
          <u>KEWAJIBAN DAN EKUITAS</u>
          <span class="pull-right total_pasiva" style="font-weight: bold;">0</span>
          <span class="pull-right" style="margin-right: 10px">TOTAL : </span>
        </h3>
        <div class="form-group">
          <div class="input-group">
            <input type="text" readonly name="cari_act" class="form-control" placeholder="Kode / Nama Akun Perkiraan">
            <div class="input-group-btn">
              <button type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
            </div>
          </div>
        </div>
        <table class="table table-bordered table-stripped" id="tblpas">
          <thead>
            <tr>
              <th class="text-center">NO</th>
              <th>#Akun</th>
              <th>Nama Akun Perkiraan</th>
              <th class="text-center">Nominal</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=0; foreach ($pasiva as $row): $i++; ?>
            <tr>
              <td class="text-center"><?php echo $i ?></td>
              <td><?php echo $row->AcPKd ?></td>
              <td><?php echo $row->AcPNm ?></td>
              <td>
                <input type="hidden" name="acpkd_p[<?php echo ($i-1) ?>]" value="<?php echo $row->AcPKd ?>">
                <input type="text" readonly class="form-control input-sm currency" name="acpkdval_p[<?php echo ($i-1) ?>]">
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
        <tfoot>
          <tr>
            <td class="text-right" colspan="3"><strong>TOTAL KEWAJIBAN DAN EKUITAS :</strong></td>
            <td class="total_pasiva currency" style="font-weight: bold;"></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
</div>

