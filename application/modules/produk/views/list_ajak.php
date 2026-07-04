<?php $nopoto = site_url('assets/images/no_photo_produk.png'); ?>
<div class="table-responsive">
  <table class="table table-bordered" onload="load_img()">
    <thead>
      <tr>
        <th>No</th>
        <th class="text-center">Foto</th>
        <th class="text-center">Fml</th>
        <th>Kode Produk</th>
        <th>Nama Produk</th>
        <th>Merk</th>
        <th>Jenis</th>
        <th>Kategori</th>
        <th>New Post</th>
        <th>Supplier</th>
        <th>Satuan</th>
        <th>KW</th>
        <th>Isi</th>
        <th>Ukuran</th> 
        <th>.</th> 
        <th>Pajangan</th> 
        <th>Jasa</th>  
        <th>Lock</th> 
        <th>Kode Alternatif</th>
      </tr>
    </thead>
    <tbody><?php
    foreach ($produk_data as $produk)
    {
      ?>
      <tr ondblclick="show_detail('<?php echo $produk->PdANo ?>')">
       <td width="20px" class="text-center"><?php echo ++$start ?></td>
       <td class="text-center" style="padding: 0" class="td-img-container">
        <?php
            $src_foto = $nopoto;
            $fto_src = $produk->PdRefSuppFoto;
          
        ?>
        <img src="" onerror="this.onerror=null; this.src='<?=$src_foto?>'" alt="<?php echo $produk->PdANo ?>" class="img-thumb-table" onclick="img_box(this)">
        <input type="hidden" id="fto_src" name="fto_src" value="<?= $fto_src ?>">
        <input type="hidden" id="link_foto" name="link_foto" value="<?= $src_foto ?>">

      </td>
      <td class="text-center"><?php echo $produk->PdFormula=='Y'?'<span class="label label-success">YES</span>':
      '<span class="label label-danger"> NO</span>' ?></td>
      <td class="text-center"><a href="#" onclick="show_detail('<?php echo $produk->PdANo ?>')"><?php echo $produk->PdANo ?></a></td>
      <td><?php echo $produk->PdNm ?></td>
      <td><?php echo $produk->MrNm ?></td>
      <td><?php echo $produk->JnsNm ?></td>
      <td><?php echo $produk->KtgNm ?></td>
      <td><?php echo $produk->ktgnm_new ?></td>
      <td><?php echo $produk->SpNm ?></td>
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
      <td><?php echo $produk->PdNoAlter ?></td>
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

<script>
  load_img();
  function load_img() {
    imgs = $('img.img-thumb-table');
    ids = "";
    for (var i = 0; i < imgs.length; i++) {
      ids += $(imgs[i]).attr("alt")+";";
    }
    $.ajax({
      url: site+"produk/get_foto",
      type: "post",
      data: {'ids':ids},
      beforeSend: function() {
        $(imgs).attr("src","<?php echo site_url('assets/images/img_loading.gif') ?>");
      },
    })
    .done(function (data){
      dt = data.split(";");
      for (var i = 0; i < dt.length; i++) {
        if(dt[i].trim()==""){
          
          if($('#fto_src').val() == "sup"){
            $(imgs[i]).attr("src",$('#link_foto').val());
          }else{
            $(imgs[i]).attr("src","<?php echo site_url('assets/images/no_photo_produk.png') ?>");
          }

         

        } else {
          $(imgs[i]).attr("src",dt[i]);
        }
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
</script>