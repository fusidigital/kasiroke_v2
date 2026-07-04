<!doctype html>
<html>
<head>
    <title>Bj Home - Sales Order</title>
    <style>
        html, body {
            font-family: "Trebuchet MS", Helvetica, sans-serif;
            margin: 0;
        }

        @page {
             margin: 0;
             font-family: "Trebuchet MS", Helvetica, sans-serif;
             size: 21.50cm 21.50cm;
        }

        .word-table {
            border:none;
            border-collapse: collapse;
            width: 100%;
        }
        .word-table th, .word-table td{
            padding: 2px 5px;
            vertical-align: bottom;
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
            font-family: Verdana, Geneva, sans-serif;
        }
        pre,p {

            font-family: "Trebuchet MS", Helvetica, sans-serif;
            font-size: 14px;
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
            float: left;
            min-height: 1px;
            display: block;
            margin-bottom: 5px;
        }
        .bagi table, table{
            font-size: 14px;
            width: 100%;
        }
        .bagi.kiri{
            width:50%;
        }
        .bagi.kanan{
            width: 50%;
        }
        .bagi table td {
            vertical-align: top;
            padding:0;
        }
        .txt-red{
            color: #000;
        }
        .txt-big{
            font-size: 18px;
        }
        .txt-xbig{
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="bagi kiri">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1 style="font-size: 24px">FAKTUR PENJUALAN 
                </h1></td> 
            </tr>
            <tr>
                <td style="font-size: 16px"><b><?php echo $SOdata->DOANo ?></b></td>
                <td colspan="2"><strong><?php echo $SOdata->DOTglBK!=""?"Tgl BK : ".tgl($SOdata->DOTglBK):"" ?></strong></td>
            </tr>
            <tr>
                <?php 
                    $tgl = tgl($SOdata->SOTgl)." ".$SOdata->SOJam;
                ?>
                <td style="padding-right:1px;" align="right"><span style="float: left;">Tipe: <strong><?php echo $SOdata->SOTipe ?></strong></span>Tanggal :</td>
                <td style="padding-left:1px;" ><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;"  align="right">Sales :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $SOdata->SOSales.' - '.$SOdata->SaNm ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;"  align="right">Keterangan :</td>
                <td style="padding-left:1px; height: 42px;" colspan="2"><?php echo $SOdata->SOKet ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi kanan">
        <table border="0" style="border:none;">
<!--             <tr>
                <td colspan="2" align="right" style="font-size:14px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td colspan="2" nowrap align="right"><h1 style="font-size: 20px;"><?php echo getconfig("nmpt") ?></h1></td>
            </tr>
            <tr>
                <td colspan="2" align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
            <tr>
                <td colspan="2">Kepada Yth :</td>
            </tr>
        </table>
        <table style="border:1px solid #000;">
            <tr>
                <td colspan="2" style="height:56px;">
                <?php 
                    echo "<strong>".$SOdata->CsANo.' '.$SOdata->SOCsNm."</strong><br>";
                    echo $SOdata->SOAlmt."<br>";
                    echo $SOdata->CsTelp;
                ?>
                </td>
            </tr>

        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
            <tr style="font-size:14px;">
            <td nowrap class="text-left">Kode</td>
            <td nowrap class="text-left">Deskripsi</td>
            <td nowrap class="text-left">Merk</td>
            <td nowrap class="text-right">Pricelist</td>
            <td nowrap class="text-right">Disc</td>
            <td nowrap class="text-right">Harga/Unit</td>
            <td nowrap class="text-right">Qty</td>
            <td nowrap class="text-left">Satuan</td>
            <td nowrap class="text-right">Total</td>
            </tr>
        </thead>
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        $totalsemua = 0;

        foreach ($SO_pd as $row) {
            if ($row->DDOQty>="1") {
               
            $dis = "";
            if ($row->DSOPs1!=0){
                $dis .= $row->DSOPs1."%";
            }
            if ($row->DSOPs2!=0) {
                $dis .= " + ".$row->DSOPs2."%";
            }
            if ($row->DSOPs3!=0) {
                $dis .= " + ".$row->DSOPs3."%";
            }
            if ($row->DSORp!=0) {
                $dis .= " + ".rp($row->DSORp);
            }
            if ($dis=="") {
                $dis = "0";
            }
            if (substr($dis, 0, 3)==" + ") {
                $dis = substr($dis, 3);
            }

            $i++;
            echo '<tr style="font-size:16px;">
                <td nowrap  class="text-left txt-big">'.$row->PdANo.'</td>
                <td nowrap  class="txt-big">'.substr($row->PdNm,0,37).'</td>
                <td nowrap >'.implode(" ", array_slice(explode(" ", $row->MrNm), 0, 1)).'</td>
                <td nowrap  class="text-right">'.rp($row->PdHrgPL).'</td>
                <td nowrap  class="text-right">'.$dis.'</td>
                <td nowrap  class="text-right">'.rp($row->DSOHrgSatNet).'</td>
                <td nowrap  class="text-right txt-big">'.$row->DDOQty.'</span></td>
                <td nowrap >'.$row->PdSat.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DDOQty*$row->DSOHrgSatNet).'</td>
            </tr>';
            $total += ($row->DDOQty*$row->DSOHrgSatNet);
            $total_qty += $row->DDOQty;
            
            }
        }

        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
    ?>
    </tbody>
<tfoot>  
    <tr>
        <td colspan="9" style="padding: 0">
        <div style="float: left; width: 70%">
            <table border="0" style="padding:0">
                <tr>
                    <td style="border: none; width: 113px" class="txt-big" nowrap>Pembayaran :</td>
                    <td style="border: none;" class="txt-big">
                    <?php foreach ($bayar as $byr): ?>
                        <?php echo tgl($byr->BSOTgl)." Rp. ".rp($byr->BSORp-$byr->BSOKbl)." - ".$byr->TBKd." ".$byr->BSOKet ?><br>
                    <?php endforeach ?>
                    </td>
                </tr>
            </table>
        </div>
        <div style="float: right; width: 30%">
            <table border="0" style="padding:0; border-collapse: collapse;">
                <tr>
                    <td style="border: none;" class="text-left txt-big"><strong>TOTAL Rp.</strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><strong><?php echo rp($total) ?></strong></td>
                </tr>
                <tr>
                    <td style="border: none;" class="text-left txt-big"><strong>BAYAR Rp. </strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><strong><?php echo rp($SOdata->SOTotByr) ?></strong></td>
                </tr>
                <tr>
                    <td style="border-bottom: none;" class="text-left txt-big"><strong>SISA Rp. </strong></td>
                    <td style="border-bottom: none;" class="text-right txt-xbig" colspan="2"><strong><?php echo rp($total-$SOdata->SOTotByr) ?></strong></td>
                </tr>
            </table>
        </div>
        </td>
    </tr>
    <tr>
    <td colspan="9" class="text-center txt-big">Jumlah Qty : <?php echo $total_qty ?></td>
    </tr>
</tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="SOsition:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td width="40%"></td>
            <td class="text-center txt-big" width="20%">
            Hormat Kami<br><br><br><br><br>
            ( _______________________ )<br>
            </td>
        </tr>
    </table>

    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>