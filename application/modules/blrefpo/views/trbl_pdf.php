<!doctype html>
<html>
<head>
    <title>Laporan BL Referensi PO</title>
    <style>
    @media print
    {  
        .no-print, .no-print *
        {
            display: none !important;
        }
    }
    @page {
       margin: 5mm;
   }
   body{
    font-family: "Arial", Gadget, sans-serif;
    font-size: 12px;
}
.word-table {
    border:none;
    border-collapse: collapse;
    width: 100%;
    font-size: 12px;
}
.word-table th, .word-table td{
    padding: 2px 5px;
    vertical-align: top;
}
.word-table thead th,.word-table tfoot th,
.word-table thead td,.word-table tfoot td{
    border:1px solid #000; 
    border-left: none;
    border-right: none;
    font-size: 12px;
}
h3,h2,h1,h4,p,pre{
    margin-top: 0;
    margin-bottom: 0;
}
pre,p {
    font-family: "Arial", Gadget, sans-serif;
    font-size: 12px;
}
hr{
    margin-top:10px;
    margin-bottom:10px;
    border-top-color: #000;
}
.text-left{
    text-align: left;
}
.text-center{
    text-align: center;
}
.text-right{
    text-align: right;
}
.bagi{
    width:50%;
    float: left;
    min-height: 1px;
    display: block;
    margin-bottom: 5px;
}
.bagi table, table{
    font-size: 11px;
    width: 100%;
}
.bagi table td {
    vertical-align: top;
    padding:0 5px;
    font-size: 12px;
}
.txt-red{
    color: #000;
}

.txt-big{
    font-size: 15px;
}

.btn-block {
    display: block;
    width: 100%;
}
.btn {
    display: inline-block;
    padding: 6px 12px;
    margin-bottom: 0;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.42857143;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    touch-action: manipulation;
    cursor: pointer;
    -webkit-user-select: none;
    user-select: none;
    background-image: none;
    border: 1px solid transparent;
    border-radius: 4px;
    background: #ec0b0b;
    color: white;
    font-size: 16px;
}
</style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>PURCHASE ORDER</h1><p>[Pengekuan Pembelian]</p></td>
            </tr>
            <tr>
                <td colspan="3"><h2>Referensi PO</h2></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 12px">No.</span> <?php echo $data->BLANo ?><small style="font-size:12px;">&nbsp;&nbsp;&nbsp;<?php echo ($data->BLPrint>1?"Cetakan Ke-".$data->BLPrint : ""); ?></small></h3></td>
            </tr>
            <tr><td>&nbsp;</td></tr>
            <tr>
                <?php  $tgl = tgl($data->BLTgl); ?>
                <td style="padding-right:1px;" colspan="3">Tanggal : <?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" colspan="3">No Invoice : <?php echo $data->BLInvoice ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
<!--             <tr>
                <td align="right" style="font-size:12px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td align="right" class="txt-red"><h2><?php echo getconfig("nmpt") ?></h1></td>
                </tr>
                <tr>
                    <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
                </tr>
                <tr>
                    <td>Supplier :</td>
                </tr>
            </table>
            <table style="border:1px solid #000;">
                <tr>
                    <td colspan="2" style="height:46px;">
                        <?php 
                        echo $data->SpANo.' '.$data->SpNm."<br>";
                        echo $data->SpAlmt;
                        echo " PKP : ".$data->SpPKP;
                        ?>
                    </td>
                </tr>
                <tr>
                    <td ><?php echo "Telp. ".$data->SpTelp." / Fax. ".($data->SpFax==""?"-":$data->SpFax); ?></td>
                    <td class="text-right"><?php echo $data->SpKota; ?></td>
                </tr>
            </table>
        </div>

        <table class="word-table" style="margin-bottom: 0px;">
            <thead>
              <tr>
                <th class="text-left">Kode</th>
                <th class="text-left">Nama Produk</th>
                <th class="text-left">Kw</th>
                <th class="text-left">Merk</th>
                <th class="text-right">Qty</th>
                <th class="text-left"></th>
                <th class="text-left">Harga Satuan</th>
                <th class="text-right">Penyesuaian</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $total = 0;
            $setPpn = get_ppn_rate($data->BLTgl);
            foreach ($pd as $row) {
                $i++;
                $hrg = "@ ".rp($row->hrg_asli)."";
                if ($row->DPOPs1!=0) {
                    $hrg .= " - ".$row->DPOPs1;
                }
                if ($row->DPOPs2!=0) {
                    $hrg .= "-".$row->DPOPs2;
                }
                if ($row->DPOPs3!=0) {
                    $hrg .= "-".$row->DPOPs3;
                }
                if ($row->DPOPs1!=0 || $row->DPOPs2!=0 || $row->DPOPs3!=0) {
                    $hrg .= "%";
                }
                if ($row->DPORp!=0) {
                    $hrg .= " - Rp ".rp($row->DPORp);
                }
                $merk = explode(" ", $row->MrNm);
                echo '<tr>
                <td nowrap class="text-left txt-big">'.$row->PdANo.'</td>
                <td nowrap class="txt-big">'.substr($row->PdNm,0,35).'</td>
                <td>'.$row->PdKw.'</td>
                <td nowrap>'.(isset($merk[0])?$merk[0]:$row->MrNm).'</td>
                <td nowrap class="text-right">'.$row->DBLQty.'</td>
                <td nowrap>'.$row->PdSat.'</td>
                <td nowrap>'.$hrg.'</td>
                <td nowrap class="text-right">'.rp($row->DBLTotAdj).'</td>
                <td nowrap class="text-right">'.rp($row->DBLTotNet).'</td>
                </tr>';
                $total += $row->DBLTotNet;
                if ($data->SpPKP=="Y") {
                    $totdpp = ($total/$setPpn);
                }else{
                    $totdpp = $total;
                }
            }
            for ($j=$i; $j < 7; $j++) { 
                echo "<tr><td colspan='9'>&nbsp;</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th valign="top" style="border-top: 1px solid #000;height: 30px" colspan="5" align="left"><?php echo $data->POKet; ?></th>
                <th valign="top" style="font-size: 14px;" colspan="3" align="right"><strong>TOTAL Rp.</strong></th>
                <th valign="top" style="border-top: 1px solid #000;font-size: 16px;" align="right"><strong><?php echo rp($total) ?></strong></th>
            </tr>
            <tr>
                <th valign="top" style="border: none;font-size: 14px;" colspan="8" align="right"><strong>DPP Rp.</strong></th>
                <th valign="top" style="border: none;font-size: 16px;" align="right"><strong><?php echo rp($totdpp) ?></strong></th>
            </tr>
            <tr>
                <th valign="top" style="border: none;font-size: 14px;" colspan="8" align="right"><strong>PPN <?=($setPpn*100)-100?>% Rp.</strong></th>
                <th valign="top" style="font-size: 16px;" align="right"><strong><?php echo rp($total-$totdpp) ?></strong></th>
            </tr>
        </tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td class="text-center" width="20%">
                Dibuat Oleh<br><br><br><br><br>
                ( ________________ )<br>
            </td>
            <td width="60%"></td>
            <td class="text-center" width="20%">
                Menyetujui<br><br><br><br><br>
                ( ________________ )<br>
            </td>
        </tr>
    </table>
    <button type="button" onclick="javascript:window.print();" class="btn btn-block no-print" title="Hapus Data" onclick="cetak_po()"><i class="fa fa-print fa-2x"></i> Cetak</button>
</body>
</html>
