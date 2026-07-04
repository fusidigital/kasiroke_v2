        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Pilih</th>
                <th>Fml</th> 
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Supplier</th>
                <th>Jenis</th>
                <th>Merk</th>
                <th>Kode Alternatif</th>
                <th>Satuan</th>
                <th>KW</th>
                <th>Isi</th>
                <th>Ukuran</th> 
                <th>.</th> 
                <th>Pajangan</th> 
                <th>Jasa</th>  
                <th>Lock</th> 
            </tr>
        </thead>
        <tbody><?php
        foreach ($data as $produk)
        {
          ?>
          <tr>
             <td><?php echo ++$start ?>
              <input type="hidden" name="hjk" class="hjk" value="<?php echo rp($produk->PdHrgJKNet) ?>">
              <input type="hidden" name="pl" class="pl" value="<?php echo rp($produk->PdHrgPL) ?>">
              <input type="hidden" name="hpp" class="hpp" value="<?php echo rp($produk->PdHrgBeliNet) ?>">
              <input type="hidden" name="hpps1" class="hpps1" value="<?php echo rp($produk->PdHrgBeliPs1) ?>">
              <input type="hidden" name="hpps2" class="hpps2" value="<?php echo rp($produk->PdHrgBeliPs2) ?>">
              <input type="hidden" name="hpps3" class="hpps3" value="<?php echo rp($produk->PdHrgBeliPs3) ?>">
          </td>
          <td class="text-center"><button type="button" class="btn btn-info btn-xs pilih" >Pilih</button></td>
          <td class="text-center"><?php echo $produk->PdFormula ?></td>
          <td><?php echo $produk->PdANo ?></td>
          <td><?php echo $produk->PdNm ?></td>
          <td><?php echo $produk->SpNm ?></td>
          <td><?php echo $produk->JnsNm ?></td>
          <td><?php echo $produk->MrNm ?></td>
          <td><?php echo $produk->PdNoAlter ?></td>
          <td><?php echo $produk->PdSat ?></td>
          <td><?php echo $produk->PdKw ?></td>
          <td><?php echo $produk->PdIsi ?></td>
          <td><?php echo $produk->PdUkrn ?></td>
          <td class="text-center"><?php echo $produk->PdKonsy=='Y'?'<span class="label label-warning">Yes</span>':
          '<span class="label label-info"> No</span>' ?></td>
          <td class="text-center"><?php echo $produk->PdPajak=='Y'?'<span class="label label-warning">Yes</span>':
          '<span class="label label-info"> No</span>' ?></td>
          <td class="text-center"><?php echo $produk->PdJasa=='Y'?'<span class="label label-warning">Yes</span>':
          '<span class="label label-info"> No</span>' ?></td>
          <td class="text-center"><?php echo $produk->PdLock=='Y'?'<span class="label label-warning">Yes</span>':
          '<span class="label label-info"> No</span>' ?></td>
      </tr>
      <?php
  }
  ?>
</tbody>
</table>
</div>
<div class="box-footer clearfix">
  <?php echo $pagination ?>
</div>
<script type="text/javascript">
    $('#modal_cari_produk button.pilih').click(function() {
        pilih_produk($(this).closest('tr'));
        $('#modal_cari_produk').modal('hide');
    });
    $('#modal_cari_produk table>tbody>tr').dblclick(function() {
        pilih_produk($(this));
        $('#modal_cari_produk').modal('hide');
    });
</script>