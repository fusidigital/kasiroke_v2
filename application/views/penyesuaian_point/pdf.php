<!doctype html>
<html>
<head>
    <title>POINT</title>
    <style>
    @page {
     margin: 5mm;
 }
 body{
    font-family: "Arial", Gadget, sans-serif;
}

.word-table {
    border:none;
    border-collapse: collapse;
    width: 100%;
}
.word-table th, .word-table td{
    padding: 2px 5px;
    vertical-align: top;
}
.word-table thead th,.word-table tfoot th,
.word-table thead td,.word-table tfoot td{
    border:1px solid #000; 
    border-left: none;
    border-right: none;
}
h3,h2,h1,h4,p,pre{
    margin-top: 0;
    margin-bottom: 0;
}
pre,p {

    font-family: "Arial", Gadget, sans-serif;
    font-size: 12px;
}
hr{
    margin-top:10px;
    margin-bottom:10px;
    border-top-color: #000;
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
    width:50%;
    float: left;
    min-height: 1px;
    display: block;
    margin-bottom: 5px;
}
.bagi table, table{
    font-size: 11px;
    width: 100%;
}
.bagi table td {
    vertical-align: top;
    padding:0 5px;
}
.txt-red{
    color: #d73925;
}
.txt-big{
    font-size: 13px;
}
</style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>PENUKARAN POINT</h1></td>
            </tr>
            <tr>
                <td><strong>No : <?php echo $data->PnANo ?></strong></td>
            </tr>
            <tr>
                <td><strong>Tanggal : <?php echo tgl($data->PnTgl) ?></strong></td>
            </tr>
        </table>
        <br>
        <table style="border:1px solid #000;margin-left:20px;margin-right:20px;">
            <tr>
                <td><h2>Customer </h2></td>
                <td><h2>: <?php echo ($data->PnTgl) ?></h2></td>
            </tr>
            <tr>
                <td><h2>Nomer Kartu </h2></td>
                <td><h2>: <?php echo ($data->CsMbNo) ?></h2></td>
            </tr>
            <tr>
                <td><h2>NAma Di Kartu</h2></td>
                <td><h2>: <?php echo ($data->CsMbNm) ?></h2></td>
            </tr>
        </table>
    </div>
    <br>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
            <tr>
                <td align="right" class="txt-red"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
    </div>

    <table width="50%" style="border:1px solid #000;margin-left:20px;margin-right:20px;">
        <tr>
            <td><h2>Penukaran Point </h2></td>
            <td><h2>: <?php echo ($data->PnPoin) ?></h2></td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><h2>Keterangan </h2></td>
            <td><h2>: <?php echo ($data->PnKet) ?></h2></td>
            <td colspan="3"></td>
        </tr>
    </table>

    <table width="100%" style="border-collapse: collapse;">
        <tr>
            <td align="center" width="20%">
                Penerima<br><br><br><br><br>
                ( ___________________ )<br>
                Customer
            </td>
            <td align="center" width="20%">
                ADM<br><br><br><br><br>
                ( ___________________ )<br>
                CS
            </td>
            <td width="40%"></td>
            <td align="center" width="20%">
                Mengetahui<br><br><br><br><br>
                ( ___________________ )<br>
                Accounting
            </td>
        </tr>
    </table>
    <script type="text/javascript">
    window.print();
</script>
</body>
</html>