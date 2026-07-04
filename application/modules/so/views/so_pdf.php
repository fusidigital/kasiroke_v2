<!doctype html>
<html>
<head>
    <title>Sales Order</title>
    <style>
       html, body {
           font-family: sans-serif;
       }

        @page {
             margin: 0;
             font-family: sans-serif;
             size: 21.50cm 21.50cm;
        }


        .word-table {
            border:none;
            border-collapse: collapse;
            width: 100%;
        }
        .word-table th, .word-table td{
            padding: 5px 5px;
            vertical-align: top;
        }
        .word-table thead th,.word-table tfoot th,
        .word-table thead td,.word-table tfoot td{
            border:1px solid #000;
        }
        h3,h2,h1,h4,p,pre{
            margin-top: 0;
            margin-bottom: 0;
            font-family: sans-serif;
        }
        pre,p {

            font-family: sans-serif;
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
                <td colspan="2" nowrap><h1 style="font-size: 24px">Penjualan 
                </h1></td> 
            </tr>
            <tr>
                <td nowrap><b><?php echo $SOdata->inv ?></b></td>                
            </tr>
            <tr>
                <?php 
                    $tgl = tgl($SOdata->SOTgl)." ".$SOdata->SOJam;
                ?>
                <td>Tanggal : <?php echo $tgl ?></td>
            </tr>
            <tr>
                <td>Catatan : <?php echo $SOdata->SOKet ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi kanan">
        <table border="0" style="border:none;">
            <tr>
                <td colspan="2" align="right" nowrap><h1 style="font-size: 16px;"><?php echo getconfig("nmpt") ?></h1>
                    <?php if ($SOdata->SOPrint>1): ?>
                <small style="font-size:13px;">Cetakan Ke-<?php echo $SOdata->SOPrint; ?></small>
            <?php endif ?></td>
            </tr>
            <tr>
                <td align="right">Customer</td>
            </tr>
            <tr>
                <td align="right">
                <?php 
                    echo $SOdata->SOCsNm."<br>";
                    echo $SOdata->SOAlmt."<br>";
                    echo $SOdata->CsTelp;
                ?>
                </td>
            </tr>

        </table>
    </div>

    <table class="word-table" style="margin-bottom: 5px">
        <thead>
          <tr style="font-size:12px;">
            <th nowrap class="text-left">Kode</th>
            <th nowrap class="text-left">Deskripsi Produk</th>
            <th nowrap class="text-right">Harga</th>
            <th nowrap class="text-right">Diskon</th>
            <th nowrap class="text-right">Harga</th>
            <th nowrap class="text-right">Jumlah</th>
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
                <td nowrap  class="txt-big">'.substr($row->PdNm,0,50).' '.implode(" ", array_slice(explode(" ", $row->MrNm), 0, 1)).'</td>
                <td nowrap  class="text-right">'.rp(hrg_asli($row->DSOHrgSatNet, $row->DSOPs1, $row->DSOPs2, $row->DSOPs3, $row->DSORp)).'</td>
                <td nowrap  class="text-right">'.$dis.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DSOHrgSatNet).'</td>
                <td nowrap  class="text-right txt-big">'.$row->DSOQty.''.$row->PdSat.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>
            </tr>';
            $total += ($row->DSOQty*$row->DSOHrgSatNet);
            $total_qty += $row->DSOQty;
        }
        for ($j=$i; $j < 5; $j++) { 
            echo "<tr><td colspan='7'>&nbsp;</td></tr>";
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
                    <td style="border: none;" class="text-right "><strong>SUB TOTAL Rp. </strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOValue) ?></td>
                </tr>
                <tr>
                    <td style="border: none;" class="text-right "><strong>PEMBAYARAN Rp. </strong></td>
                    <td style="border: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOTotByr) ?></td>
                </tr>
                <tr>
                    <td style="border-bottom: none;" class="text-right "><strong>KEKURANGAN Rp. </strong></td>
                    <td style="border-bottom: none;" class="text-right txt-xbig" colspan="2"><?php echo rp($SOdata->SOValue-$SOdata->SOTotByr) ?></td>
                </tr>
            </table>
        </div>
        </td>
    </tr>
    <tr>
    <td colspan="10">Jumlah : <?php echo $total_qty ?></td>
    </tr>
</tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td width="40%"></td>
            <td class="text-center" width="20%">
            Diterima Oleh<br><br><br><br><br>
            _______________________<br>
            </td>
        </tr>
    </table>

    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>