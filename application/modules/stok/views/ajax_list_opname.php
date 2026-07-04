<div class="slimScrollDiv" style="height: 75vh;">
  <div class="table-responsive" style="margin-bottom: 0">
    <table class="table table-bordered" id="tabel-opn">
      <thead>
        <tr>
          <th data="a.PdANo"> Barcode </th>
          <th data="a.PdNm"> Produk </th>
          <th data="MrNm"> Merk </th>
          <th data="total_sistem"> Sistem </th>
          <th data="fisik_1"> Fisik 1 </th>
          <th data="fisik_2"> Fisik 2 </th>
          <th data="fisik_3"> Fisik 3 </th>
          <th data="user_1"> User 1 </th>
          <th data="user_2"> User 2 </th>
          <th data="user_3"> User 3 </th>
          <th data="selisih"> Selisih </th>
        </tr>
      </thead>
      <tbody>
        <?php if ($opn) { ?>
          <?php foreach ($opn as $stk) { ?>
            <tr>
              <td><?= $stk->PdANo; ?></td>
              <td><?= $stk->PdNm; ?></td>
              <td><?= $stk->MrNm; ?></td>
              <td><?= $stk->total_real; ?></td>
              <td><?= $stk->fisik_a; ?></td>
              <td><?= $stk->fisik_b; ?></td>
              <td><?= $stk->fisik_c; ?></td>
              <td><?= $stk->user_a; ?></td>
              <td><?= $stk->user_b; ?></td>
              <td><?= $stk->user_c; ?></td>
              <td><?= $stk->selisih; ?></td>
            </tr>
          <?php } ?>
        <?php }else{?>
          <tr><td colspan="15"><b style="text-align: center;">Stok Produk Kosong</b></td></tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script type="text/javascript">
</script>