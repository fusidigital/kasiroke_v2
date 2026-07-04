<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Pilih</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">BM #</th>
        <th class="text-center">Gudang</th>
        <th class="text-center">SJ Supplier</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
      </tr>
    </thead>
    <tbody><?php
    if (isset($data)) {
      $i=0;
      foreach ($data as $row)
        { $i++;
          ?>
          <tr>
            <td width="20px"><?php echo ++$start ?>
              <input type="hidden" name="po" class="po" value="<?php echo substr($row->BMANo, 0,15) ?>">
              <input type="hidden" name="konsi" class="konsi" value="<?php echo $row->POKonsy ?>">
              <input type="hidden" name="tglpo" class="tglpo" value="<?php echo $row->POTgl ?>">
              <input type="hidden" name="poket" class="poket" value="<?php echo $row->POKet ?>">
              <input type="hidden" name="BMTgl" class="BMTgl" value="<?php echo $row->BMTgl ?>">
              <input type="hidden" name="GdKd" class="GdKd" value="<?php echo $row->GdKd ?>">
              <input type="hidden" name="GdNm" class="GdNm" value="<?php echo $row->GdNm ?>">
              <input type="hidden" name="BMKet" class="BMKet" value="<?php echo $row->BMKet ?>">
            </td>
            <td class="text-center"><button type="button" class="btn btn-info btn-xs pilih" >Pilih</button></td>
            <td class="text-center"><?php echo $row->BMTgl ?></td>
            <td class="text-center"><?php echo $row->BMANo ?></td>
            <td class="text-center"><?php echo $row->GdKd ?></td>
            <td><?php echo $row->BMSJSupp ?></td>
            <td><?php echo $row->BMKet ?></td>
            <td class="text-center"><?php echo $row->SpANo ?></td>
            <td><?php echo $row->SpNm ?></td>
          </tr>
          <?php
        }
      }
      ?>
    </tbody>
  </table>
</div>

<div class="col-md-6">
  <?php echo $pagination ?>
</div>
<div class="col-md-6">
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
</div>

<script type="text/javascript">
  $('#modal_cari_bm button.pilih').click(function() {
    pilih_bm($(this).closest('tr'));
    $('#modal_cari_bm').modal('hide');
  });
  $('#modal_cari_bm table>tbody>tr').dblclick(function() {
    pilih_bm($(this));
    $('#modal_cari_bm').modal('hide');
  });

</script>