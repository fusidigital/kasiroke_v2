<!doctype html>
<html>
<head>
    <title>Laporan Retur Pembelian</title>
    <style>
    @page {
       margin: 5mm;
   }
   body{
    font-family: "Arial", Gadget, sans-serif;
}

.word-table {
    border:none;
    border-collapse: collapse;
    width: 100%;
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
}
.txt-red{
    color: #d73925;
}
.txt-big{
    font-size: 13px;
}
</style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>RETUR PEMBELIAN .</h1></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->RBANo ?></h3></td>
            </tr>
            <tr>
                <?php 
                $tgl = tgl($data->RBTgl);
                ?>
                <td style="padding-right:1px;" align="right" width="80">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Supplier :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $data->SpANo.' - '.$data->SpNm ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Sales :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $data->SaANo.' - '.$data->SaNm ?></td>
            </tr>
            <tr style="display: none;">
                <td style="padding-right:1px;" align="right">. :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo ($data->RBKonsy=="N"?"Tidak":"Ya") ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
            <tr>
                <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left">Kode</th>
            <th class="text-left">Deskripsi</th>
            <th class="text-left">Kw</th>
            <th class="text-left">Merk</th>
            <th class="text-right">Qty</th>
            <th class="text-left">Satuan</th>
            <th class="text-right">Harga Satuan</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        foreach ($data_pd as $row) {
            $dis = "";
            if ($row->DRBPs1!=0){
                $dis .= $row->DRBPs1."%";
            }
            if ($row->DRBPs2!=0) {
                $dis .= " + ".$row->DRBPs2."%";
            }
            if ($row->DRBPs3!=0) {
                $dis .= " + ".$row->DRBPs3."%";
            }
            if ($row->DRBRp!=0) {
                $dis .= " + ".number_format($row->DRBRp,2,'.',',');
            }
            if ($dis=="") {
                $dis = "0";
            }
            if (substr($dis, 0, 3)==" + ") {
                $dis = substr($dis, 3);
            }
            $i++;
            echo '<tr>
            <td class="text-left txt-big">'.$row->PdANo.'</td>
            <td class="txt-big">'.$row->PdNm.'</td>
            <td>'.$row->PdKw.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-right txt-big">'.$row->DRBQty.'</span></td>
            <td>'.$row->PdSat.'</td>
            <td class="text-right">'.number_format($row->DRBHrgSatNet,2,'.',',').'</td>
            <td class="text-right txt-big">'.number_format($row->DRBQty*$row->DRBHrgSatNet,2,'.',',').'</td>
            </tr>';
            $total += ($row->DRBQty*$row->DRBHrgSatNet);
            $total_qty += $row->DRBQty;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='8'>&nbsp;</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" style="min-height:28px;"><?php echo $data->RBKet ?></td>
            <th colspan="2" class="txt-big text-right">Total Qty</th>
            <th class="txt-big text-right"><?php echo $total_qty."<br>&nbsp;" ?></th>
            <th class="txt-big" colspan="2" align="right"><strong>TOTAL Rp.</strong></th>
            <th class="txt-big" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
        </tr>
    </tfoot>
</table>
<table <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
    <tr>
        <td class="text-center" width="20%">
            Dibuat Oleh<br><br><br><br><br>
            ( _________________ )<br>
            ACCOUNTING
        </td>
        <td class="text-center" width="20%">
            Menyetujui<br><br><br><br><br>
            ( _________________ )<br>
            GM/AM
        </td>
        <td width="20%"></td>
        <td class="text-center" width="20%">
            Pengirim<br><br><br><br><br>
            ( _________________ )<br>
            Sopir
        </td>
        <td class="text-center" width="20%">
            Penerima<br><br><br><br><br>
            ( _________________ )<br>
            Customer
        </td>
    </tr>
</table>
<script type="text/javascript">
    window.print();
</script>
</body>
</html>