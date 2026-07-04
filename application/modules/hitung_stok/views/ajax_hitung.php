<?php
foreach ($data as $row)
{
    $gdano = @$row->GdANo;
    $pdano = @$row->PdANo;
    $pdseri = @$row->PdSeri;
    $qtyup = ($row->stok_hitung-$row->stoksistem);

    if ($pdano!='' && $gdano!='' && $qtyup!='') {
        $up = $qtyup;
        $kondisi = array(
            'GdANo'     => $gdano,
            'PdANo'     => $pdano, 
            'PdSeri'    => $pdseri, 
        );
        $q = $this->db->where($kondisi)->get("trstok");
        if ($q->num_rows()==0) {
            $kondisi['QtyAwal'] = $up;
            $kondisi['QtyUpdate'] = 0;
            $this->db->insert("trstok",$kondisi);
        } else {
            $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$up.") 
                WHERE GdANo='".$gdano."' AND PdANo='".$pdano."' AND PdSeri='".$pdseri."'");
        }
            //log hisstok
        $dthisstok = array(
            'noref' => date('YmdHis'), 
            'PdANo' => $pdano, 
            'PdSeri' => $pdseri, 
            'GdANo' => $gdano, 
            'in' => $up, 
            'out' => 0,
            'tanggal' => date('ymd'),
            'lastupdate' =>date('ymdHi'),
            'lastuser' => $this->session->userdata("user_id"),
            'ket' => "HITUNG ULANG STOK",
        );
        $this->Log_model->in_hisstok("HITUNG ULANG STOK",$dthisstok);
        echo $dthisstok["PdANo"]."<br>";
    }
}
?>