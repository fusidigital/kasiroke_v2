<!doctype html>
<html>
<head>
    <title>QHOMEMART - Sales Order</title>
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
            vertical-align: top;
            vertical-align: bottom !important;
        }
        .word-table thead th,.word-table tfoot th,
        .word-table thead td,.word-table tfoot td{
            border:1px solid #000; 
            border-left: none;
            border-right: none;
            vertical-align: bottom !important;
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
            font-size: 16px;
        }
        .txt-xbig{
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="bagi kiri">
        <table style="border:none; margin-right:0px;">
            <tr>
                <td colspan="3"><h1 style="font-size: 24px">SALES ORDER (SO) 
                </h1></td> 
            </tr>
            <tr>
                <td style="font-size: 16px"><b><?php echo $SOdata->SOANo ?></b></td>
                <td colspan="2"><strong><?php echo $SOdata->SOTglFnlz!=""?"Tgl Finalize ".tgl($SOdata->SOTglFnlz):"" ?></strong></td>
            </tr>
        </table>
        <table border="0" style="border:none; margin-right:0px;">
            <tr>
                <?php 
                    $tgl = tgl($SOdata->SOTgl)." ".$SOdata->SOJam;
                ?>
                <td style="padding-right:1px; width: 100px" align="right">Tipe:</td>
                <td style="padding-left:1px;" ><strong><?php echo $SOdata->SOTipe ?></strong></td>
            </tr>
            <tr>
                <td style="padding-right:1px;"  align="right">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;"  align="right">Sales :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $SOdata->SOSales.' - '.$SOdata->SaNm ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;"  align="right">Keterangan :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $SOdata->SOKet ?></td>
            </tr>
        </table>
        <table style="width: 100%">
            <tr>
                <td nowrap class="text-right txt-big"><strong>TOTAL SO Rp.</strong></td>
                <td nowrap class="text-right txt-big"><strong><?php echo rp($SOdata->SOValue); ?></strong></td>
                <td nowrap class="text-left txt-big"><strong><?php echo (trim($SOdata->SOTglFnlz)!="" ? " (SUDAH FINALIZE)" : "") ?></strong></td>
            </tr>
            <tr>
                <td nowrap class="text-right txt-big"><strong>SISA BAYAR Rp.</strong></td>
                <td nowrap class="text-right txt-big"><strong><?php echo rp($SOdata->SOValue - $SOdata->SOTotByr) ?></strong></td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </div>
    <div class="bagi kanan">
        <table border="0" style="border:none;">
<!--             <tr>
                <td colspan="2" align="right" style="font-size:14px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td colspan="2" align="right"><h1 style="font-size: 18px;"><?php echo getconfig("nmpt") ?></h1></td>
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
            <th nowrap class="text-center">Tanggal</th>
            <th nowrap class="text-left">Kode Bayar</th>
            <th nowrap class="text-left">Tipe Bayar</th>
            <th nowrap class="text-left">Keterangan</th>
            <th nowrap class="text-right">Pembayaran</th>
            <th nowrap class="text-right">Kembali</th>
        </tr>
        </thead>
    <tbody>
        <?php
        $i = 0;
        $total_byr = 0;
        $total_kbl = 0;
        foreach ($SO_pd as $row) {
            $i++;
            echo '<tr style="font-size:16px;">
                <td nowrap class="txt-big">'.tgl($row->BSOTgl).'</td>
                <td nowrap class="txt-big">'.$row->BSOANo.'</td>
                <td nowrap class="txt-big">'.$row->TBKd.'</td>
                <td nowrap class="txt-big">'.$row->BSOKet.'</td>
                <td nowrap class="text-right txt-xbig">'.rp($row->BSORp).'</td>
                <td nowrap class="text-right txt-xbig">'.rp($row->BSOKbl).'</td>
            </tr>';
            $total_byr += $row->BSORp;
            $total_kbl += $row->BSOKbl;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='6'>&nbsp;</td></tr>";
        }
    ?>
    </tbody>
<tfoot>  
    <tr>
        <td nowrap colspan="4" class="txt-big text-right"><strong>TOTAL RP :</strong></td>
        <td nowrap class="text-right txt-xbig"><strong><?php echo rp($total_byr) ?></strong></td>
        <td nowrap class="text-right txt-xbig"><strong><?php echo rp($total_kbl) ?></strong></td>
    </tr>
</tfoot>
    </table>

    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>