<!doctype html>
    <html>
    <head>
        <title>BM Referensi PO</title>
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
            color: #000;
        }
        .txt-big{
            font-size: 13px;
        }
        .txt-xbig{
            font-size: 19px;
        }

        .break {
            page-break-after: always;
        }

    </style>
</head>
<body>

    <?php function cetak_head($data, $ci, $hal, $tot_hal){ ?>

        <div class="bagi">
            <table border="0" style="border:none" style="margin-right:0px;">
                <tr>
                    <td colspan="3"><h1>BARANG MASUK (BM) <small style="font-size:11px;"><?php echo ($data->BMPrint>1?"Cetakan Ke-".$data->BMPrint : ""); ?></small></h1></td>
                </tr>
                <tr>
                    <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->BMANo ?></h3></td>
                </tr>
                <tr><td>&nbsp;</td></tr>
                <tr>
                    <?php 
                    $tgl = $data->BMTgl;
                    $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                    ?>
                    <td style="padding-right:1px;" colspan="3">Tanggal : <?php echo $tgl ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" colspan="3">Gudang : <?php echo $data->GdKd.' - '.$data->GdNm ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" colspan="3">Surat Jalan Supplier : <?php echo $data->BMSJSupp ?></td>
                </tr>
            </table>
        </div>
        <div class="bagi">
            <table border="0" style="border:none" style="margin-left:20px;">
<!--             <tr>
                <td align="right" style="font-size:10px;">[<?php echo $ci->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. <?php echo $hal."/".$tot_hal ?></td>
            </tr> -->
            <tr>
                <td align="right" class="txt-red"><h2><?php echo getconfig("nmpt") ?></h2></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
            <tr>
                <td>Sumber Barang :</td>
            </tr>
        </table>
        <table style="border:1px solid #000;">
            <tr>
                <td colspan="2" style="height:56px;">
                    <?php 
                    echo $data->SpANo.' '.$data->SpNm."<br>";
                    echo $data->SpAlmt;
                    ?>
                </td>
            </tr>
            <tr>
                <td ><?php echo "Telp. ".$data->SpTelp." / Fax. ".($data->SpFax==""?"-":$data->SpFax); ?></td>
                <td class="text-right"><?php echo $data->SpKota; ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th width="20px">No</th>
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
    <?php } ?>
    <?php
    $i = 0;
    $total = 0;
    $max = 8;
    if ($ket=="full") {
        $max = 30;
    } elseif ($ket=="setengah") {
        $max = 8;
    }
    $hal = 0; $tot_hal = ceil(count($po_pd)/$max);
    foreach ($po_pd as $row) {
        $i++;
            //cetak header
        if (($i % $max)==1) {
            $hal++;
            cetak_head($podata, $this, $hal, $tot_hal);
        }
        $merk = explode(" ", $row->MrNm);
        if (count($merk)>1) {
            $merk = $merk[0];
        } else {
            $merk = explode("/", $row->MrNm);
            $merk = $merk[0];
        }
        echo '<tr>
        <td>'.$i.'</td>
        <td class="text-left txt-big">'.$row->PdANo.'</td>
        <td class="txt-big">'.$row->PdNm.'</td>
        <td>'.$row->PdSeri.'</td>
        <td>'.$row->PdKw.'</td>
        <td>'.$row->MrNm.'</td>
        <td>'.$row->PdUkrn.'</td>
        <td>'.$row->PdWarna.'</td>
        <td>'.$row->PdIsi.'</td>
        <td class="text-right txt-big"><strong>'.$row->DBMQty.'</strong></td>
        <td>'.$row->PdSat.'</td>
        </tr>';
        $total += $row->DBMQty;
        if (($i % $max)==0) {
            cetak_foot($podata, $total, $hal, $tot_hal);
            $total = 0;
        }
    }
    if (($i % $max)!=0) {
        for ($j=($i % $max); $j < $max; $j++) { 
            echo "<tr><td colspan='10' class='text-left txt-big'>&nbsp;</td></tr>";
        }
        if (($i % $max) < $max ) {
            cetak_foot($podata, $total, $hal, $tot_hal);
            $total = 0;
        }
    }
    ?>

    <?php function cetak_foot($data, $total, $hal, $tot_hal) { ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" style="min-height:28px;"><?php echo $data->BMKet ?></td>
            <th class="txt-big" colspan="4" align="right"><strong>TOTAL</strong></th>
            <th class="txt-big" align="right"><strong><?php echo $total."<br>&nbsp;" ?></strong></th>
            <th>&nbsp;</th>
        </tr>
    </tfoot>
</table>
<table>
    <tr>
        <td class="text-center" width="20%">
            Gudang Terima<br><br><br><br><br>
            ( _________________ )<br>
            K.Gudang/W.Gudang
        </td>
        <td width="60%" align="center" class="text-center">
            <?php
          echo '<img src="'.site_url('barcode/cetak_qr/'.str_replace('/', "_",$data->BMANo)).'/" />';
          ?>
      </td>
      <td class="text-center" width="20%">
        Dibuat Oleh<br><br><br><br><br>
        ( _________________ )<br>
        Admin
    </td>
</tr>
</table>
<div style="page-break-after: always;"></div>
<?php } ?>
<script type="text/javascript">
   window.print();
</script>
</body>
</html>