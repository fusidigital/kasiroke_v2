<!doctype html>
<html>
<head>
    <title>PO ref SO</title>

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
    <?php function cetak_head($podata, $ci, $hal, $tot_hal) { ?>
        <div class="bagi col-7" style="width: 54%; float: left; margin-right: 1%; margin-bottom: 5px;">
            <table border="0" style="border:none; margin-right:0px; border-collapse: collapse;">
                <tr>
                    <td colspan="3"><h1 style="font-size: 22px;margin:0;">PERFORMA (PO ref SO) <small style="font-size:11px;">
                        <?php if ($podata->POPrint>1): ?>
                            Cetakan Ke-<?php echo ($podata->POPrint); ?>
                        <?php endif ?>
                    </small></h1></td>
                </tr>
                <tr>
                    <td colspan="3"><h3 style="margin:0;"><span >No <?php echo ($podata->POKonsy=="N"?".":":") ?></span> <?php echo $podata->PSANo ?></h3></td>
                </tr>
                <tr>
                    <?php 
                    $tgl = $podata->POTgl;
                    $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                    ?>
                    <td style="padding-right:1px;" align="right" valign="top" width="80">Tanggal :</td>
                    <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px;" align="right" valign="top">Sales :</td>
                    <td style="padding-left:1px;" colspan="2"><?php echo $podata->SaANo.' - '.$podata->SaNm ?></td>
                </tr>

                <tr>
                    <td style="padding-right:1px;" align="right" valign="top">Alamat :</td>
                    <td style="padding-left:1px;" colspan="2"><?php echo $podata->POAlmt ?></td>
                </tr>
                <tr>
                    <td style="padding-right:1px; display: none;" align="right" valign="top">. :</td>
                    <td style="padding-left:1px; display: none;" width="80"><?php echo ($podata->POKonsy=="N"?"Tidak":"Ya") ?></td>
                    <td >Sopir : <?php echo $podata->POSopir ?></td>
                </tr>
            </table>
        </div>
        <div class="bagi col-5" style="width: 45%; float: left; margin-bottom: 5px;">
            <table border="0" style="border:none; width: 100%; border-collapse: collapse; width: 100%;">
                <tr>
                    <!-- [<?php echo $ci->session->userdata("username")." ".date("d/m/Y H:i"); ?>]  -->
                    <td align="right" style="font-size:10px;">Hal. <?php echo $hal."/".$tot_hal ?></td>
                </tr>
                <tr>
                    <td align="right" nowrap class="txt-red"><h2 style="font-size: 18px; margin: 0;"><?php echo getconfig("nmpt") ?></h2></td>
                </tr>
                <tr>
                    <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
                </tr>
                <tr>
                    <td>Kepada Yth. Bpk/Ibu <?php echo $podata->SpCP ?></td>
                </tr>
            </table>
            <table style="border:1px solid #000; border-collapse: collapse; width: 100%; height: 75px">
                <tr>
                    <td colspan="2" valign="top">
                        <?php 
                        echo $podata->SpANo.' '.$podata->SpNm."<br>";
                        echo $podata->SpAlmt;
                        ?>
                    </td>
                </tr>
                <tr>
                    <td valign="bottom" ><?php echo $podata->SpKota; ?></td>
                    <td valign="bottom" class="text-right"><?php echo "Telp. ".$podata->SpTelp." / Fax. ".($podata->SpFax==""?"-":$podata->SpFax); ?></td>
                </tr>
            </table>
        </div>

        <table class="word-table" style="margin-bottom: 0px; width: 100%; border-collapse: collapse; border-collapse: collapse;">
            <thead >
              <tr >
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Kode</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Deskripsi</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Kw</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Merk</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Qty</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" >Satuan</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Harga/Unit</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Disc</td>
                <td style="border-top: 1px solid #000; border-bottom: 1px solid #000;" align="right">Total</td>
            </tr>
        </thead>
        <tbody>
        <?php } ?>


        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        $setPpn = getconfig("ppn");
        $max = 8;
        if ($ket=="full") {
            $max = 30;
        } elseif ($ket=="setengah") {
            $max = 8;
        }
        $hal = 0; $tot_hal = ceil(count($po_pd)/$max);

        foreach ($po_pd as $row) {
            $dis = "";
            if ($row->DPOPs1!=0){
                $dis .= $row->DPOPs1."%";
            }
            if ($row->DPOPs2!=0) {
                $dis .= " + ".$row->DPOPs2."%";
            }
            if ($row->DPOPs3!=0) {
                $dis .= " + ".$row->DPOPs3."%";
            }
            if ($row->DPORp!=0) {
                $dis .= " + ".number_format($row->DPORp,2,'.',',');
            }
            if ($dis=="") {
                $dis = "0";
            }
            if (substr($dis, 0, 3)==" + ") {
                $dis = substr($dis, 3);
            }
            $i++;
             //cetak header
            if (($i % $max)==1) {
                $hal++;
                cetak_head($podata, $this, $hal, $tot_hal);
            }
            echo '<tr>
            <td style="font-size:16px; padding-right:3px; padding-bottom:3px;" nowrap>'.$row->PdANo.'</td>
            <td style="font-size:16px" nowrap>'.$row->PdNm.'</td>
            <td nowrap >'.$row->PdKw.'</td>
            <td nowrap >'.$row->MrNm.'</td>
            <td style="font-size:16px" nowrap align="right">'.$row->DPOQty.'</span></td>
            <td nowrap >'.$row->PdSat.'</td>
            <td nowrap align="right" >'.number_format($row->DPOHrgSatNet,2,'.',',').'</td>
            <td nowrap align="right" >'.$dis.'</td>
            <td style="font-size:16px" nowrap align="right">'.number_format($row->DPOQty*$row->DPOHrgSatNet,2,'.',',').'</td>
            </tr>';
            $total += ($row->DPOQty*$row->DPOHrgSatNet);
            $total_qty += $row->DPOQty;

            if ($podata->SpPKP=="Y") {
                $totdpp = ($total/$setPpn);
            }else{
                $totdpp = $total;
            }
            if (($i % $max)==0 && count($po_pd)!=$max) {
                cetak_foot_nottd($podata, $total,$totdpp, $total_qty, $hal, $tot_hal);
            } elseif($i==count($po_pd)){
                for ($j=$i; $j < $max*$hal; $j++) { 
                    echo "<tr><td colspan='9'>&nbsp;</td></tr>";
                }
                cetak_foot($podata, $total,$totdpp, $total_qty, $hal, $tot_hal);
            }
        }
        for ($j=$i; $j < 8; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
        // if ($i>8) {
        // if (($i % 8)!=0) {
        //     cetak_foot($podata, $total, $total_qty, $hal, $tot_hal);
        // }
        // }
        ?>

        <?php function cetak_foot($podata, $total, $totdpp, $total_qty, $hal, $tot_hal){ ?>
        </tbody>
        <tfoot>
            <tr>
                <td valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; height: 30px" colspan="2"><?php echo $hal==$tot_hal?$podata->POKet:"" ?></td>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 12px;" colspan="2" align="right">Total Qty</th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" align="right"><?php echo ($total_qty) ?></th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" colspan="3" align="right"><strong>TOTAL Rp.</strong></th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 16px;" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
            </tr>
        </tfoot>
    </table>
    <table width="100%" style="border-collapse: collapse;">
        <tr>
            <td align="center" width="20%">Dibuat Oleh</td>
            <td align="center" width="20%">Menyetujui</td>
            <td align="center" width="20%">Menyetujui</td>
            <td width="5%"></td>
            <td align="center" colspan="2" width="40%">
                Mengetahui</td>
        </tr>
        <tr>
            <td align="center" width="20%">
            <br><br><br><br>
            ( ___________________ )<br>
            Adm
            </td>
            <td align="center" width="20%">
            <br><br><br><br>
            ( ___________________ )<br>
            SPV MD
            </td>
            <td align="center" width="20%">
            <br><br><br><br>
            ( ___________________ )<br>
            MP
            </td>
            <td></td>
            <td align="center" width="20%">
                <br><br><br><br>
                ( ___________________ )<br>
                Manager Operasional
            </td>
            <td align="center" width="20%">
                <br><br><br><br>
                ( ___________________ )<br>
                Pimpinan
            </td>
        </tr>
    </table>
    <div style="page-break-after: always;"></div>
<?php } ?>

<?php function cetak_foot_nottd($podata, $total,$totdpp, $total_qty, $hal, $tot_hal){ ?>
        </tbody>
        <tfoot>
            <tr>
                <td valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; height: 30px" colspan="2"><?php echo $hal==$tot_hal?$podata->POKet:"" ?></td>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 12px;" colspan="2" align="right">Total Qty</th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" align="right"><?php echo $total_qty ?></th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 14px;" colspan="3" align="right"><strong>TOTAL Rp.</strong></th>
                <th valign="top" style="border-top: 1px solid #000; border-bottom: 1px solid #000; font-size: 16px;" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
            </tr>
        </tfoot>
    </table>
<div style="page-break-after: always;"></div>
<?php } ?>

        <button type="button" onclick="javascript:window.print();" class="btn btn-block no-print" title="Cetak PO Ref SO Konsy" onclick="cetak_po()"><i class="fa fa-print "></i> Cetak</button>
    </body>
    </html>
