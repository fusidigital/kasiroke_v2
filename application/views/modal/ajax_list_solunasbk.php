<div class="table-responsive" style="margin-bottom: 0">
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th data="a.SOANo">No</th>
        <th class="text-center">Pilih</th>
        <th data="a.SOTglFnlz">Tgl Final</th>
        <th data="a.SOPOS">POS</th>
        <th data="a.SOTipe">Tipe</th>
        <th data="a.SOTgl">Tanggal</th>
        <th data="a.SOANo">SO</th>
        <th data="a.SOSales">Sales</th>
        <th data="a.SOUsr">Kasir</th>
        <th data="a.SOKet">Keterangan</th>
        <th data="a.SOValue">Total</th>
        <th data="a.SOValue-a.SOTotByr">Sisa Bayar</th>
        <th data="a.SOCsNm">Customer</th>
        <th data="a.SOAlmt">Alamat</th>
        <th data="a.SOHK">HK</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($so_data as $so)
      {
        ?>
        <tr>
          <td><?php echo ++$start ?>
          <input type="hidden" name="csano" class="csano" value="<?php echo $so->CsANo ?>">
        </td>
        <td class="text-center">
          <span class="SaNm" style="display: none;"><?php echo $so->SaNm ?></span>
          <span class="csno" style="display: none;"><?php echo $so->CsANo ?></span>
          <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
        </td>
        <td><?php echo $so->SOTglFnlz ?></td>
        <td><?php echo $so->SOPOS ?></td>
        <td><?php echo $so->SOTipe ?></td>
        <td><?php echo $so->SOTgl ?></td>
        <td><?php echo $so->SOANo ?></td>
        <td><?php echo $so->SOSales ?></td>
        <td><?php echo $so->SOUsr ?></td>
        <td><?php echo $so->SOKet ?></td>
        <td><?php echo rp($so->SOValue) ?></td>
        <td><?php echo rp($so->SOValue-$so->SOTotByr) ?></td>
        <td><?php echo $so->SOCsNm ?></td>
        <td><?php echo $so->SOAlmt ?></td>
        <td><?php echo $so->SOHK ?></td>
      </tr>
      <?php
    }
    ?>
  </tbody>
</table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom_so').val($(this).attr('data'));
    getData_so(0);
  });

  $('#modal_so_lunasbk button.pilih').click(function() {
    pilih($(this).closest('tr'));
    $('#modal_so_lunasbk').modal('hide');
  });
  $('#modal_so_lunasbk table>tbody>tr').dblclick(function() {
    pilih($(this));
    $('#modal_so_lunasbk').modal('hide');
  });

</script>