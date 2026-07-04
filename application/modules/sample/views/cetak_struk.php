<!doctype html>
<html>
<head>
    <title>sales</title>
    <style>
    @page {
     margin: 0;
 }
 body{
    font-family: "Trebuchet MS", Helvetica, sans-serif;
    font-size: 12px;
    margin: 0;
    width: 100%;
    max-width: 70mm;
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
.td{
    padding: 0;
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
    font-size: 12px;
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
    <table class="word-table" style="margin-bottom: 0px" width="100%">
        <tbody>
            <tr>
                <td class="text-center txt-xbig" colspan="2">Keranjang</td>
            </tr>
            <tr>
                <td class="text-center txt-xbig" colspan="2">Customer : <?php echo $SOdata->SOCsNm ?></td>
            </tr>
            <tr>
                <td class="text-center txt-xbig" colspan="2">Tanggal : <?php echo tgl($SOdata->SOTgl) ?></td>
            </tr>
            <tr>
                <td class="text-center txt-xbig" colspan="2">Sales : <?php echo $SOdata->SaNm ?></td>
            </tr>
            <tr>
                <td colspan="2" class="text-center txt-xbig">NO : <?php echo $SOdata->SOANo ?></td>
            </tr>
            <tr>
                <td colspan="2" class="text-center">
                <?php         
                echo '<img width="150" src="'.site_url('barcode/cetak_qr/'.$SOdata->SOANo).'" />';
                ?>
                </td>
            </tr>
            <?php
            $i = 0; $total = 0;
            foreach ($SO_pd as $row) {
                echo '<tr>
                <td class="text-left" colspan="2"><strong class="txt-xbig">'.$row->PdANo.'</strong> / '.$row->MrNm.' / Lokasi: '.$row->DSOGdg.' '.$row->pb.'</td>
                </tr>';
                echo '<tr>
                <td class="text-left">'.substr($row->PdNm,0,40).'<br>SERI: '.$row->PdSeri.'</td>
                <td class="text-right" nowrap>'.$row->DSOQty.' @ '.rp($row->DSOHrgSatNet).' = '.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>
                </tr>';
                $total += ($row->DSOQty*$row->DSOHrgSatNet);
            }
            ?>
        </tbody>
        <tfoot>
            <?php 
                echo '<tr>
                <td class="text-right txt-xbig" colspan="2">TOTAL SQ = '.rp($total).'</td>
                </tr>';
             ?>
        <tr>
        <td colspan="2" align="left">
            Keterangan : <?php echo $SOdata->SOKet ?>
        </td>
    </tr>
        <tr>
        <td colspan="2" align="center" style="padding-top: 10px;">
            Serahkan Struk ini pada kasir untuk melakukan pembayaran
        </td>
    </tr>
</tfoot>
</table>

<script type="text/javascript">
    window.print();
</script>
</body>
</html>