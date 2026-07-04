<!doctype html>
<html>
<head>
    <title>Jurnal Manual Transfer Keluar</title>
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
            font-size: 13px;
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
            font-size: 13px;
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
            font-size: 16px;
        }
    </style>
</head>
<?php
if($data->JmTgl <= '20220314'){
    $nmpt = getconfig('nmpt_202203');
}else{
    $nmpt = getconfig('nmpt');
}
?>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="4"><h4 style="font-size: 15px;">JURNAL MANUAL TRANSFER KELUAR</h4></td>
            </tr>
            <tr>
                <td colspan="2"><h3><span style="font-size: 12px">No.</span> <?php echo $data->JmANo ?></h3></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="left">Voucher :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $data->JmVouc ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="left" width="90">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->JmTgl) ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="left" width="90">Transfer :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->JmRef) ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
<!--             <tr>
                <td align="right" style="font-size:11px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td align="right"><h3><?php echo $nmpt ?></h3></td>
            </tr>
            <tr>
                <td align="right"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left">Kode Akun</th>
            <th class="text-left">Akun Perkiraan</th>
            <th class="text-left">Departemen</th>
            <th class="text-left">Keterangan</th>
            <th class="text-right">Debet</th>
            <th class="text-right">Kredit</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0; $totk=0; $totd=0;
        foreach ($det as $row) {
            $i++;
            echo '<tr>
            <td>'.$row->AcPKd.'</td>
            <td>'.$row->AcPNm.'</td>
            <td>'.$row->DpKd.'</td>
            <td>'.$row->DJmKet.'</td>
            <td class="text-right">'.rp($row->DJmSaldoD).'</td>
            <td class="text-right">'.rp($row->DJmSaldoK).'</td>
            </tr>';
            $totk += $row->DJmSaldoK;
            $totd += $row->DJmSaldoD;
        }

        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" style="min-height:32px;"></td>
            <td class="txt-big" align="right"><strong>TOTAL</strong></td>
            <td class="txt-big" align="right"><strong><?php echo rp($totd) ?></strong></td>
            <td class="txt-big" align="right"><strong><?php echo rp($totk) ?></strong></td>
        </tr>
    </tfoot>
</table>
<table width="100%" style="border-collapse: collapse;">
        <tr>
        <td align="center" width="20%">
            Dibayar Oleh
        </td>
        <td align="center" width="10%"></td>
        <td align="center" width="40%" colspan="2">
            Mengetahui
        </td>
        <td align="center" width="10%"></td>
        <td align="center" width="20%">
            Diterima Oleh
        </td>
    </tr>
    <tr>
        <td align="center" width="20%">
            <br><br><br><br>
            ( ______________ )<br>
        </td>
        <td align="center" width="10%"></td>
        <td align="center" width="20%">
            <br><br><br><br>
            ( Exc Mgr Acc & Tax )<br>
        </td>
        <td align="center" width="20%">
            <br><br><br><br>
            ( Mgr Accounting )<br>
        </td>
        <td align="center" width="10%"></td>
        <td align="center" width="20%">
            <br><br><br><br>
            ( ____________ )<br>
        </td>
    </tr>
</table>
<div style="page-break-after: always;"></div>
<script type="text/javascript">
    window.print();
</script>
</body>
</html>
