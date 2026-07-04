<!doctype html>
<html>
<head>
    <title>Giro Keluar</title>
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
    font-size: 14px;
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
    font-size: 14px;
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
    font-size: 14px;
}
</style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td colspan="3"><h1>BUKTI GIRO KELUAR</h1></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->GiNo ?></h3></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Bank :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $data->GiNmBank ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right" width="90">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->GiTglTrans) ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Jth Tempo :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->GiTglTmpo) ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Tgl Cair :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo tgl($data->GiTglCair) ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
<!--             <tr>
                <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td>
            </tr> -->
            <tr>
                <td align="right"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
        <table style="margin-left:120px;">
            <tr>
                <td colspan="2" style="height:18px;">
                </td>
            </tr>
            <tr>
                <td ><strong>Nominal Rp</strong></td>
                <td class="text-left"><strong><?php echo rp($data->GiRp) ?></strong></td>
            </tr>
            <tr>
                <td ><strong>Sisa Rp </strong></td>
                <td class="text-left"><strong><?php echo rp($data->GiRp-$data->GiUsed) ?></strong></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left" colspan="4">Digunakan Untuk Pembayaran :</th>
            <th class="text-right">Tnggal Bayar</th>
            <th class="text-right">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        foreach ($det->result() as $row) {
            $i++;
            echo '<tr>
            <td>KONTRABON</td>
            <td>'.$row->BKBANo.'</td>
            <td>'.$row->SpANo.'</td>
            <td>'.$row->SpNm.'</td>
            <td class="text-right">'.tgl($row->BKBTgl).'</td>
            <td class="text-right">'.rp($row->BKBRp).'</td>
            </tr>';
        }
        foreach ($jm as $row1) {
            echo '<tr>
            <td>JURNAL MANUAL</td>
            <td>'.tgl($row1->JmTgl).'</td>
            <td><a href="'.base_url('jm_giro_keluar?q=').$row->JmANo.'" target="_blank">'.$row->JmANo.'</a></td>
            <td>-</td>
            <td>-</td>
            <td class="text-right">'.rp($row1->total).'</td>
            </tr>';
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='9'>&nbsp;</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="min-height:28px;"><?php echo $data->GiKet ?></td>
            <th class="txt-big"  align="right"><strong>TOTAL</strong></th>
            <th class="txt-big" align="right"><strong><?php echo number_format($data->GiUsed,2,'.',',') ?></strong></th>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
 window.print();
</script>
</body>
</html>