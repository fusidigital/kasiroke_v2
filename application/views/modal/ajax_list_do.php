<div class="table-responsive" >
  <table class="table table-bordered" >
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Action</th>
        <th class="text-center">Tanggal DO</th>
        <th class="text-center">Tipe SO</th>
        <th class="text-center">Gudang</th>
        <th class="text-center">DO #</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Tanggal BK</th>
        <th class="text-center">Sopir</th>
        <th class="text-center">Booking</th>
        <th class="text-center">Tgl Boking</th>
      </tr>
    </thead>
    <tbody>
      <?php

        $i=0;
        foreach ($do_data as $row)
          { $i++;
            ?>
            <tr class="<?php echo $row->bk=='SUDAH BK'?'success':'' ?>">
            <td class="text-center">
            <span class="almt" style="display: none;"><?php echo $row->SOAlmt ?></span>
            <span class="cus" style="display: none;"><?php echo $row->SOCsNm ?></span>
            <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
            </td>
              <td class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo tgl($row->DOTgl) ?></td>
              <td class="text-center"><?php echo $row->SOTipe ?></td>
              <td class="text-center"><?php echo $row->GdKd ?></td>
              <td class="text-right"><?php echo $row->DOANo ?> </td>
              <td ><?php echo $row->DOKet ?></td>
              <td class="text-center"><?php echo $row->DOTglBK ?></td>
              <td class="text-center"><?php echo $row->DONmSopir ?></td>
              <td class="text-center"><?php echo $row->DOBookTgl!=""?"Y":"N"; ?></td>
              <td class="text-center"><?php echo $row->DOBookTgl ?></td>
            </tr>
            <?php
          }
    
        ?>
      </tbody>
    </table>
  </div>

  <div class="col-md-8">
    <?php echo $pagination ?>
  </div>
  <div class="col-md-4">
    <?php if(count($do_data)>0): ?>
      <h4 style="margin-top:0">Keterangan warna tabel:</h4>
      <table class="table table-bordered">
        <tr>
          <td>Putih</td>
          <td>DO Tersebut <strong>Belum di BK (Barang Keluar)</strong></td>
        </tr>
        <tr class="success">
          <td>Hijau</td>
          <td>DO Tersebut <strong>Sudah di BK (Barang Keluar)</strong></td>
        </tr>
      </table>
    <?php endif ?>
  </div>

  <script type="text/javascript">

    $('#modal_cari_do button.pilih').click(function() {
      pilih_do($(this).closest('tr'));
      $('#modal_cari_do').modal('hide');
    });
    $('#modal_cari_do table>tbody>tr').dblclick(function() {
      pilih_do($(this));
      $('#modal_cari_do').modal('hide');
    });

  </script>