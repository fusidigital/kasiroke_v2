<div class="table-responsive">

  <table class="table table-bordered">

    <thead>

      <tr>

        <th data="a.POANo" class="text-center">No</th>

        <th data="d.UsrNm" class="text-center">User</th>

        <th data="a.POTgl" class="text-center">Tanggal</th>

        <th data="a.POANo" class="text-center">Transaksi</th>

        <th data="b.SPANo" class="text-center">Kode Supplier</th>

        <th data="b.SPNm" class="text-center">Nama Supplier</th>


        <th data="c.GdNm" class="text-center">Gudang</th>

        <th data="a.POAlmt" class="text-center">Alamat</th>

        <th data="a.POKet" class="text-center">Keterangan</th>

        <th data="a.POLock" class="text-center">Kunci</th>

      </tr>

    </thead>

    <tbody>

      <?php

      if (isset($po_data)) {

        $i=0;

        foreach ($po_data as $row) { 

          $i++;

          $nm = explode(' ', $row->UsrNm); $nm = $nm[0];

          $cls = "";

          if ($row->po>$row->bm && $row->bm>0) {

            $cls = "danger";

          } else if ($row->bm==$row->po) {

            $cls = "success";

          }

        $bgclr='';

        if($row->POAppUsr!=''){

          $bgclr='#ccffff';

        }

        if($row->POAppDirUsr!=''){

          $bgclr='#fff';

        }


          ?>

          <tr ondblclick="show_detail('<?php echo $row->POANo ?>')" style="background-color:<?=$bgclr?>;" class="<?php echo $cls;?>">

            <td width="20px"><?php echo ++$start ?></td>

            <td class="text-center"><?php echo $nm ?></td>

            <td class="text-center"><?php echo tgl($row->POTgl) ?></td>

            <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->POANo ?>')"><?php echo $row->POANo ?></a></td>

            <td class="text-center"><?php echo $row->SpANo ?></td>

            <td><?php echo $row->SpNm ?></td>

            <td class="text-center"><?php echo $row->GdKd ?></td>

            <td><?php echo $row->POAlmt ?></td>

            <td><?php echo $row->POKet ?></td>

            <td class="text-center"><?php echo style_yn($row->POLock) ?></td>

          </tr>

          <?php

        }

      }

      ?>

    </tbody>

  </table>

</div>



<div class="col-sm-6">

  <?php echo $pagination ?>

</div>

<script type="text/javascript">

  $(".table thead th").click(function() {

    $('#kolom').val($(this).attr("data"));

  })

  <?php if (count($po_data)>0) { ?>

    $(function() { get_bm() })

  <?php } ?>

</script>

