<!doctype html>
<html>
<head>
    <title>Delivery Order</title>
    <style>
        @page {
            margin: 0;
            size: 21.50cm 21.50cm;
        }
        body{
           font-family: "Trebuchet MS", Helvetica, sans-serif;
            font-size: 12px;
            margin: 0;
        }

        .word-table {
            border:none;
            border-collapse: collapse;
            width: 100%;
        }
        .word-table th, .word-table td{
            padding: 0px 3px;
            vertical-align: bottom;
            white-space: nowrap;
        }
        .word-table thead th,.word-table tfoot th,
        .word-table thead td,.word-table tfoot td{
            border:1px solid #000; 
            border-left: none;
            border-right: none;
            vertical-align: top !important;
        }
        h1{
            font-size: 22px;
        }
        h3{
            font-weight: normal;
            font-size: 16px;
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
            width:50%;
            float: left;
            min-height: 1px;
            display: block;
            margin-bottom: 5px;
        }
        .bagi.kiri{
            width: 45%;
        }
        .bagi.kanan{
            width: 55%;
        }
        .bagi table, table{
            font-size: 14px;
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
            font-size: 17px;
        }
        .txt-xbig{
            font-size: 19px;
        }
    </style>
</head>
<body>
    <?php function cetak_head($data, $ci, $hal, $tot_hal){ ?>
    <div class="bagi kiri">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <?php if (trim($data->DOTglBK)=="") { ?>
                <td colspan="3" nowrap><h1>DO / DELIVERY ORDER</h1></td>
                <?php } else { ?>
                <td colspan="3" nowrap><h1>BK / BARANG KELUAR</h1></td>
                <?php } ?>
            </tr>
            <tr>
                <td colspan="3" nowrap><h3><span style="font-size: 14px">No.</span> <?php echo $data->DOANo ?>
                <?php if ($data->DOPrint>1): ?>
                <small style="font-size:13px;">Cetakan Ke-<?php echo $data->DOPrint; ?></small>
                <?php endif ?></h3></td>
            </tr>
            <tr><td colspan="3" class="text-right" style="vertical-align: top;">&nbsp;</td></tr>
            <tr>
                <?php 
                    $tgl = tgl($data->DOTgl);
                ?>
                <td style="padding-right:1px;" width="50">Tanggal</td>
                <td style="padding-right:1px;" width="5">:</td>
                <td style="padding-right:1px;" ><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" >Customer</td>
                <td style="padding-right:1px;" >:</td>
                <td style="padding-right:1px;" ><?php echo $data->SOCsNm ?></td>
            </tr>
            <tr> 
                <td style="padding-right:1px;" >Alamat</td>
                <td style="padding-right:1px;" >:</td>
                <td style="padding-right:1px;" ><?php echo $data->SOAlmt ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi kanan">
        <table border="0" style="border:none" style="margin-left:20px;">
<!--             <tr>
                <td align="right" style="font-size:14px;">[<?php echo $ci->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. <?php echo $hal."/".$tot_hal ?></td>
            </tr> -->
            <tr>
                <td align="right" class="txt-red" nowrap><h1 style="font-size: 20px"><?php echo getconfig("nmpt") ?></h1></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
        <table style="font-size: 14px;">
            <?php if ($data->DOTglBK!=""): ?>
            <tr style="font-size: 14px; font-weight: bold;">
                <td align="right" nowrap>Sudah BK Tanggal :</td>
                <td colspan="2" nowrap><?php echo tgl($data->DOTglBK); ?></td>
            </tr>
            <?php endif ?>
            <tr>
                <td align="right" nowrap>Gudang :</td>
                <td colspan="2">
                <?php 
                    echo $data->GdKd.' '.$data->GdNm."<br>";
                    echo $data->GdAlmt;
                    echo " ".$data->GdKota;
                ?>
                </td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px;">
        <thead>
          <tr>
            <td class="text-left">Kode</td>
            <td class="text-left">Deskripsi</td>
            <td class="text-left">Seri</td>
            <td class="text-center">Kw</td>
            <td class="text-left">Merk</td>
            <td class="text-left">Ukuran</td>
            <td class="text-left">Isi</td>
            <td class="text-left">Warna</td>
            <td class="text-right">Qty</td>
            <td class="text-left">Satuan</td>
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
        $hal = 0; $tot_hal = ceil(count($pd)/$max);
        foreach ($pd as $row) {
            $i++;
            //cetak header
            if (($i % $max)==1) {
                $hal++;
                cetak_head($data, $this, $hal, $tot_hal);
            }
            $merk = explode(" ", $row->MrNm);
            $merk = isset($merk[0]) ? $merk[0] : "";
            echo '<tr>
                <td class="text-left txt-big">'.$row->PdANo.'</td>
                <td class="text-left txt-big">'.substr($row->PdNm,0,37).'</td>
                <td>'.$row->PdSeri.'</td>
                <td class="text-center">'.$row->PdKw.'</td>
                <td>'.$merk.'</td>
                <td>'.$row->PdUkrn.'</td>
                <td>'.$row->PdIsi.'</td>
                <td>'.$row->PdWarna.'</td>
                <td class="txt-xbig text-right">'.$row->DDOQty.'</td>
                <td>'.$row->PdSat.'</td>
            </tr>';
            $total += $row->DDOQty;
            if (($i % $max)==0) {
                cetak_foot($data, $total, $hal, $tot_hal);
                $total = 0;
            }
        }
        if (($i % $max)!=0) {
            for ($j=($i % $max); $j < $max; $j++) { 
                echo "<tr><td colspan='10' class='text-left txt-xbig'>&nbsp;</td></tr>";
            }
            if (($i % $max) < $max ) {
                cetak_foot($data, $total, $hal, $tot_hal);
                $total = 0;
            }
        }
    ?>

    <?php function cetak_foot($data, $total, $hal, $tot_hal) { ?>
    </tbody>
    <tfoot>
    <tr>
        <td  colspan="4" style="min-height:28px;"><?php echo $hal==$tot_hal?$data->DOKet:"" ?></td>
        <td  colspan="4" align="right" style="font-size: 16px;">TOTAL</td>
        <td class="txt-xbig" align="right"><?php echo $total."<br>&nbsp;" ?></td>
        <td></td>
    </tr>
    </tfoot>
    </table>
    <table>
        <tr>
            <td class="text-center" width="20%" style="
            font-size: 16px;">
            Dibuat Oleh<br><br><br><br>
            (______________)<br>
            Adm
            <!-- </td>
            <?php if (cek_akses("apvsjdo")): ?>
            <td class="text-center" width="20%">
                Menyetujui<br>
                    <img width="90px" src="<?php echo base_url('assets/images/ttd_erickap.png') ?>"><br>
                ( ________________ )<br> -->
                
            <!-- </td>
            <?php else: ?>
            <td class="text-center" width="20%" style="
            font-size: 16px;">
            Menyetujui<br><br><br><br><br>
            (______________)<br> -->

            </td>
            <?php endif ?>
            <td class="text-center" width="20%" style="
            font-size: 16px;">
            Pemeriksa<br><br><br><br>
            (______________)<br>
            Gudang
            </td>
            <td class="text-center" width="20%" style="
            font-size: 16px;">
            Pengirim<br><br><br><br>
            (______________)<br>
            Sopir
            </td>
            <td class="text-center" width="20%" style="
            font-size: 16px;">
            Penerima<br><br><br><br>
            (_______________)<br>
            Customer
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