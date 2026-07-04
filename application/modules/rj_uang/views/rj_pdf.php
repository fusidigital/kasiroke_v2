<!doctype html>
<html>
<head>
    <title>Retur Penjualan</title>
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
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>RETUR PENJUALAN <small style="font-size:11px;"><?php echo $RJdata->SOPrint <=1?"":"Cetakan Ke-".$RJdata->SOPrint; ?></small></h1></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $RJdata->RJANo ?></h3></td>
            </tr>
            <tr>
                <?php
                    $tgl = $RJdata->RJTgl;
                    $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                ?>
                <td style="padding-right:1px;" align="right" width="80">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Gudang :</td>
                <td style="padding-left:1px;"><?php echo $RJdata->GdKd ?> - <?php echo $RJdata->GdNm ?></td>
            </tr>
            <tr>
                <td colspan="2"><?php echo $RJdata->RJTglBM==""?"":"SUDAH BM TGL : ".tgl($RJdata->RJTglBM) ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
<!--        <tr>
                <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td align="right" class="txt-red"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
            <tr>
                <td><?php echo $RJdata->RJRefBSO==""?"":"Sudah Potong Pembayaran : ".$RJdata->RJRefBSO ?></td>
            </tr>
        </table>
        <table style="border:1px solid #000;margin-left:20px;">
            <tr>
                <td colspan="2" style="height:56px;">
                <?php 
                    echo $RJdata->CsANo.' '.$RJdata->SOCsNm."<br>";
                    echo $RJdata->SOAlmt."<br>";
                ?>
                </td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left">Kode</th>
            <th class="text-left">Deskripsi</th>
            <th class="text-right">Seri</th>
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
        foreach ($RJ_pd as $row) {
            $i++;
            echo '<tr>
                <td class="text-left txt-big">'.$row->PdANo.'</td>
                <td class="txt-big">'.$row->PdNm.'</td>
                <td>'.$row->PdSeri.'</td>
                <td>'.$row->PdKw.'</td>
                <td>'.$row->MrNm.'</td>
                <td class="text-right txt-big">'.$row->DRJQty.'</span></td>
                <td>'.$row->PdSat.'</td>
                <td class="text-right">'.number_format($row->DRJHrgSatNet,2,'.',',').'</td>
                <td class="text-right txt-big">'.number_format($row->DRJQty*$row->DRJHrgSatNet,2,'.',',').'</td>
            </tr>';
            $total += ($row->DRJQty*$row->DRJHrgSatNet);
            $total_qty += $row->DRJQty;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
    ?>
    </tbody>
    <tfoot>
    <tr>
        <td colspan="2" style="min-height:28px;"><?php echo $RJdata->RJKet ?></td>
        <th colspan="2" class="txt-big text-right">Total Qty</th>
        <th class="txt-big text-right"><?php echo $total_qty."<br>&nbsp;" ?></th>
        <th class="txt-big" colspan="3" align="right"><strong>TOTAL Rp.</strong></th>
        <th class="txt-big" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
    </tr>
    </tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="SOsition:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td class="text-center" width="33%">
            Dibuat Oleh<br><br><br><br><br>
            ( _______________________ )<br>
    
            </td>
            <td class="text-center" width="33%">
            Menyetujui<br><br><br><br><br>
            ( _______________________ )<br>
  
            </td>
            <td class="text-center" width="33%">
            Terima Barang<br><br><br><br><br>
            ( _______________________ )<br>
      
            </td>
        </tr>
    </table>


    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>