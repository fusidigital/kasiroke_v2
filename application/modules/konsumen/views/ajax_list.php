    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>No</th>
            <th>Sales</th>
            <th>Nama</th>
            <th>Agama</th>
            <th>Telpon</th>
            <th>CP/HP</th>
            <th>Email</th>
            <th>NPWP</th>
            <th>No.Member</th>
            <th>Nama Member</th>
            <th>Keterangan</th>
            <th>Tempo (Hari)</th>
            <th>Alamat</th>
          </tr>
        </thead>
        <tbody><?php
        foreach ($konsumen_data as $konsumen)
        {
          ?>
          <tr ondblclick="show_detail('<?php echo $konsumen->CsANo ?>')">
           <td width="20px"><?php echo ++$start ?></td>
           <td><?php echo $konsumen->sales ?></td>
           <td><?php echo $konsumen->CsNm ?></td>
           <td><?php echo $konsumen->CsAgama ?></td>
           <td><?php echo $konsumen->CsTelp ?></td>
           <td><?php echo $konsumen->CsCP ?></td>
           <td><?php echo $konsumen->CsEmail ?></td>
           <td><?php echo $konsumen->CsNPWP ?></td>
           <td><?php echo $konsumen->CsMbNo ?></td>
           <td><?php echo $konsumen->CsMbNm ?></td>
           <td><?php echo tgl($konsumen->CsMbExp) ?></td>
           <td><?php echo $konsumen->CsKet ?></td>
           <td><?php echo $konsumen->CsTempo ?></td>
           <td><?php echo $konsumen->CsAlmt ?></td>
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
