<div class="table-responsive">

  <table class="table table-bordered">

    <thead>

      <tr>

        <th class="text-center">No</th>

        <th class="text-center">Mutasi #</th>

        <th class="text-center">Tanggal</th>

        <th class="text-center">Requester</th>

        <!-- <th class="text-center">Tgl Konfirmasi</th> -->

        <th class="text-center">PM #</th>

        <th class="text-center">Gudang Sumber</th>

        <th class="text-center">Gudang Tujuan</th>

        <th class="text-center">Keterangan</th>

        <th class="text-center">User</th>

      </tr>

    </thead>

    <tbody><?php

    $i=0;

    $clr = "";

    $clr_apprv = "";

    foreach ($data as $row) {
      if($row->RefMu!=""){
        $clr = 'class="text-center success"';
      }else{
        $clr = 'class="text-center"';
      }

      if($row->RMApprvSatu!="" && $row->RMApprvDua=="" && $row->RMApprvTiga==""){
        $clr_apprv = ' style="background-color : #F47C7C"';
      }elseif($row->RMApprvSatu!="" && $row->RMApprvDua!="" && $row->RMApprvTiga==""){
        $clr_apprv = 'style="background-color : #2F8F9D"';
      }elseif($row->RMApprvSatu!="" && $row->RMApprvDua!="" && $row->RMApprvTiga!=""){
        $clr_apprv = 'style="background-color : #FAC213"';
      }else{
        $clr_apprv = 'style="background-color : white"';
      }
      $i++; ?>
        <tr ondblclick="show_detail('<?php echo $row->RMuANo ?>')" >
         <td class="text-center"><?php echo ++$start ?></td>
         <td <?= $clr ?> ><?php echo "<a href='".base_url('mutasi?q='.str_replace("/","_", $row->RefMu))."' target='_blank'>".$row->RefMu."</a>" ?></td>
         <td class="text-center" <?= $clr_apprv ?> ><?php echo tgl($row->RMuTgl) ?></td>
         <td class="text-center" <?= $clr_apprv ?> ><?php echo $row->SaNm ?></td>
         <!-- <td class="text-center"><?php echo $row->RMuKonfTgl ?></td> -->
         <td <?= $clr_apprv ?> ><?php echo $row->RMuANo ?></td>
         <td <?= $clr_apprv ?> ><?php echo $row->GdKd1 ?></td>
         <td <?= $clr_apprv ?> ><?php echo $row->GdKd2 ?></td>
         <td <?= $clr_apprv ?> ><?php echo $row->RMuKet ?></td>
         <td <?= $clr_apprv ?>><?php echo $row->UsrNm ?></td>
       </tr>
       <?php
     }
     
     ?>

   </tbody>

 </table>

</div>

<div class="col-sm-12">

  <?php echo $pagination ?>

</div>