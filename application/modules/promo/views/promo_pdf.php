    <!doctype html>
    <html>
    <head>
        <title>Setting Diskon</title>

        <style type="text/css">
        @media print
        {  
            .no-print, .no-print *
            {
                display: none !important;
            }
        }
        @page {
            margin: 0;
            size: 21.50cm 21.50cm;
        }
        body{
            font-family: Tahoma, Verdana, Segoe, sans-serif;
            font-size: 12px;
        }
        .btn-block {
            display: block;
            width: 100%;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            touch-action: manipulation;
            cursor: pointer;
            -webkit-user-select: none;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            background: #ec0b0b;
            color: white;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <?php function cetak_head($data, $ci, $hal, $tot_hal) { ?>
        <div class="bagi col-7" style="width: 54%; float: left; margin-right: 1%; margin-bottom: 5px;">
            <table border="0" style="border:none; margin-right:0px; border-collapse: collapse;">
                <tr>
                    <td colspan="3"><h1 style="font-size: 22px;margin:0;">SETTING PROMO DISKON<small style="font-size:11px;"></small></h1></td>
                </tr>
                <tr>
                    <td colspan="3"><h3 style="margin:0;"><span >No.</span> <?php echo $data->DcANo ?></h3></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" align="right" valign="top" width="80">Periode :</td>
                    <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->DcTgl1).' s.d '.tgl($data->DcTgl1); ?></td>
                </tr>
                <?php $tipe="";if ($data->DcAkum=="A") {
                    $tipe="Utamakan Promo Member";
                }else if($data->DcAkum=="B"){
                    $tipe="Utamakan Promo Member";
                }else{
                    $tipe="Promo Umum";
                } ?>
                <tr>
                    <td colspan="3">Tipe Promo  : <?php echo $data->DcAkum.'-'.$tipe ?></td>
                </tr>
                <tr>
                    <td colspan="3">Keterangan  : <?php echo $data->DcKet ?></td>
                </tr>
            </table>
        </div>
        <div class="bagi col-5" style="width: 45%; float: left; margin-bottom: 5px;">
            <table border="0" style="border:none; width: 100%; border-collapse: collapse; width: 100%;">
                <tr> <!-- [<?php echo $ci->session->userdata("username")." ".date("d/m/Y H:i"); ?>]  -->
                    <td align="right" style="font-size:10px;">Hal. <?php echo $hal."/".$tot_hal ?></td>
                </tr>
                <tr>
                    <td align="right" nowrap class="txt-red"><h2 style="font-size: 18px; margin: 0;"><?php echo getconfig("nmpt") ?></h2></td>
                </tr>
                <tr>
                    <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
                </tr>
            </table>
            <table style="border:1px solid #000; border-collapse: collapse; width: 100%; height: 75px">
                <tr>
                    <td colspan="2" valign="top">
                        Diskon : <?php echo $data->DcPrs1; ?>% + <?php echo $data->DcPrs2; ?>% + <?php echo $data->DcPrs3; ?>% + Rp <?php echo $data->DcPrs3; ?>
                    </td>
                </tr>
                <?php $dishpp="";$hpp=""; if ($data->DcInclHPP=="Y") {
                   $dishpp = "DISKON TERMASUK HPP";
                   $hpp = $data->DcHPP1.'% + '.$data->DcHPP2.'% +'.$data->DcHPP3.'% + Rp. '.$data->DcHPPRp;
               } ?>
               <tr>
                <td colspan="2"><?php echo $dishpp ?></td>
            </tr>
            <tr>
                <td colspan="2"><?php echo $hpp ?></td>
            </tr>
        </table>
    </div>
    <table class="word-table" style="margin-bottom: 0px; width: 100%; border-collapse: collapse; border-collapse: collapse;">
        <thead >
          <tr >
            <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" width="20px">No</td>
            <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;"></td>
            <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Kode</td>
            <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Deskripsi</td>
        </tr>
    </thead>
    <tbody>
    <?php } ?>

    <?php
    $i = 0;
    $max = 8;
    if ($ket=="full") {
        $max = 30;
    } elseif ($ket=="setengah") {
        $max = 8;
    }
    $hal = 0; $tot_hal = ceil(count($promo)/$max);
    foreach ($promo as $row) {
        $dis = "";
        $i++;
        if (($i % $max)==1) {
            $hal++;
            cetak_head($data, $this, $hal, $tot_hal);
        }
        if ($data->DcJns=="P") {
            echo '<tr>
            <td>'.$i.'</td>
            <td>PRODUK</td>
            <td style="font-size:14px; padding-right:3px; padding-bottom:3px;" nowrap>'.$row->PdANo.'</td>
            <td style="font-size:15px" nowrap>'.$row->PdNm.'</td>
            </tr>';
        }else{
            echo '<tr>
            <td>'.$i.'</td>
            <td>MERK</td>
            <td style="font-size:14px; padding-right:3px; padding-bottom:3px;" nowrap>'.$row->MrANo.'</td>
            <td style="font-size:15px" nowrap>'.$row->MrNm.'</td>
            </tr>';
        }

        if (($i % $max)==0 && count($promo)!=$max) {
            cetak_foot_nottd($data, $hal, $tot_hal);
        } elseif($i==count($promo)){
            for ($j=$i; $j < $max*$hal; $j++) { 
                echo "<tr><td colspan='9'>&nbsp;</td></tr>";
            }
            cetak_foot($data, $hal, $tot_hal);
        }
    }

    ?>

    <?php function cetak_foot($data, $hal, $tot_hal){ ?>
    </tbody>
</table>
<div style="page-break-after: always;"></div>
<?php } ?>

<?php function cetak_foot_nottd($data, $hal, $tot_hal){ ?>
</tbody>
</table>
<div style="page-break-after: always;"></div>
<?php } ?>

<script type="text/javascript">
//window.print();
</script>
<button type="button" onclick="javascript:window.print();" class="btn btn-block no-print" title="Hapus Data" onclick="cetak()"><i class="fa fa-print "></i> Cetak</button>
</body>
</html>