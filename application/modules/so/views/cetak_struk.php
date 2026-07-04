<!doctype html>
    <html>
    <head>
        <title>Sales Order</title>
        <style>
            @page {
               margin: 0;
           }
           body{
            font-family: "Trebuchet MS", Helvetica, sans-serif;
            font-size: 11px;
            margin: 0;
            width: 100%;
            max-width: 80mm;
        }

        .word-table {
            border:none;
            border-collapse: collapse;
            width: 100%;
        }
        .word-table th, .word-table td{
            padding: 2px 0px;
            vertical-align: top;
        }
        .word-table thead th,.word-table tfoot tr:first-child th,
        .word-table thead td,.word-table tfoot tr:first-child td{
            border-top:1px solid #000; 
            border-left: none;
            border-right: none;
        }
        h3,h2,h1,h4,p,pre{
            margin-top: 0;
            margin-bottom: 0;
            font-family: Verdana, Geneva, sans-serif;
        }
        pre,p {

            font-family: "Trebuchet MS", Helvetica, sans-serif;
            font-size: 11px;
        }
        hr{
           /* margin-top:10px;
           margin-bottom:10px;*/
           border-top-color: #000;
           margin:0;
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
        width:100%;
        float: left;
        min-height: 1px;
        display: block;
        margin-bottom: 10px;
    }
    .bagi table, table{
        font-size: 11px;
        width: 100%;
    }
    .bagi table td {
        vertical-align: top;
        padding:0 0px;
    }
    .txt-red{
        color: #d73925;
    }
    .txt-big{ 
        font-size: 13px;
    }
    .txt-xbig{ 
        font-size: 15px;
    }
</style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td class="text-center" colspan="4"><strong style="font-size: 16px"><?php echo getconfig("nmpt") ?></strong>
                    <br>
                    Jago Bangunan<br>
                    Jl. Jend. Basuki Rachmat, RT.17/RW.005, Ario Kemuning, Kec. Kemuning, Kota Palembang, Sumatera Selatan<br>
                </td>
            </tr>
            <tr>
                <td class="text-left" nowrap colspan="3"><?php echo tgl($SOdata->SOTgl) ?> <?php echo $SOdata->SOJam ?> </td>
                <td class="text-right" nowrap><?php echo $SOdata->inv ?></td>
            </tr>
            <tr>
                <td class="text-left" nowrap style="width: 30px">Cust.</td>
                <td style="width: 5px">:</td>
                <td class="text-left" colspan="2"><?php echo $SOdata->CsMbNo ?> <?php echo trim($SOdata->SOCsNm) ?></td>
            </tr>
            <tr>
                <td class="text-left" nowrap>Sales</td>
                <td >:</td>
                <td class="text-left" colspan="2"><?php echo $SOdata->sales ?></td>
            </tr>
            <tr>
                <td class="text-left" nowrap>Kasir</td>
                <td >:</td>
                <td class="text-left" colspan="2"><?php echo $SOdata->nama_user ?></td>
            </tr>
            <tr>
                <td class="text-left" colspan="3"><?php echo $SOdata->SOPrint<=1?"": "Cetakan ke: ".($SOdata->SOPrint+1) ?></td>
                </tr>
            </table>
        </div>
        <hr>
        <table class="word-table" style="margin-bottom: 0px" width="100%">
            <tbody>
                <?php
                $i = 0;
                $total = 0;
                $total_dpp = 0;
                $total_qty = 0;
                $setPpn = 1.12;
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
                    if ($row->DSOGdg!="") {
                        $gud = "(".$row->DSOGdg.")";
                    }else{
                        $gud ="";
                    }
                    $i++;
                    echo '<tr>
                    <td class="text-left" colspan="3">'.$row->PdANo.' '.$row->PdNm.'<small style="float:right">'.($row->PdPPN=="Y"?$row->PdSeri." N":$row->PdSeri).'</small></td>
                    </tr>';
                    echo '<tr>
                    <td class="text-left">'.$gud.'</td>
                    <td class="text-right">'.$row->DSOQty.' x '.rp($row->DSOHrgSatNet).'</span></td>
                    <td class="text-right">'.rp($row->DSOQty*$row->DSOHrgSatNet).' </td>
                    </tr>';
                    $total += ($row->DSOQty*$row->DSOHrgSatNet);
                    if ($row->PdPPN=="Y") {
                        $total_dpp += ($row->DSOQty*$row->DSOHrgSatNet);
                    } else {
                        $total_dpp += ($row->DSOQty*$row->DSOHrgSatNet)/$setPpn;
                    }
                    $total_qty += $row->DSOQty;
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th class="txt-big" align="right" colspan="2"><strong>Sub Total</strong></th>
                    <th class="txt-big" align="right"><strong><?php echo rp_dua($total) ?></strong></th>
                </tr>
                <tr>
                    <th class="txt-big" align="right" colspan="2"><strong>Terbayar</strong></th>
                    <th class="txt-big" align="right"><strong><?php echo rp_dua($SOdata->SOTotByr) ?></strong></th>
                </tr>
                <tr>
                    <th class="txt-big" align="right" colspan="2"><strong>Sisa</strong></th>
                    <th class="txt-big" align="right"><strong><?php echo rp_dua($total-$SOdata->SOTotByr) ?></strong></th>
                </tr>
                <?php if (isset($data_byr) && count($data_byr)>0): ?>
                <tr>
                    <td align="left" colspan="2">Pembayaran</td>
                </tr>
                <?php $kbl = 0; foreach ($data_byr as $row): $kbl += $row->BSOKbl; ?>
              <tr>
                    <td align="right" colspan="2"><?php echo $row->TBKd ?></td>
                    <td align="right"><?php echo rp($row->BSORp-$row->BSOBiaya) ?></td>
                </tr>
                <?php if ($row->TBKd=="CCD"): ?>
                    <tr>
                        <td align="right" colspan="2">Biaya</td>
                        <td align="right"><?php echo rp($row->BSOBiaya) ?></td>
                    </tr>
                <?php endif ?>
            <?php endforeach ?>
            <tr>
                <td align="right" colspan="2">Kembali</td>
                <td align="right"><?php echo rp($kbl) ?></td>
            </tr>
        <?php endif ?>

        <tr>
          <td align="center" colspan="3" class="text-center">
            <?php         
            echo '<img width="100" src="'.site_url('barcode/cetak_qr/'.str_replace('/', "_", $SOdata->SOANo)).'" />';
            ?>
        </td>
    </tr>
    <tr>
        <td colspan="3" align="center" style="padding-top: 10px;">
            CUSTOMER CARE :  0822-8116-9745<BR>
        </td>
    </tr>
</tfoot>
</table>

<script type="text/javascript">
    window.print();
</script>
</body>
</html>
