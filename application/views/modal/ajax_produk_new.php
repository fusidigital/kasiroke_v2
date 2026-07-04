<style>
  th {
    text-align: center;
  }
</style>
<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th onclick="slctall()">Pilih <input type="checkbox" id="cbtl" /></th>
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
        <th style="display: none;">HPL</th> 
        <th style="display: none;">HBL</th> 
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $produk) { ?>
        <tr class="trdata">
          <td style="text-align: right;"><?php echo ++$start ?>
          <input type="hidden" name="hjk" class="hjk" value="<?php echo rp($produk->PdHrgJKNet) ?>">
          <input type="hidden" name="pl" class="pl" value="<?php echo rp($produk->PdHrgPL) ?>" target="<?=$produk->PdANo?>">
          <input type="hidden" name="hpp" class="hpp" value="<?php echo rp($produk->PdHrgBeliNet) ?>">
          <input type="hidden" name="hpps1" class="hpps1" value="<?php echo rp($produk->PdHrgBeliPs1) ?>">
          <input type="hidden" name="hpps2" class="hpps2" value="<?php echo rp($produk->PdHrgBeliPs2) ?>">
          <input type="hidden" name="hpps3" class="hpps3" value="<?php echo rp($produk->PdHrgBeliPs3) ?>">
        </td>
        <td class="text-center"><input type="checkbox" class="cbpd" /></td>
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
        <td style="display: none;"><?=$produk->PdHrgPL?></td>
        <td style="display: none;"><?=$produk->PdHrgBeliNet?></td>
      </tr>
      <?php
    }
    ?>
  </tbody>
</table>
</div>
<div class="box-footer clearfix">
  <?php echo $pagination ?>
  <button class="btn btn-success" style="float: right; margin-top: 10px;" onclick="pilih_new()">Selesai</button>
</div>
<script type="text/javascript">
// $('#modal_cari_produk button.pilih').click(function() {
//   pilih_produk($(this).closest('tr'))
//   $('#modal_cari_produk').modal('hide')
// })
// $('#modal_cari_produk table>tbody>tr').dblclick(function() {
//   pilih_produk($(this))
//   $('#modal_cari_produk').modal('hide')
// })

$('.trdata').click(function() {
  $(this).find('.cbpd').trigger('click')
})
$('.cbpd').click(function(e) { e.stopPropagation() })
$('#cbtl').click(function(e) {
  e.stopPropagation()
  if($('#cbtl').is(':checked')) {
    $('.cbpd,#cbtl').prop("checked", true)
  } else {
    $('.cbpd,#cbtl').prop("checked", false)
  }
})

function slctall() {
  if($('#cbtl').is(':checked')) {
    $('.cbpd,#cbtl').prop("checked", false)
  } else {
    $('.cbpd,#cbtl').prop("checked", true)
  }
}
</script>