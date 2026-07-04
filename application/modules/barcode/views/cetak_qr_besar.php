<!doctype html>
<html>
<head>
    <title>barcode</title>
    <style>
        font{
            font-size: 29px;
        }
        body {
            margin: 0;
            padding:0;
            font-family: "Arial";
        }
        .paper{
            width: 73mm;
            height: 30mm;
            display: block;
            margin: auto;
        }
        .print-area{
            /*background: #ddd;*/
            height: 30mm;
            /*height: 16.6mm;*/
            margin-left: .3cm;
            margin-right: .3cm;
            padding-top: .12cm;
            /*padding-bottom: .12cm;*/
        }
        .label{
            height: 100%;
            float: left;
            width: calc(100% - 3mm);
            margin-right: 1.5mm;
            padding-left: 1.5mm;
        }
        .harga{
            background-color: #fff;
            font-size: 20px;
            line-height: 30px;
            height: 30px;
            font-weight: bold;
        }
        .kode {
            margin-left: 10mm;
            font-size: 18px;
            line-height: 1;
            text-align: left;
            font-weight: bold;
        }
        .nama{
            /* float: left; */
            font-size: 12px;
            line-height: 1;
            height: 28px;
        }
        .header{
            height: 6mm;
        }
        .qr{
            float: left;
        }
    </style>
</head>
<body >
    <div class="paper">
        <?php $i=0; foreach ($data as $row) : $i++; 
        $nama = $row->MrNm." ".$row->PdNm;
        ?>
        <div class="print-area">
            <div class="label">
                <div class="header">
                </div>
                <div class="qr">
                    <?php         
                    echo '<img src="'.site_url('barcode/cetak_qr/'.$row->PdANo).'" />';
                    ?>
                </div>
                <div class="kode"><?php echo $row->PdANo ?></div>
                <div class="nama"><?php echo substr($nama, 0,65)." ".$row->PdSat ?></div>
                <div class="harga">
                    <?php if ($tr->print_harga=="Y") {
                        echo $row->PdHrg!=0?"Rp. ".rupiah($row->PdHrg):""; 
                    } else {
                        echo "";
                    } ?>

                </div>
            </div>
        </div>
        <?php 
            // if ($i==20) {
        echo "<div style='page-break-after: always;'></div>";
                // $i=0;
            // }
    endforeach;
    ?>
</div>
<script type="text/javascript">
   window.print();
</script>
</body>
</html>