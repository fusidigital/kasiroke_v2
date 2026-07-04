<div class="box-body">
  <div class="table-responsive">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>No</th>
          <th>Formula</th>
          <th>Kode Produk</th>
          <th>Nama Produk</th>
          <th>Jenis</th>
          <th>Merk</th>
          <th>Satuan</th>
          <th>KW</th>
          <th>Isi</th>
          <th>Ukuran</th> 
        </tr>
      </thead>
      <tbody><?php
      foreach ($formula_data as $formula)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $formula->PdANo ?>')">
          <td width="20px"><?php echo ++$start ?></td>
          <td><?php echo $formula->PdFormula=="Y"?'<span class="label label-info label-sm">YES</span>':'<span class="label label-warning label-sm">NO</span>' ?></td>
          <td><?php echo $formula->PdANo ?></td>
          <td><?php echo $formula->PdNm ?></td>
          <td><?php echo $formula->JnsNm ?></td>
          <td><?php echo $formula->MrNm ?></td>
          <td><?php echo $formula->PdSat ?></td>
          <td><?php echo $formula->PdKw ?></td>
          <td><?php echo $formula->PdIsi ?></td>
          <td><?php echo $formula->PdUkrn ?></td>
        </tr>
        <?php
      }
      ?>
    </tbody>
  </table>
</div>
</div>
<div class="col-md-8">
  <?php echo $pagination ?>
</div>