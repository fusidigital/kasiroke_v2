<div class="table-responsive" >
<table class="table table-bordered" >
  <thead>
    <tr>
      <th data="a.DOANo" class="text-center"><i class="fa fa-print fa-fw"></i></th>
      <th data="a.DOANo" class="text-center">No</th>
      <th data="a.DOTgl" class="text-center">Tanggal DO</th>
      <th data="c.SOTipe" class="text-center">No Inv</th>
      <th data="a.DOANo" class="text-center">No Transaksi</th>
      <th data="b.GdKd" class="text-center">Gudang</th>
      <th data="a.DOKet" class="text-center">Keterangan</th>
      <th data="a.DOTglBK" class="text-center">Tanggal BK</th>
      <th data="a.DONmSopir" class="text-center">Sopir</th>
      <th data="IF(a.DOBookTgl='','N','Y')" class="text-center">Booking</th>
      <th data="a.DOBookTgl" class="text-center">Tgl Boking</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if (isset($data)) { 
      $i=0;
      foreach ($data as $row)
        { $i++;
          ?>
          <tr ondblclick="show_detail('<?php echo $row->DOANo ?>')" class="<?php echo $row->bk=='SUDAH BK'?'success':'' ?>">
            <td class="text-center <?= $row->DOPrintFaktur>0 ? "bg-red":"" ?>"><?= $row->DOPrintFaktur>0 ? '<i class="fa fa-check fa-fw"></i>':'' ?></td>
            <td class="text-center"><?php echo ++$start ?></td>
            <td class="text-center"><?php echo tgl($row->DOTgl) ?></td>
            <td class="text-center"><?php echo $row->inv ?></td>
            <td class="text-center"><?php echo $row->DOANo ?></td>
            <td class="text-center"><?php echo $row->GdKd ?></td>
            <td ><?php echo $row->DOKet ?></td>
            <td class="text-center"><?php echo $row->DOTglBK ?></td>
            <td class="text-center"><?php echo $row->DONmSopir ?></td>
            <td class="text-center"><?php echo $row->DOBookTgl!=""?"Y":"N"; ?></td>
            <td class="text-center"><?php echo $row->DOBookTgl ?></td>
          </tr>
          <?php
        }
      }
      ?>
    </tbody>
  </table>
  </div>

  <div class="col-md-8">
    <?php echo $pagination ?>
  </div>
  <div class="col-md-4">
    <?php if(count($data)>0): ?>
    <h4 style="margin-top:0">Keterangan warna tabel:</h4>
    <table class="table table-bordered no-margin">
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
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

    <?php if (count($data)<5): ?>
  $('.table-responsive').on('show.bs.dropdown', function () {
    $('.table-responsive').css( "overflow", "inherit" );
  });

  $('.table-responsive').on('hide.bs.dropdown', function () {
    $('.table-responsive').css( "overflow", "auto" );
  });
<?php endif; ?>
  </script>