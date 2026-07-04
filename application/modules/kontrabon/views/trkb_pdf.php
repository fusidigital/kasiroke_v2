<!doctype html>
<html>
<head>
    <title>Kontrabon</title>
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
        .word-table thead th,
        .word-table thead td{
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
            font-size: 13px;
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
            font-size: 12px;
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
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="bagi">
        <table class="word-table" border="0" style="border:none;">
            <tr>
                <td colspan="3"><h1>KONTRA BON (KB)</h1></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->KBANo ?> 
                <small style="font-size:11px;"><?php echo $data->KBPrint<=1?"":"Cetakan Ke-".$data->KBPrint; ?></small></h3></td>
            </tr>
            <tr>
                <?php
                    $tgl = tgl($data->KBTgl);
                ?>
                <td>Tanggal : <?php echo $tgl ?></td>
            </tr>
            <tr>
                <td width="20px" style="word-break: break-word;">Keterangan : <?php echo $data->KBKet ?></td>    
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none">
<!--             <tr>
                <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td align="right"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right"><?php echo getconfig("kota") ?></td>
            </tr>
            <tr>
                <td>Kepada Yth. Bpk/Ibu <?php echo $data->SpCP ?></td>
            </tr>
        </table>
        <table style="border:1px solid #000;">
            <tr>
                <td colspan="2" style="height:56px;">
                <?php 
                    echo $data->SpANo.' '.$data->SpNm."<br>";
                    echo $data->SpAlmt."<br>";
                    echo "Email : ".$data->SpEmail."<br>";

                    $tgl = $det[0]->tgl;
                    $top=date_create(substr($tgl,0,4).'-'.substr($tgl, 4,2).'-'.substr($tgl, 6,2));
                    date_add($top,date_interval_create_from_date_string($data->SpTOP." days"));

                    $top_max=date_create(substr($tgl,0,4).'-'.substr($tgl, 4,2).'-'.substr($tgl, 6,2));
                    date_add($top_max,date_interval_create_from_date_string($data->SpTOPMax." days"));

                    // echo "TOP : <strong>".date_format($top,'d-m-Y')."</strong> ";
                    // echo "s.d <strong>".date_format($top_max,'d-m-Y')."</strong><br>";
                    echo "TOP : ".$data->SpTOP." Hari | TOP MAX. : ".$data->SpTOPMax." Hari";
                ?>
                </td>
            </tr>
            <tr>
                <td ><?php echo $data->SpKota; ?></td>
                <td class="text-right"><?php echo "Telp. ".$data->SpTelp." / Fax. ".($data->SpFax==""?"-":$data->SpFax); ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left">Jenis</th>
            <th class="text-left">No Referensi</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Penyesuaian</th>
            <th class="text-right">Total</th>
        </tr>
        </thead>
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        foreach ($det as $row) {
            $i++;
            $jns = "Pembelian";
            echo '<tr>
                <td class="text-left txt-big">'.$jns.'</td>
                <td class="txt-big">'.$row->DKBRefNo.'</td>
                <td class="text-right txt-big">'.rp($row->DKBHrgNet - $row->DKBHrgAdj).'</td>
                <td class="text-right">'.rp($row->DKBHrgAdj).'</td>
                <td class="text-right txt-big">'.rp($row->DKBHrgNet).'</td>
            </tr>';
            $total += ($row->DKBHrgNet);
        }
        for ($j=$i; $j < 5; $j++) { 
            echo "<tr><td colspan='5'>&nbsp;</td></tr>";
        }
            echo "<tr><td style='border-bottom:1px solid #000;' colspan='5'>&nbsp;</td></tr>";
    ?>
    </tbody>
    <tfoot>
    <tr>
        <?php 
        $i = 0;
        $totbyr = 0;
        foreach ($byr as $row) {
            $totbyr += $row->BKBRp;
        }
        $sisa = abs($total-$totbyr);
        $tot = array($total,$totbyr,$sisa);
        $txt = array("TOTAL Rp.","BAYAR Rp.","SISA Rp.");
        foreach ($byr as $row) {
            $i++;
            $jns = "Pembayaran :";
            if ($i>1) {
                $jns = "";
            }
            $tgl = '';
            if ($row->GiTglTmpo!=NULL) {
                $tgl = ", Jatuh Tempo: ".tgl($row->GiTglTmpo);
            }
            echo '<tr>
                <td class="text-left txt-big">'.$jns.'</td>
                <td class="" colspan="2">'.rp($row->BKBRp).' - '.$row->TBKd.' '.$row->BKBRefNo.' '.$row->BKBBank.' '.$row->BKBKet.' (Tgl Byr: '.tgl($row->BKBTgl).$tgl.')</td>
                <td class="text-right txt-big"><strong>'.$txt[$i-1].'</strong></td>
                <td class="text-right txt-big"><strong>'.rp($tot[$i-1]).'</strong></td>
            </tr>';
        }
        for ($j=$i; $j < 3; $j++) { 
            $jns = "Pembayaran :";
            if ($j>0) {
                $jns = "";
            }
            echo '<tr>
                <td class="text-left txt-big">'.$jns.'</td>
                <td class="" colspan="2"></td>
                <td class="text-right txt-big"><strong>'.$txt[$j].'</strong></td>
                <td class="text-right txt-big"><strong>'.rp($tot[$j]).'</strong></td>
            </tr>';
        }
            echo "<tr><td style='border-top:1px solid #000;' colspan='5'>&nbsp;</td></tr>";

         ?>
    </tr>
    </tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td class="text-center" width="20%">
            Disetujui Oleh<br><br><br><br><br>
            ( __________________ )<br>
            Accounting & CC
            </td>
            <td class="text-center" width="20%">
            Disetujui Oleh<br><br><br><br><br>
            ( __________________ )<br>
            MD/MA
            </td>
            <td class="text-center" width="20%">
            Diketahui Oleh<br><br><br><br><br>
            ( __________________ )<br>
            Direktur
            </td>
            <td class="text-center" width="20%">
            Dibuat Oleh<br><br><br><br><br>
            ( __________________ )<br>
            Finance
            </td>
            <td class="text-center" width="20%">
            Diterima Oleh<br><br><br><br><br>
            ( __________________ )<br>
            Supplier
            </td>
        </tr>
    </table>


    <script type="text/javascript">
          window.print();
    </script>
</body>
</html>
