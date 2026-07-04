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
        width: 101mm;
        height: 20mm;
        display: block;
        margin: auto;
    }
    .print-area{
        height: 20mm;
        width: 100%;
        margin-left: .3cm;
        margin-right: .3cm;
        padding-top: .25cm;
        /*padding-bottom: .12cm;*/
    }
    .label-kiri{
        height: 100%;
        float: left;
        width: calc(50% - 3mm);
        /*margin-right: 0.5mm;*/
        padding-left: 1.5mm;
    }
    .label-kanan{
        height: 100%;
        float: left;
        width: calc(50% - 3mm);
        /*margin-left: 1.5mm;*/
        /*padding-left: 1.5mm;*/
    }
    .container-harga{
        width: 75%;
        float: left;
    }
    .container-barcode{
        width: 25%;
        float: left;
    }
    .container-barcode>img{
        width: 100%;
    }
    .harga{
        font-size: 14px;
        text-align: left;
    }
    .kode {
        font-size: 14px;
        line-height: 1;
        text-align: left;
        font-weight: bold;
    }
    .nama{
        float: left;
        font-size: 9px;
        line-height: 1;
        width: 100%;
        margin-top: -4px;
        white-space: nowrap;
    }
    .header{
        height: 1.5mm;
    }
    .merk {
        margin-top: 1px;
        font-size: 12px;
        white-space: nowrap;
    }
</style>
</head>
<body >
    <div class="paper">
        <?php foreach ($data as $row) : ?>
            <div class="print-area">
                <div class="label-kiri">
                    <div class="header"></div>
                    <div class="container-barcode">
                        <?php         
                        echo '<img src="'.site_url('barcode/cetak_qr/'.$row->PdANo).'" />';
                        ?>
                    </div>
                    <div class="container-harga">
                        <div class="harga"><?php 
                        if ($tr->print_harga=="Y") {
                            echo "<strong>".rupiah($row->PdHrg)."</strong>"." / ".$row->PdSat; 
                        } else {
                            echo " / ".$row->PdSat; 
                        } ?></div>
                        <div class="kode"><?php echo $row->PdANo ?></div>
                        <!-- <div class="merk"><?php #echo $row->MrNm ?></div> -->
                    </div>
                    <div class="nama"><?php echo substr($row->PdNm, 0,32) ?></div>
                </div>
                <div class="label-kanan">
                    <div class="header"></div>
                    <div class="container-barcode">
                        <?php         
                        echo '<img src="'.site_url('barcode/cetak_qr/'.$row->PdANo).'" />';
                        ?>
                    </div>
                    <div class="container-harga">
                        <div class="harga"><?php 
                        if ($tr->print_harga=="Y") {
                            echo "<strong>".rupiah($row->PdHrg)."</strong>"." / ".$row->PdSat; 
                        } else {
                            echo " / ".$row->PdSat; 
                        } ?></div>
                        <div class="kode"><?php echo $row->PdANo ?></div>
                        <!-- <div class="merk"><?php #echo $row->MrNm ?></div> -->
                    </div>
                    <div class="nama"><?php echo substr($row->PdNm, 0,32) ?></div>
                </div>
            </div>
            <div style='page-break-after: always;'></div>
            <?php 
        endforeach;
        ?>

    </div>
    <script type="text/javascript">
    window.print();
</script>
</body>
</html>