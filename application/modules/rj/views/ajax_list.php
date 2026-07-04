<div class="table-responsive" >
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th data="t.RJTgl">Tanggal Return</th>
        <th data="t.RJANo">Cabang</th>
        <th data="t.RJANo">NO Retur</th>
        <th data="SUM(e.DRJHrgSatNet)">Total</th>
        <th data="t.GdANo">Gudang</th>
        <th data="t.RJKet">Keterangan</th>
        <th data="t.RJTglBM">Tanggal BM</th>
        <th data="t.RJRefBSO">Potongan Pembayaran</th>
        <th data="so.SOSales">Kode Sales</th>
        <th data="s.SaNm">Nama Sales</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($rj_data)) {
        $i=0;
        foreach ($rj_data as $rj)
          { $i++;

            ?>
            <tr ondblclick="show_detail('<?php echo $rj->RJANo ?>')">
              <td><?php echo tgl($rj->RJTgl); ?></td>
              <td><?php echo $rj->id_cabang ?></td>
              <td><?php echo $rj->RJANo ?></td>
              <td><?php echo rp($rj->total) ?></td>
              <td><?php echo $rj->GdKd ?></td>
              <td><?php echo $rj->RJKet ?></td>
              <td><?php echo tgl($rj->RJTglBM) ?></td>
              <td><?php echo $rj->RJRefBSO ?></td>
              <td><?php echo $rj->SaANo ?></td>
              <td><?php echo $rj->SaNm ?></td>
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
</div>
<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

</script>