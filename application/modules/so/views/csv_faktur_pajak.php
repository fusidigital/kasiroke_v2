<?php 
    //echo 'DPP;PPN;PPnBM;StatusApproval;TanggalAproval;Keterangan;Penandatangan;Referensi;UserPerekam;TanggalRekam;UserPengubah;TanggalUbah'.chr(13);
  //  echo 'PdANo;PdNm;DSOHrgSatNet;DSOQty;TotHrgSat'.chr(13);
  $all_dpp=0;
  $all_ppn=0;
  $setPpn = getconfig("ppn");
    foreach ($SO_pd as $row) {
        if ($row->PdPPN=="Y") {
            $total_dpp = $row->DSOQty*$row->DSOHrgSatNet;
            $all_dpp +=$total_dpp;
        } else {
            $total_dpp = ($row->DSOQty*$row->DSOHrgSatNet)/$setPpn;
            $all_dpp +=$total_dpp;
        }
        
        $TotHrgSat=$row->DSOHrgSatNet*$row->DSOQty;
        $Ppn=$TotHrgSat-$total_dpp;
        $all_ppn+=$Ppn;
        echo number_format($total_dpp,2,",",".").';'.number_format($Ppn,2,",",".").';0;Belum Approve;;;;'.$row->SOANo.';HENKY;'.date('d/m/Y H:i:s').';;'.chr(13);
    }
   // echo  number_format($all_dpp,2,",",".").' - '.number_format($all_ppn,2,",",".").''.chr(13);

?>
