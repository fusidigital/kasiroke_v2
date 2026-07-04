<div class="table-responsive" >
  
  
  
  <table class="table table-bordered">
    <thead>
      <tr>
        
        
        <th class="text-center">KODE PRODUK</th>
        <th class="text-center">NAMA BARANG</th>
        <th class="text-center">HARGA SATUAN</th>
        <th class="text-center">JUMLAH</th>
        <th class="text-center">DPP</th>
        <th class="text-center">PPN</th>
        <th class="text-center">PPnBM</th>
      </tr>
    </thead>
    <tbody id="dt_detail">
      <?php 
        $dpptot = 0;
        $ppntot = 0;

        foreach ($produkSo as $keySo => $valSo) {
          $ht = $valSo->DSOHrgSatNet*$valSo->DSOQty;
          $dpp = $ht / 1.1;
          $ppn = $ht - $dpp;
          $dpptot += ($valSo->DSOHrgSatNet*$valSo->DSOQty) / 1.1;
          $ppntot += $ht - $dpp;
          echo '<tr>

                  <td>'.$valSo->PdANo.'</td>
                  <td>'.$valSo->PdNm.'</td>
                  <td>'.number_format($valSo->DSOHrgSatNet,2,'.',',').'</td>
                  <td class="text-right">'.$valSo->DSOQty.'</td>
                  <td class="text-right">'.number_format($dpp,2,'.',',').'</td>
                  <td class="text-right">'.number_format($ppn,2,'.',',').'</td>
                  <td class="text-right">0</td>

                </tr>';
        }
      ?>
      
    </tbody>
  </table>
  
</div>  
<div class="col-sm-12">
  <label class="col-sm-4 control-label text-left">Dasar Pengenaan Pajak (DPP)</label>
  <div class="col-sm-8 control-label text-left" id="dpp">
      
      <?php echo number_format(floor($dpptot),0,'.',',');?>
      <input type="hidden" value ="<?php echo $dpptot ?>" name="dppget" id="dppget">
      <input type="hidden" name="dppadd" value="<?php echo $dpptot ?>" id="dppadd">
      
  </div>
</div>
<div class="col-sm-12">
  <label class="col-sm-4 control-label text-left">Pajak Pertambahan Nilai (PPN)</label>
  <div class="col-sm-8 control-label text-left" id="ppn">
  <?php echo number_format(floor($ppntot),0,'.',',');?>
  <input type="hidden" value ="<?php  echo $ppntot ?>" name="ppnget" id="ppnget">
  <input type="hidden" name="ppnadd" value="<?php echo $ppntot ?>" id="ppnadd">
  
  
  </div>
</div>
<div class="col-sm-12">
  <label class="col-sm-4 control-label text-left">Pajak Penjualan atas Barang Mewah (PPnBM)</label>
  <div class="col-sm-8 control-label text-left" id="ppnbm">
      0
  </div>
</div>
<div class="form-group">
  <div class="col-sm-3">
    <br />
    <div class="col-sm-6"><button type="button" onclick="backLawan()" class="btn btn-warning btn-block btn-sm" name="TmbBackDokumen" id="TmbBackDokumen">Kembali</button></div>
  </div>
</div>
