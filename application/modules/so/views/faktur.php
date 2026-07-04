<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            margin: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
        }
        .header-left {
            width: 50%;
        }
        .header-right {
            width: 50%;
            text-align: right;
        }
        h2 {
            margin: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        table td, table th {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        .no-border td {
            border: none;
            padding: 3px;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .mt-10 {
            margin-top: 10px;
        }
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            text-align: center;
        }
        .signature div {
            width: 30%;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="header-left">
            <b><?php echo getconfig("nmpt") ?></b>
            <table class="no-border">
                <tr><td>Tgl Faktur</td><td>: <?= tgl($SOdata->SOTgl) ?></td></tr>
                <tr><td>No. Faktur</td><td>: <?= $SOdata->inv ?></td></tr>
                <tr><td>Pembayaran</td><td>: 30 Hari</td></tr>
                <tr><td>Tgl Jatuh Tempo</td><td>: <?= $SOdata->SOTglTempo ?></td></tr>
                <tr><td>Sales</td><td>: <?php echo @$SO_pd[0]->SaNm; ?></td></tr>
            </table>
        </div>
        <div class="header-right">
            <?php if ($SOdata->SOPrint>1): ?>
                <small style="font-size:13px;">Cetakan Ke-<?php echo $SOdata->SOPrint; ?></small>
            <?php endif ?>
            <h2>FAKTUR PENJUALAN</h2>
            <b>Customer :</b><br>
            <?= $SOdata->SOCsNm ?><br>
            <?= $SOdata->SOAlmt ?>
        </div>
    </div>

    <table class="mt-10">
        <thead>
            <tr class="center bold">
                <th>KODE</th>
                <th>DESKRIPSI BARANG</th>
                <th>HARGA</th>
                <th>JUMLAH</th>
                <th>SATUAN</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 0;
            $total = 0;
            $total_qty = 0;
            $totalsemua = 0;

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
                echo '<tr style="font-size:16px;">
                <td nowrap  class="text-left txt-big">'.$row->PdANo.'</td>
                <td nowrap  class="txt-big">'.substr($row->PdNm,0,50).'</td>
                <td nowrap  class="text-right">'.rp($row->DSOHrgSatNet).'</td>
                <td nowrap  class="text-right txt-big">'.$row->DSOQty.'</span></td>
                <td nowrap >'.$row->PdSat.'</td>
                <td nowrap  class="text-right txt-big">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>
                </tr>';
                $total += ($row->DSOQty*$row->DSOHrgSatNet);
                $total_qty += $row->DSOQty;

            }

            ?>
        </tbody>
    </table>

    <?php
    $total = $SOdata->SOValue;
    $dpp   = $total / 1.11;
    $ppn   = $total - $dpp;
    ?>

    <table class="no-border mt-10">
        <tr>
            <td style="width:65%">Keterangan : <?= $SOdata->SOKet ?> <br> Info Rekening = <?php echo getconfig("norek") ?>
        </td>
        <td style="width:35%">
            <table style="width:100%">
                <tr><td class="right">Sub Total :</td><td class="right"><?= rp($SOdata->SOValue) ?></td></tr>
                <tr><td class="right">Diskon :</td><td class="right">-</td></tr>
                <tr><td class="right">DPP LAIN:</td><td class="right"><?= rp(round($dpp)) ?></td></tr>
                <tr><td class="right">PPN (11%) :</td><td class="right"><?= rp(round($ppn)) ?></td></tr>
                <tr><td class="right">Ongkos :</td><td class="right">0</td></tr>
                <tr class="bold"><td class="right">Total :</td><td class="right"><?= rp($SOdata->SOValue) ?></td></tr>
            </table>
        </td>
    </tr>
</table>

<div class="signature">
    <div>Dibuat Oleh,<br><br><br><br>________________</div>
    <div>Disetujui Oleh,<br><br><br><br>________________</div>
    <div>Diterima Oleh,<br><br><br><br>________________</div>
</div>

<script>
 window.print();
</script>

</body>
</html>