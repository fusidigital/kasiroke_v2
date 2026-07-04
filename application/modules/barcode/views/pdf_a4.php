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
        width: 200mm;
        height: 295mm;
        padding-top: 18.5mm;
        padding-left: 0mm;
        display: block;
        margin: auto;
    }
    .header{
        height: 34mm;
    }
    .label{
        /*border: 1px solid #000;*/
        /*background: #ddd;*/
        width: 59mm;
        padding-left: 6mm;
        padding-right: 0mm;
        height: 86mm;
        float: left;
    }
    .kode {
        width: 100%;
        font-size: 16px;
        text-align: right;
        height: 9mm;
    }
    .nama{
        width: 100%;
        float: left;
        font-size: 14px;
        height: 18mm;
        text-align: left;
    }
    .harga{
        width: 100%;
        font-size: 22px;
        text-align: right;
        height: 38mm;
        font-weight: 900;
    }
    .harga-coret{
        width: 100%;
        font-size: 20px;
        height: 24mm;
        text-align: right;
        font-weight: bold;
        text-decoration: line-through;
    }
    .color{
        width: 100%;
        height: 20mm;
        font-size: 12px;
        text-align: right;
    }
</style>
</head>
<body >
    <div class="paper">
        <?php $i=0; foreach ($data as $row) : $i++; 
        ?>
        <div class="label">
            <div class="header"></div>
            <div class="kode"><?php echo $row->PdANo ?></div>
            <div class="nama">
                <?php echo $row->MrNm." ".$row->PdNm." ".$row->PdSat ?>
                <div style="text-align: right; font-size: 12px;"><?php echo substr($row->PdKet, 0, 24) ?></div>
            </div>
            <?php if ($tr->jenis_harga!="Harga Pricelist" && $row->PdHrg!=$row->PdHrgPL): ?>
                <div class="harga-coret">
                    <?php if ($tr->print_harga=="Y") {
                        echo $row->PdHrgPL!=0?"Rp. ".rupiah($row->PdHrgPL):""; 
                    } else {
                        echo "";
                    } ?>

                </div>
            <?php endif ?>
            <div class="harga">
                <?php if ($tr->print_harga=="Y") {
                    if ($tr->jenis_harga!="Harga Pricelist" && $row->PdHrg!=$row->PdHrgPL) {
                        echo $row->PdHrg!=0?"Rp. ".rupiah($row->PdHrg):"";
                    }else{
                        echo $row->PdHrgPL!=0?"Rp. ".rupiah($row->PdHrgPL):""; 
                    }
                    
                } else {
                    echo "";
                } ?>

            </div>
            <div class="color"><?php echo $row->PdWarna ?></div>
        </div>
        <?php 
        if ($i % 9 == 0) {
            echo "<div style='page-break-after: always;'></div>";
        }
    endforeach;
    ?>
</div>
<script type="text/javascript">
    window.print();
</script>
</body>
</html>