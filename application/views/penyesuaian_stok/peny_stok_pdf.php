<!doctype html>
<html>
<head>
    <title>PENYESUAIAN STOK</title>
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
    font-size: 12px;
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
                <td colspan="3"><h3>PENYESUAIAN STOK</h3></td>
            </tr>
            <tr>
                <td colspan="3"><h3><span style="font-size: 11px">No.</span> <?php echo $data->PyANo ?></h3></td>
            </tr>
            <tr>
                <?php 
                $tgl = $data->PyTgl;
                $tgl = substr($tgl, 6,2).'/'.substr($tgl, 4,2).'/'.substr($tgl,0,4);
                ?>
                <td style="padding-right:1px;" align="right" width="80">Tanggal :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $tgl ?></td>
            </tr>
            <tr>
                <td style="padding-right:1px;" align="right">Gudang :</td>
                <td style="padding-left:1px;" colspan="2"><?php echo $data->GdKd ?> <?php echo $data->GdNm ?></td>
            </tr>
        </table>
    </div>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-left:20px;">
            <tr>
                <!-- <td align="right" style="font-size:10px;">[<?php echo $this->session->userdata("username")." ".date("d/m/Y H:i"); ?>] Hal. 1</td> -->
            </tr>
            <tr>
                <td align="right" class="txt-red"><h3><?php echo getconfig("nmpt") ?></h3></td>
            </tr>
            <tr>
                <td align="right" class="txt-red"><?php echo getconfig("kota") ?></td>
            </tr>
        </table>
    </div>

    <table class="word-table" style="margin-bottom: 0px">
        <thead>
          <tr>
            <th class="text-left" nowrap>No Produk</th>
            <th class="text-left">Deskripsi</th>
            <th class="text-right">Kw</th>
            <th class="text-left">Merk</th>
            <th class="text-left">Ukrn</th>
            <th class="text-left">Isi</th>
            <th class="text-left">Wrn</th>
            <th class="text-right">Qty</th>
            <th class="text-right">HPP</th>
            <th class="text-right">Total HPP</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        $tothpp = 0;
        foreach ($produk as $row) {
            $i++;
            $tothpp += ($row->DPyQty*$row->PdHrgBeliNet);
            echo '<tr>
            <td class="txt-big">'.$row->PdANo.'</td>
            <td nowrap>'.$row->PdNm.'</td>
            <td>'.$row->PdKw.'</td>
            <td>'.substr($row->MrNm,0,10).'</span></td>
            <td>'.$row->PdUkrn.'</td>
            <td>'.$row->PdIsi.'</td>
            <td class="text-left">'.$row->PdWarna.'</td>
            <td class="text-right">'.$row->DPyQty.' '.$row->PdSat.'</td>
            <td class="text-right txt-big">'.rp($row->PdHrgBeliNet).'</td>
            <td class="text-right txt-big">'.rp($row->DPyQty*$row->PdHrgBeliNet).'</td>
            </tr>';
            $total_qty += $row->DPyQty;
        }
        for ($j=$i; $j < 7; $j++) { 
            echo "<tr><td colspan='10'>&nbsp;</td></tr>";
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th class="txt-big" colspan="5" align="left"><?php echo $data->PyKet ?></th>
            <th class="txt-big" colspan="2" align="right"><strong>TOTAL QTY :</strong></th>
            <th class="txt-big text-right"><?php echo $total_qty."<br>&nbsp;" ?></th>
            <th class="txt-big text-right" colspan="2">TOTAL HPP : <?php echo rp($tothpp); ?></th>
        </tr>
    </tfoot>
</table>
<table border="0" <?php echo $ket=="full"?'style="position:fixed; bottom:10mm;"':''; ?>>
    <tr>
        <td class="text-center" width="20%">
            Dibuat Oleh<br><br><br><br><br>
            ( _________________ )<br>
            IC
        </td>
        <td class="text-center" width="20%">
            Diperiksa Oleh<br><br><br><br><br>
            ( _________________ )<br>
            ACCOUNTING
        </td>
        <td width="40%"></td>
    </tr>
</table>
<script type="text/javascript">
    window.print();
</script>
</body>
</html>