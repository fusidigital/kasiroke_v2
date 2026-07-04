<!doctype html>
<html>
<head>
    <title>Surat Jalan</title>
    <style>
        @page { margin: 10px; }

        body{
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        table{
            border-collapse: collapse;
            width: 100%;
        }

        td, th{
            padding: 2px;
        }

        .border{
            border: 1px solid #000;
        }

        .text-center{ text-align:center; }
        .text-right{ text-align:right; }
        .text-left{ text-align:left; }

        .title{
            font-size: 17px;
            font-weight: bold;
            text-align: center;
        }

        .small{ font-size:11px; }

        .ttd td{
            height: 65px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<table>
    <tr>
        <td width="35%" class="border">
            <b><?= getconfig("nmpt") ?></b>

            <table>
                <tr>
                    <td>REFERENSI</td>
                    <td>: <?= $produk[0]->DSJRefNo ?><br>
                    <span style='font-size:9px;'>INV : <?= $produk[0]->inv ?></span></td>
                </tr>
                <tr>
                    <td>TGL SURAT JALAN</td>
                    <td>: <?= tgl($data->SJTgl) ?></td>
                </tr>
                <tr>
                    <td>SURAT JALAN</td>
                    <td>: <?= $data->SJANo ?></td>
                </tr>
                <tr>
                    <td>NAMA SALES</td>
                    <td>: <?= $produk[0]->SaNm  ?></td>
                </tr>
            </table>
        </td>

        <td width="30%" class="text-center">
            <div class="title">SURAT JALAN</div>
        </td>

        <td width="35%" class="border">
            <table>
                <tr>
                    <td><b>NAMA TOKO</b></td>
                    <td>: <?= $data->SJKpd ?></td>
                </tr>
                <tr>
                    <td><b>ALAMAT</b></td>
                    <td>: <?= $data->SJAlmt ?></td>
                </tr>
                <tr>
                    <td colspan="2"><?= $data->Telp ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<br>

<!-- TABEL PRODUK -->
<table class="border">
    <thead>
        <tr>
            <th class="border">KODE BARANG</th>
            <th class="border">NAMA BARANG</th>
            <th class="border">KW</th>
            <th class="border">QTY</th>
            <th class="border">SATUAN</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $total = 0;
        foreach($produk as $row): 
            $total += $row->DSJQty;
        ?>
        <tr>
            <td class="border text-center"><?= $row->PdANo ?></td>
            <td class="border"><?= $row->PdNm ?></td>
            <td class="border text-center"><?= $row->PdKw ?></td>
            <td class="border text-center"><?= $row->DSJQty ?></td>
            <td class="border text-center"><?= $row->PdSat ?></td>
        </tr>
        <?php endforeach; ?>

        <!-- kosongin biar tinggi sama -->
        <?php for($i=count($produk); $i<6; $i++): ?>
        <tr>
            <td class="border">&nbsp;</td>
            <td class="border"></td>
            <td class="border"></td>
            <td class="border"></td>
            <td class="border"></td>
        </tr>
        <?php endfor; ?>
    </tbody>

    <tfoot>
        <tr>
            <td colspan="3" class="border text-center"><b>TOTAL</b></td>
            <td class="border text-center"><b><?= $total ?></b></td>
            <td class="border text-center"><b>DUS</b></td>
        </tr>
    </tfoot>
</table>

<br>

<!-- KETERANGAN + KANAN -->
<table>
    <tr>
        <td width="70%" class="border">
            <b>KETERANGAN :</b><br>
            <?= $data->SJKet ?>
        </td>

        <td width="30%">
            <table class="border">
                <tr>
                    <td>NO. POL</td>
                    <td>: <?= $data->SJMobil ?></td>
                </tr>
                <tr>
                    <td>SOPIR</td>
                    <td>: <?= $data->SJSopir ?></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<br>

<!-- NOTE -->
<table>
    <tr>
        <td><b>NB :</b></td>
    </tr>
    <tr>
        <td><b>BARANG TELAH DITERIMA DENGAN BAIK DAN LENGKAP</b></td>
    </tr>
</table>

<!-- TTD -->
<table class="text-center ttd">
    <tr>
        <td>Dibuat Oleh,</td>
        <td>Checker,</td>
        <td>Pengirim,</td>
        <td>Penerima,</td>
    </tr>
    <tr>
        <td>__________</td>
        <td>__________</td>
        <td>__________</td>
        <td>__________<br>Nama & Cap</td>
    </tr>
</table>

<script>
    window.print();
</script>

</body>
</html>