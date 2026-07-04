<!doctype html>
<html>
<head>
    <title>Booking</title>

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
    <?php function cetak_head($databo, $ci, $hal, $tot_hal) { ?>
        <div class="bagi col-7" style="width: 54%; float: left; margin-right: 1%; margin-bottom: 5px;">
            <table border="0" style="border:none; margin-right:0px; border-collapse: collapse;">
                <tr>
                    <td colspan="3"><h1 style="font-size: 22px;margin:0;">BOOKING <small style="font-size:11px;"></h1></td>
                    </tr>
                    <tr>
                        <td colspan="3"><h3 style="margin:0;"><span >No.</span> <?php echo $databo->BoANo ?></h3></td>
                    </tr>
                    <tr>
                        <?php 
                        $tgl = $databo->BoTgl;
                        $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                        ?>
                        <td style="padding-right:1px;" align="right" valign="top" width="80">Tanggal :</td>
                        <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
                        <td style="padding-right:1px;" align="right" valign="top" width="80">Tanggal EXP :</td>
                        <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
                    </tr>
                </table>
            </div>
            <div class="bagi col-5" style="width: 45%; float: left; margin-bottom: 5px;">
                <table border="0" style="border:none; width: 100%; border-collapse: collapse; width: 100%;">
                    <tr>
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
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Kode</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Deskripsi</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Seri</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Kw</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Merk</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Qty Booking</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Lepas</td>
                    <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Satuan</td>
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
            $hal = 0; $tot_hal = ceil(count($detail)/$max);
            foreach ($detail as $row) {
                $i++;
            //cetak header
                if (($i % $max)==1) {
                    $hal++;
                    cetak_head($databo, $this, $hal, $tot_hal);
                }
                $kalimat = $row->MrNm;
                $jumlah = "1";
                $hasil = implode(" ", array_slice(explode(" ", $kalimat), 0, $jumlah));
                echo '<tr>
                <td style="font-size:16px; padding-right:3px; padding-bottom:3px;" nowrap><b>'.$row->PdANo.'</b></td>
                <td style="font-size:16px" nowrap>'.$row->PdNm.'</td>
                <td nowrap >'.$row->PdSeri.'</td>
                <td nowrap >'.$row->PdKw.'</td>
                <td nowrap >'.$hasil.'</td>
                <td style="font-size:16px" nowrap align="right" >'.($row->DBoQty).'</td>
                <td style="font-size:16px" nowrap align="right">'.$row->DBoQtyLepas.'</span></td>
                <td nowrap align="right"><b>'.$row->PdSat.'</b></td>
                </tr>';
                $total_qty += $row->DBoQty;
                if (($i % $max)==0 && count($detail)!=$max) {
                    cetak_foot_nottd($databo, $total, $total_qty, $hal, $tot_hal);
                } elseif($i==count($detail)){
                    for ($j=$i; $j < $max*$hal; $j++) { 
                        echo "<tr><td colspan='8'>&nbsp;</td></tr>";
                    }
                    cetak_foot($databo, $total, $total_qty, $hal, $tot_hal);
                }
            }
            ?>

            <?php function cetak_foot($databo, $total, $total_qty, $hal, $tot_hal){ ?>
            </tbody>
            <tfoot>
                <tr>
                    <td valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; height: 30px" colspan="5"><?php echo $hal==$tot_hal?$databo->BoKet:"" ?></td>
                    <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 12px;" colspan="2" align="right">Total Qty</th>
                    <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" align="right"><?php echo $total_qty ?></th>
                </tr>
            </tfoot>
        </table>
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td align="center" width="20%">
                    <br><br><br><br>
                    ( ___________________ )<br>
                    Dibuat Oleh
                </td>
                <td align="center" width="20%">
                    <br><br><br><br><br>

                </td>
                <td width="20%"></td>
                <td align="center" width="20%">
                    <br><br><br><br>
                    ( ___________________ )<br>
                    Permintaan
                </td>
                <td align="center" width="20%">
                    <br><br><br><br><br>
                </td>
            </tr>
        </table>
        <div style="page-break-after: always;"></div>
    <?php } ?>

    <?php function cetak_foot_nottd($bodata, $total, $total_qty, $hal, $tot_hal){ ?>
    </tbody>
    <tfoot>
        <tr>
            <td valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; height: 30px" colspan="2"></td>
            <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 12px;" colspan="2" align="right">Total Qty</th>
            <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" align="right"><?php echo $total_qty ?></th>
            <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" colspan="3" align="right"></th>
            <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 16px;" align="right"></th>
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