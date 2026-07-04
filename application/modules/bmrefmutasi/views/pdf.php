<!doctype html>
<html>
<head>
    <title>Bj Home - Laporan BK Referensi RB</title>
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

        .break {
            page-break-after: always;
        }

    </style>
</head>
<body>
<?php $page = 1;
//for ($page=1; $page <= 2; $page++): ?>

    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>BARANG KELUAR (BK) <small style="font-size:11px;">Cetakan Ke-<?php echo $data->BKPrint; ?></small></h1></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->BKANo ?></h3></td>
            </tr>
            <tr><td>&nbsp;</td></tr>
            <tr>
                <td style="padding-right:1px;" colspan="3">Tanggal : <?php echo tgl($data->BKTgl) ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" colspan="3">Supplier : <?php echo $data->SpANo.' - '.$data->SpNm ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
            <tr>
                <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. <?php echo $page ?></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><h1><?php echo getconfig("nmpt") ?></h1></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("nmpt") ?></td>
            </tr>
            <tr>
                <td>Gudang :</td>
            </tr>
        </table>
        <table style="border:none;margin-left:20px;">
            <tr>
                <td colspan="2" style="height:auto;">
                <?php 
                    echo $data->GdKd.' '.$data->GdNm."<br>";
                    echo $data->GdAlmt.', ';
                    echo $data->GdKota;
                ?>
                </td>
            </tr>
            <tr>
                <td colspan="2"><?php echo "Telp. ".$data->GdTelp." / Fax. ".($data->GdFax==""?"-":$data->GdFax); ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left">Kode</th>
            <th class="text-left">Nama Produk</th>
            <th class="text-left">Seri</th>
            <th class="text-left">Kw</th>
            <th class="text-left">Merk</th>
            <th class="text-left">Ukuran</th>
            <th class="text-left">Isi</th>
            <th class="text-left">Warna</th>
            <th class="text-right">Qty</th>
            <th class="text-left">Satuan</th>
        </tr>
        </thead>
    <tbody>
        <?php
        $i = 0;
        $total_qty = 0;
        foreach ($pd as $row) {
            $i++;
            echo '<tr>
                <td class="text-left txt-big">'.$row->PdANo.'</td>
                <td class="txt-big">'.$row->PdNm.'</td>
                <td>'.$row->PdSeri.'</td>
                <td>'.$row->PdKw.'</td>
                <td>'.$row->MrNm.'</td>
                <td>'.$row->PdUkrn.'</td>
                <td>'.$row->PdWarna.'</td>
                <td>'.$row->PdIsi.'</td>
                <td class="text-right txt-big"><strong>'.$row->DBKQty.'</strong></td>
                <td>'.$row->PdSat.'</td>
            </tr>';
            $total_qty += $row->DBKQty;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
    ?>
    </tbody>
    <tfoot>
    <tr>
        <td colspan="4" style="min-height:28px;"><?php echo $data->BKKet ?></td>
        <th class="txt-big" colspan="4" align="right"><strong>TOTAL</strong></th>
        <th class="txt-big" align="right"><strong><?php echo $total_qty."<br>&nbsp;" ?></strong></th>
        <th>&nbsp;</th>
    </tr>
    </tfoot>
    </table>
    <table <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
        <tr>
            <td class="text-center" width="20%">
            Dibuat Oleh<br><br><br><br><br>
            ( _______________________ )<br>
            Bagian Gudang
            </td>
            <td class="text-center" width="20%">
            Mengetahui<br><br><br><br><br>
            ( _______________________ )<br>
            SM/AM
            </td>
            <td width="20%"></td>
            <td class="text-center" width="20%">
            Pengirim<br><br><br><br><br>
            ( _______________________ )<br>
            Sopir
            </td>
            <td class="text-center" width="20%">
            Penerima<br><br><br><br><br>
            ( _______________________ )<br>
            Customer
            </td>
        </tr>
    </table>

<!--     <div class="break"></div> -->
<?php //endfor; ?>
</body>
</html>