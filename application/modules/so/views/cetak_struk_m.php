<!doctype html>
<html>
<head>
    <title>QHOMEMART - Sales Order</title>
    <style>
    @page {
        margin: 0 5.5mm;
        margin-left: 6mm;
    }
    body{
        font-family: "Trebuchet MS", Helvetica, sans-serif;
        font-size: 13px;
        margin: 0 6mm;
        margin-left: 5mm;
        /*width: 55mm;*/
        max-width: 59mm;
    }
    h3,h2,h1,h4,p,pre{
        margin-top: 0;
        margin-bottom: 0;
        font-family: Verdana, Geneva, sans-serif;
    }
    pre,p {

        font-family: "Trebuchet MS", Helvetica, sans-serif;
        font-size: 13px;
    }
    hr{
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
    min-height: 1px;
    display: block;
    margin-bottom: 5px;
}
.bagi table, table{
    font-size: 12px;
    width: 100%;
    border:none;
    border-collapse: collapse;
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
.border-top{
    border-top: 1px solid #000;
}
</style>
</head>
<body>
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td class="text-center" colspan="4"><strong style="font-size: 16px"><?php echo getconfig("nmpt") ?></strong>
                    <br>
                    QHOMEMART YOGYAKARTA<br>
                    JLN RAYA JANTI RINGROAD TIMUR NO.96<br>
                    KANOMAN BANGUNTAPAN BANTUL<br>
                    PHONE 0274-4932288, FAX 0274-4932255<br>
                    NPWP : 02.256.922.2-543.000<br>
                    TANGGAL PKP : 10/03/2008<br><br>
                </td>
            </tr>
            <tr>
                <td class="text-left" nowrap colspan="3"><?php echo tgl($SOdata->SOTgl) ?> <?php echo $SOdata->SOJam ?> </td>
                <td class="text-right" nowrap><?php echo $SOdata->SOANo ?></td>
            </tr>
            <tr>
                <td class="text-left" nowrap style="width: 30px">Cust.</td>
                <td style="width: 5px">:</td>
                <td class="text-left" colspan="2"><?php echo $SOdata->CsMbNo ?> <?php echo trim($SOdata->SOCsNm) ?></td>
            </tr>
            <tr>
                <td class="text-left" nowrap></td>
                <td ></td>
                <td class="text-left" colspan="2"><?php echo $SOdata->CsTelp ?> <?php echo $SOdata->SOAlmt ?></td>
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
                <td class="text-right">Akhir Bayar <?php echo tgl(@$tgl_bayar->BSOTgl) ?></td>
            </tr>
        </table>
    <hr>
    <table style="margin-bottom: 0px">
        <tbody>
            <?php
            $i = 0;
            $total = 0;
            $total_dpp = 0;
            $total_qty = 0;
            $setPpn = get_ppn_rate($SOdata->SOTgl);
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
                $i++;
                echo '<tr>
                <td class="text-left"  colspan="3">'.$row->PdANo.' '.substr($row->PdNm,0,21).'<small style="float:right">'.($row->PdPPN=="Y"?$row->PdSeri." N":$row->PdSeri).'</small></td>
                </tr>';
                echo '<tr>
                <td class="text-left txt-big"  colspan="2">&nbsp;&nbsp;&nbsp;<strong>'.$row->DSOQty.'</strong> @'.rp($row->DSOHrgSatNet).'</span></td>
                <td class="text-right txt-big" ><strong>'.rp($row->DSOQty*$row->DSOHrgSatNet).'</strong></td>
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
    </table>
    <table style="margin-bottom: 0px">
        <thead>
            <tr>
                <th class="txt-xbig border-top" align="right"><strong>TOTAL</strong></th>
                <th class="txt-xbig border-top" align="right" colspan="2"><strong><?php echo rp($total) ?></strong></th>
            </tr>
            <tr>
                <th class="txt-big" align="right"><strong>Terbayar</strong></th>
                <th class="txt-big" align="right" colspan="2"><strong><?php echo rp($SOdata->SOTotByr) ?></strong></th>
            </tr>
            <tr>
                <th class="txt-big" align="right"><strong>Sisa</strong></th>
                <th class="txt-big" align="right" colspan="2"><strong><?php echo rp($total-$SOdata->SOTotByr) ?></strong></th>
            </tr>
            <tr>
                <th style="border-top: 1px solid #000" class="txt-big" align="right"><strong>DPP</strong></th>
                <th style="border-top: 1px solid #000" class="txt-big" align="right" colspan="2"><strong><?php echo rp($total_dpp); ?></strong></th>
            </tr>
            <tr>
                <th class="txt-big" align="right"><strong>PPn </strong></th>
                <th class="txt-big" align="right" colspan="2"><strong><?php echo rp($total-($total_dpp)) ?></strong></th>
            </tr>
            <?php if (isset($data_byr) && count($data_byr)>0): ?>
            <tr>
                <td align="right" colspan="3"><u>Rincian Pembayaran :</u></td>
            </tr>
            <?php $kbl = 0; foreach ($data_byr as $row): $kbl += $row->BSOKbl; ?>
            <tr>
                <td align="right"><?php echo $row->TBKd ?></td>
                <td align="right" colspan="2"><?php echo rp($row->BSORp) ?></td>
            </tr>
        <?php endforeach ?>
        <tr>
            <td align="right">Kembali</td>
            <td align="right" colspan="2"><?php echo rp($kbl) ?></td>
        </tr>
    <?php endif ?>

    <tr>
        <td colspan="3" align="center" style="padding-top: 10px; font-size: 10px;" >
            PELUNASAN TRNFER MHON DIISI NOMOR SO<BR>
            BUKTI TRANSFER MOHON DI INFO<BR>
            CUSTOMER CARE <BR>
            087837378889, 0274-622003<BR>
            HARGA SUDAH TERMASUK PPN<BR>
            BARANG DITERIMA DAN DICEK DENGAN BAIK SESUAI RINCIAN DIATAS<BR>
            RETUR BARANG MAKSIMAL 7HARI SETELAH TANGGAL PEMBELIAN<BR>
            (SYARAT DAN KETENTUAN BERLAKU)<BR>
            TERIMA KASIH ATAS KUNJUNGAN ANDA
        </td>
    </tr>
</thead>
</table>

<script type="text/javascript">
    window.print();
</script>
</body>
</html>
