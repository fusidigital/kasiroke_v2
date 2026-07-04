<!doctype html>
<html>
<head>
    <title>barcode</title>
    <style>
    @font-face {
        font-family: code39;
        src: url('<?php echo site_url('assets/dist/font/barcode/Code39Azalea.ttf'); ?>');
    }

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
        width: 35%;
        float: left;
    }
    .container-barcode{
        width: 65%;
        float: right;
    }
    .harga{
        font-size: 10px;
        line-height: 19px;
        text-align: center;
        height: 19px;
        font-weight: bold;
    }
    .kode {
        font-size: 11px;
        line-height: 1;
        text-align: left;
    }
    .nama{
        float: left;
        font-size: 8px;
        line-height: 1;
        margin-top: -3px;
    }
    .header{
        height: 5mm;
    }
</style>
</head>
<body >
    <div class="paper">
        <?php foreach ($data as $row) : ?>
        <div class="print-area">
            <div class="label-kiri">
                <div class="header"></div>
                <div class="container-harga">
                    <div class="harga"><?php 
                    if ($tr->print_harga=="Y") {
                        echo rupiah($row->PdHrg); 
                    } else {
                        echo ""; 
                    } ?></div>
                    <div class="kode"><?php echo $row->PdANo ?></div>
                </div>
                <div class="container-barcode">
                    <font face="code39">*<?php echo $row->PdANo ?>*</font>
                </div>
                <div class="nama"><?php echo $row->MrNm." ".$row->PdNm." ".$row->PdSat ?></div>
            </div>
            <div class="label-kanan">
                <div class="header"></div>
                <div class="container-harga">
                    <div class="harga"><?php 
                    if ($tr->print_harga=="Y") {
                        echo rupiah($row->PdHrg); 
                    } else {
                        echo ""; 
                    } ?></div>
                    <div class="kode"><?php echo $row->PdANo ?></div>
                </div>
                <div class="container-barcode">
                    <font face="code39">*<?php echo $row->PdANo ?>*</font>
                </div>
                <div class="nama"><?php echo $row->MrNm." ".$row->PdNm." ".$row->PdSat ?></div>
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