        <div class="table-responsive">
          <table class="table table-bordered" onload="load_img()">
            <thead>
              <tr>
                <th class="text-center">
                  <div class="checkbox" style="
    margin: 0;
">
                  <label style="
    font-weight: bold;
    margin: 0;
    padding-bottom: 0;
">
                  <input type="checkbox" onclick="pilih_semua()" id="selectall" name="selectall" value="Y" style="margin-top: 6px;">Pilih</label></div></th>
                <th class="text-center">No</th>
                <th class="text-center">Foto</th>
                <th class="text-center">Fml</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori Baru</th>
                <th>Merk</th>
                <th>Supplier</th>
                <th>Jenis</th>
                <th>Kategori</th>
              </tr>
            </thead>
            <tbody><?php
            foreach ($produk_data as $produk)
            {
              ?>
              <tr>
               <td class="text-center"><input type="checkbox" class="pilih" name="pilih[<?= $start ?>]" value="<?= $produk->PdANo ?>"></td>
               <td class="text-center"><?php echo ++$start ?></td>
               <td class="text-center" style="padding: 0" class="td-img-container">
                <img src="" alt="<?php echo $produk->PdANo ?>" class='img-thumb-table'>
              </td>
               <td class="text-center"><?php echo $produk->PdFormula=='Y'?'<span class="label label-success">YES</span>':
               '<span class="label label-danger"> NO</span>' ?></td>
               <td class="text-center"><a href="#" onclick="show_detail('<?php echo $produk->PdANo ?>')"><?php echo $produk->PdANo ?></a></td>
               <td><?php echo $produk->PdNm ?></td>
               <td><?php echo $produk->KtgNm ?></td>
               <td><?php echo $produk->MrNm ?></td>
               <td><?php echo $produk->SpNm ?></td>
               <td><?php echo $produk->JnsNm ?></td>
               <td></td>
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
              $(imgs[i]).attr("src","<?php echo site_url('assets/images/no_photo_produk.png') ?>");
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

      function pilih_semua() {
        sa = $("#selectall").is(":checked");
        if (sa) {
          $(".pilih").prop("checked",true);
        } else {
          $(".pilih").prop("checked",false);
        }
      }
    </script>