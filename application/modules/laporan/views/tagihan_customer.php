<!doctype html>
<html>
<head>
    <title>Tagihan</title>
    <style>
       html, body {
           font-family: "Trebuchet MS", Helvetica, sans-serif;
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
            width:55%;
        }
        .bagi.kanan{
            width: 45%;
        }
        .bagi table td {
            vertical-align: top;
            padding:0 5px;
        }
        .txt-red{
            color: #000;
        }
        .txt-big{
            font-size: 16px;
        }
        .txt-xbig{
            font-size: 20px;
        }
    </style>
</head>
<body style="padding-right: 5px;">
    <div class="bagi kiri">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3" nowrap><h1 style="font-size: 24px">TAGIHAN CUSTOMER
                </h1></td> 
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
            <tr>
                <td colspan="2" align="right" nowrap style="font-size:14px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr>
            <tr>
                <td colspan="2" align="right" nowrap><h1 style="font-size: 16px;"><?php echo getconfig("nmpt") ?></h1></td>
            </tr>
            <tr>
                <td colspan="2" align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
            <tr>
                <td style="width: 50%">Customer :</td>
                <td style="width: 50%">ABT :</td>
            </tr>
        </table>
        <table style="border:1px solid #000;">
            <tr>
                <td colspan="2" style="height:56px;">
                <?php 
                    echo $SOdata->CsANo.' '.$SOdata->SOCsNm."<br>";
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
            <th nowrap class="text-left">Kode</th>
            <th nowrap class="text-left">Deskripsi</th>
            <th nowrap class="text-left">Kw</th>
            <th nowrap class="text-left">Merk</th>
            <th nowrap class="text-right">Harga</th>
            <th nowrap class="text-right">Disc</th>
            <th nowrap class="text-right">Harga Satuan</th>
            <th nowrap class="text-right">Qty</th>
            <th nowrap class="text-left">Satuan</th>
            <th nowrap class="text-right">Total</th>
        </tr>
        </thead>
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;

        foreach ($SO_pd as $row) {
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
            echo '<tr style="font-size:14px;">
                <td nowrap  class="text-left txt-big">'.$row->PdANo.'</td>
                <td nowrap  class="txt-big">'.substr($row->PdNm,0,37).'</td>
                <td nowrap >'.$row->PdKw.'</td>
                <td nowrap >'.implode(" ", array_slice(explode(" ", $row->MrNm), 0, 1)).'</td>
                <td nowrap  class="text-right">'.rp(hrg_asli($row->DSOHrgSatNet, $row->DSOPs1, $row->DSOPs2, $row->DSOPs3, $row->DSORp)).'</td>
                <td nowrap  class="text-right">'.$dis.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DSOHrgSatNet).'</td>
                <td nowrap  class="text-right txt-big">'.$row->DSOQty.'</span></td>
                <td nowrap >'.$row->PdSat.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>
            </tr>';
            $total += ($row->DSOQty*$row->DSOHrgSatNet);
            $total_qty += $row->DSOQty;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
    ?>
    </tbody>
<tfoot>  
    <tr>
        <td colspan="10" style="padding: 0">
        <div style="float: left; ">
            <table border="0" style="padding:0">
                <tr>
                    <td style="border: none;" nowrap>Pembayaran : </td>
                    <td style="border: none;" >
                    <?php foreach ($bayar as $byr): ?>
                        <?php echo tgl($byr->BSOTgl)." Rp. ".rp($byr->BSORp)." - ".$byr->TBKd." ".$byr->BSOKet ?><br>
                    <?php endforeach ?>
                    </td>
                </tr>
            </table>
        </div>
        <div style="float: right; min-width: 25%">
            <table border="0" style="padding:0; border-collapse: collapse;">
                <tr>
                    <td style="border: none;" class="text-right "><strong>TOTAL Rp. </strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOValue) ?></td>
                </tr>
                <tr>
                    <td style="border: none;" class="text-right "><strong>BAYAR Rp. </strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOTotByr) ?></td>
                </tr>
                <tr>
                    <td style="border-bottom: none;" class="text-right "><strong>SISA Rp. </strong></td>
                    <td style="border-bottom: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOValue-$SOdata->SOTotByr) ?></td>
                </tr>
            </table>
        </div>
        </td>
    </tr>
    <tr>
    <td style="border-top: none; font-size: 16px;" align="center" colspan="6"> TOTAL POINT SAAT INI : <?php echo $SOdata->SOCsPoin ?></td>
    <td colspan="4" style="font-size: 16px;">Jumlah Qty : <?php echo $total_qty ?></td>
    </tr>
</tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="SOsition:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td width="40%"></td>
            <td class="text-center" width="20%">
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