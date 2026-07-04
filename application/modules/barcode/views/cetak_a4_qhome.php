<!doctype html>
<html>
<head>
    <title>barcode</title>
<style>
     @font-face {
        font-family: code39;
        src: url('http://localhost/all/qhomepro.bjhome/assets/dist/font/barcode/Code39Azalea.ttf');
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
        padding-top: 4.3mm;
        padding-left: 20mm;
        display: block;
        margin: auto;
    }
    .header{
        height: 13mm;
    }
    .label{
        /* border: 1px solid #000; */
        /* background: #ddd; */
        width: 60mm;
        padding-right: 0mm;
        height: 36.8mm;
        float: left;
    }
    .kode {
        font-size: 18px;
        text-align: left;
        font-weight: bold;
        margin-top: .5mm;
    }
    .nama{
        font-size: 13px;
        text-align: left;
        height: 48px;
    }
    .harga{
        font-size: 26px;
        text-align: center;
        font-weight: bold;
        float: left;
        width: 100%;
        margin-left: 0px;
        margin-top: -1px;
    }
    .harga>p{
        font-size: 10px;
        text-align: center;
        font-weight: normal;
        margin: 0;
        line-height: 0.5;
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
    .container-barcode{
        float: left;
    }
    .container-barcode>img{
        width: 17mm;
    }
</style>
</head>
<body >
        <?php $i=0; foreach ($data as $row) : $i++; 
            if ($i==1) {
                echo "<div class='paper'>";
            }
        ?>
        <div class="label">
            <div class="header"></div>
            <div class="container-barcode">
                <?php         
                echo '<img src="'.site_url('barcode/cetak_qr/'.$row->PdANo).'" />';
                ?>
            </div>
            <div class="kode"><?php echo $row->PdANo ?></div>
            <div class="nama">
                <?php echo substr($row->MrNm." ".$row->PdNm." ".$row->PdSat,0,50) ?>
            </div>
            <div class="harga" <?= !($row->promo_tgl1!="" && $row->promo_tgl2!="")?"style='margin-top:3px'":"" ?>>
                <?php if ($tr->print_harga=="Y") {
                    if ($tr->jenis_harga!="Harga Pricelist" && $row->PdHrg!=$row->PdHrgPL) {
                        echo $row->PdHrg!=0?"Rp. ".rupiah($row->PdHrg):"";
                    }else{
                        echo $row->PdHrgPL!=0?"Rp. ".rupiah($row->PdHrgPL):""; 
                    }
                } else {
                    echo "";
                } ?>
                <?php if ($row->promo_tgl1!="" && $row->promo_tgl2!=""): ?>
                    <p>Periode : <?= tgl($row->promo_tgl1) ?> s.d <?= tgl($row->promo_tgl2) ?></p>
                <?php endif ?>
            </div>
        </div>
        <?php 
        if ($i % 24 == 0) {
            echo "</div>";
            echo "<div style='page-break-after: always;'></div>";
            echo "<div class='paper'>";
        }
    endforeach;
    ?>
</div>
<script type="text/javascript">
    window.print();
</script>
</body>
</html>