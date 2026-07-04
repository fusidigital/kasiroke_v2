<!doctype html>
<html>
<head>
    <title>RETUR MUTASI</title>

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
            <table border="0" style="width:100%;border:none; margin-right:0px; border-collapse: collapse;">
                <tr>
                    <td colspan="3"><h1 style="font-size: 22px;margin:0;">RETUR MUTASI <small style="font-size:11px;">
                        <?php if ($data->RtMuPrint>1): ?>
                            Cetakan Ke-<?php echo ($data->RtMuPrint); ?>
                        <?php endif ?>
                    </small></h1></td>
                </tr>
                <tr>
                    <td colspan="3"><h3 style="margin:0;"><span >No.</span> <?php echo $data->RtMuANo ?></h3></td>
                </tr>
                <tr>
                    <?php 
                    $tgl = $data->RtMuTgl;
                    $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                    ?>
                    <td style="padding-right:1px;" align="left" valign="top" width="80">Tanggal :</td>
                    <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" colspan="4" align="left" valign="top">Gudang Sumber : <?php echo $data->GdKd1.' - '.$data->GdNm1 ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" colspan="4" align="left" valign="top">Gudang Tujuan : <?php echo $data->GdKd2.' - '.$data->GdNm2 ?></td>
                </tr>
            </table>
        </div>
        <div class="bagi col-5" style="width: 45%; float: left; margin-bottom: 5px;">
            <table border="0" style="border:none; width: 100%; border-collapse: collapse; width: 100%;">
                <td align="right" style="font-size:10px;">Hal. <?php echo $hal."/".$tot_hal ?></td>
                </tr>
                <tr>
                    <td align="right" nowrap class="txt-red"><h2 style="font-size: 18px; margin: 0;"><?php echo getconfig("nmpt") ?></h2></td>
                </tr>
                <tr>
                    <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
                </tr>
            </table>
        </div>

        <table class="word-table" style="margin-bottom: 0px; width: 100%; border-collapse: collapse; border-collapse: collapse;">
            <thead >
              <tr >
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Kode</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Deskripsi</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Kw</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Merk</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Ukuran</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Isi</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Warna</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Seri</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Qty Retur</th>
                <th style="border-top: 1px solid #000; border-bottom: 1px solid #000;">Satuan</th>
            </tr>
        </thead>
        <tbody>
        <?php } ?>

        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        $max = 8;
        if ($ket=="full") {
            $max = 30;
        } elseif ($ket=="setengah") {
            $max = 8;
        }
        $hal = 0; $tot_hal = ceil(count($pd)/$max);
        foreach ($pd as $row) {
            //cetak header
            $i++;
            if (($i % $max)==1) {
                $hal++;
                cetak_head($data, $this, $hal, $tot_hal);
            }
            echo '<tr>
            <td class="text-left txt-big">'.$row->PdANo.'</td>
            <td class="txt-big">'.$row->PdNm.'</td>
            <td>'.$row->PdKw.'</td>
            <td>'.$row->MrNm.'</td>
            <td>'.$row->PdUkrn.'</td>
            <td>'.$row->PdIsi.'</td>
            <td>'.$row->PdWarna.'</td>
            <td>'.$row->PdSeri.'</td>
            <td class="text-right txt-big">'.$row->DRtMuQtyRetur.'</span></td>
            <td>'.$row->PdSat.'</td>
            </tr>';
            $total_qty += $row->DRtMuQtyRetur;


            if (($i % $max)==0 && count($pd)!=$max) {
                cetak_foot_nottd($data, $total, $total_qty, $hal, $tot_hal);
            } elseif($i==count($pd)){
                for ($j=$i; $j < $max*$hal; $j++) { 
                    echo "<tr><td colspan='9'>&nbsp;</td></tr>";
                }
                cetak_foot($data, $total, $total_qty, $hal, $tot_hal);
            }
        }
        ?>

        <?php function cetak_foot($data, $total, $total_qty, $hal, $tot_hal){ ?>
        </tbody>
        <tfoot>
            <tr>
                <td valign="top" style="border-top: 1px solid #000;height: 30px" colspan="2"><?php echo $hal==$tot_hal?$data->RtMuKet:"" ?></td>
                <th valign="top" style="border-top: 1px solid #000;font-size: 12px;" colspan="2" align="right">Total Qty</th>
                <th valign="top" style="border-top: 1px solid #000;font-size: 14px;" align="right"><?php echo $total_qty ?></th>
                <th valign="top" style="border-top: 1px solid #000;font-size: 14px;" colspan="3" align="right"><strong>TOTAL Rp.</strong></th>
                <th valign="top" style="border-top: 1px solid #000;font-size: 16px;" align="right"><strong><?php echo rp($total) ?></strong></th>
            </tr>
        </tfoot>
    </table>
    <table width="100%" style="border-collapse: collapse;">
        <tr>
            <td class="text-center" width="20%">
                Pembuat Mutasi Barang<br><br><br><br><br>
                ( _________________ )<br>
                &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
                Adm
            </td>
            <td width="20%"></td>
            <td class="text-center" width="20%">
                Gudang Terima Barang<br><br><br><br><br>
                ( _________________ )<br>
                &nbsp;
            </td>
            <td width="20%"></td>
            <td class="text-center" width="20%">
                Gudang Keluar Barang<br><br><br><br><br>
                ( _________________ )<br>
                &nbsp;
            </td>
        </tr>
    </table> 
    <div style="page-break-after: always;"></div>
<?php } ?>

<?php function cetak_foot_nottd($data, $total, $total_qty, $hal, $tot_hal){ ?>
</tbody>
<tfoot>
    <tr>
        <td colspan="4" style="min-height:28px;"><?php echo $data->RtMuKet ?></td>
        <th colspan="3"  class="txt-big text-right">Total Qty</th>
        <th class="txt-big text-right"><?php echo $total_qty."<br>&nbsp;" ?></th>
        <th></th>
    </tr>
</tfoot>
</table>
<div style="page-break-after: always;"></div>
<?php } ?>

<script type="text/javascript">
    window.print();
</script>
</body>
</html>