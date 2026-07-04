<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.POANo" class="text-center">No</th>
        <th data="a.POTag" class="text-center">Cabang</th>
        <th data="d.UsrNm" class="text-center">User</th>
        <th data="a.POTgl" class="text-center">Tanggal</th>
        <th data="a.POANo" class="text-center">Kode Transaksi</th>
        <?php if(cek_akses('spls')=='1'){ ?>
        <th data="b.SPANo" class="text-center">Kode Supplier</th>
        <th data="b.SPNm" class="text-center">Nama Supplier</th>
        <?php } ?>
        <th data="c.GdNm" class="text-center">Gudang</th>
        <th data="a.POAlmt" class="text-center">Alamat</th>
        <th data="a.POKet" class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody><?php
    if (isset($po_data)) {
      $i=0;
      foreach ($po_data as $row){ 
        $i++; 
        $nm = explode(' ', $row->UsrNm); 
        $nm = $nm[0];
        $cls = "";
        if ($row->po>$row->bm && $row->bm>0) {
          $cls = "danger";
        } else if ($row->bm==$row->po) {
          $cls = "success";
        } else if (trim($row->POAppUsr)=="" || trim($row->POAppDirUsr)=="BLM"){
          $cls = "warning";
        }
        $bgclr='';
        if($row->POAppUsr!=''){
          $bgclr='#ccffff';
        }
        if($row->POAppUsrStore!=''){
          $bgclr='#e6e6ff';
        }
        if($row->POAppDirUsr!=''){
          $bgclr='#fff';
        }
      ?>
      <tr ondblclick="show_detail('<?php echo $row->POANo ?>')" style="background-color:<?=$bgclr?>;" class="<?= $cls ?>">
        <td width="20px" class="text-center"><?php echo ++$start ?></td>
        <td><?php echo $row->id_cabang ?></td>
        <td class="text-center"><?php echo $nm ?></td>
        <td class="text-center"><?php echo tgl($row->POTgl) ?></td>
        <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->POANo ?>')"><?php echo $row->POANo ?></a></td>
        <?php if(cek_akses('spls')=='1'){ ?>
        <td class="text-center"><?php echo $row->SpANo ?></td>
        <td><?php echo $row->SpNm ?></td>
        <?php } ?>
        <td class="text-center"><?php echo $row->GdKd ?></td>
        <td><?php echo $row->POAlmt ?></td>
        <td><?php echo $row->POKet ?></td>
      </tr>
      <?php
    }
  }
  ?>
</tbody>
</table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });
</script>
