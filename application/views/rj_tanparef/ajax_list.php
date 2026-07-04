<div class="table-responsive" >
  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th data="t.RJTgl">Tanggal Return</th>
        <th data="t.RJANo">NO. RJ#</th>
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

    <?php if (count($rj_data)<5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    })
  <?php endif; ?>
  </script>