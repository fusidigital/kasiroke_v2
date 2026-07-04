<!doctype html>
    <html>
    <head>
        <title>SURAT JALAN</title>
        <style>
            @page { margin: 10px; }

            body{
                font-family: Arial, sans-serif;
                font-size: 14px;
            }

            table{
                border-collapse: collapse;
                width: 100%;
            }

            /* DEFAULT TANPA BORDER */
            th, td{
                padding: 5px;
            }

            /* KHUSUS DETAIL PRODUK */
            .table-produk th,
            .table-produk td{
                border: 1px solid #000;
            }

            .text-left{ text-align: left; }
            .text-center{ text-align: center; }
            .text-right{ text-align: right; }

            .title{
                font-size: 20px;
                font-weight: bold;
            }

            .top{
                vertical-align: top;
            }
        </style>
    </head>

    <body>

        <!-- HEADER -->
        <table>
            <tr>
                <td width="60%" class="top">
                    <div class="title">SURAT JALAN</div>
                    <div><?= $data->SJANo ?></div>

                    <?php  
                    $tgl = $data->SJTgl;
                    $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                    ?>

                    <div>Tanggal : <?= $tgl ?></div>
                    <div><?= $data->SJAlmt ?></div>
                    <div><?= $data->SJKpd ?></div>
                </td>

                <!-- FIX DISINI -->
                <td width="40%" class="text-right top">
                    <div class="title"><?= getconfig("nmpt") ?></div>
                </td>
            </tr>
        </table>

        <!-- SALES -->
        <table>
            <tr>
                <td width="50%"><b>Sales</b> : <?= !empty($produk) ? $produk[0]->SaNm : '-' ?></td>
            </tr>
        </table>

        <!-- TABEL PRODUK -->
        <table class="table-produk">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Deskripsi</th>
                    <th>Seri</th>
                    <th class="text-right">Kw</th>
                    <th class="text-right">Qty</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $i = 0;
                $total_qty = 0;

                foreach ($produk as $row) {
                    $i++;
                    echo "<tr>";

                    echo "
                    <td>
                    ".$row->DSJRefNo."<br>
                    <span style='font-size:11px;'>INV : ".$row->inv."</span>
                    </td>
                    <td>".$row->PdNm."</td>
                    <td>".$row->PdSeri."</td>
                    <td class='text-right'>".$row->PdKw."</td>
                    <td class='text-right'>".$row->DSJQty." ".$row->PdSat."</td>
                    </tr>";

                    $total_qty += $row->DSJQty;
                }

                for ($j=$i; $j < 6; $j++) { 
                    echo "<tr><td colspan='5'>&nbsp;</td></tr>";
                }
                ?>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="3"><?= $data->SJKet ?></td>
                    <td class="text-right"><b>TOTAL</b></td>
                    <td class="text-right"><b><?= $total_qty ?></b></td>
                </tr>
            </tfoot>
        </table>

        <br>

        <!-- KETERANGAN -->
        <table>
            <tr>
                <td class="text-center">
                    BARANG DITERIMA DENGAN BAIK DAN SESUAI RINCIAN DIATAS
                </td>
            </tr>
        </table>

        <br><br>

        <!-- TTD -->
        <table class="text-center">
            <tr>
                <td>Dibuat Oleh</td>
                <td>Checker</td>
                <td>Pengirim</td>
                <td>Penerima</td>
            </tr>
            <tr style="height:80px;">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>______________</td>
                <td>______________</td>
                <td>______________</td>
                <td>______________</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>Customer Nama Jelas</td>
            </tr>
        </table>

        <script>
            window.print();
        </script>

    </body>
    </html>