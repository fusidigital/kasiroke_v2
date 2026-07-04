<!doctype html>
<html>
<head>
    <title>QHOMEMART - Sales Order</title>
    <style>
        @page {
             margin: 5mm;
        }
        body{
            font-family: "Trebuchet MS", Helvetica, sans-serif;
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
        .word-table thead th,.word-table tfoot tr:first-child th,
        .word-table thead td,.word-table tfoot tr:first-child td{
            border:1px solid #000; 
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
           /* margin-top:10px;
            margin-bottom:10px;*/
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
            width:100%;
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
        .txt-xbig{
            font-size: 30px;
        }
    </style>
</head>
<body>
    <div class="bagi">
        <table border="0" style="border:none" style="margin-right:0px;">
            <tr>
                <td class="text-center" colspan="2"><strong>PT WINATAMA MAS MANDIRI</strong>
                <br>
                QHOMEMART YOGYAKARTA<br>
                JL RAYA JANTI<br>
                KANOMAN<br>
                PHONE<br>
                NPWP<br>
                TANGGAL<br><br>
                </td>
            </tr>
            <tr>
                <td class="text-left">Kasir : <?php echo $SOdata->SOUsr ?></td>
                <td class="text-right">Area : <strong><?php echo $SOdata->SOANo ?></strong></td>
            </tr>
            <tr>
                <td class="text-left"><?php echo date('d M Y') ?></td>
                <td class="text-right">Cetakan ke: 1 </td>
            </tr>
        </table>
    </div>
    <hr>
    <table class="word-table" style="margin-bottom: 0px" width="100%">
    <tbody>
        <?php
        $i = 0;
        $total = 0;
        $total_qty = 0;
        foreach ($SO_pd as $row) {
            $dis = "";
            if ($row->DSOPs1!=0){
                $dis .= $row->DSOPs1."%";
            }
            if ($row->DSOPs2!=0) {
                $dis .= " + ".$row->DSOPs2."%";
            }
            if ($row->DSOPs3!=0) {
                $dis .= " + ".$row->DSOPs3."%";
            }
            if ($row->DSORp!=0) {
                $dis .= " + ".number_format($row->DSORp,2,'.',',');
            }
            if ($dis=="") {
                $dis = "0";
            }
            if (substr($dis, 0, 3)==" + ") {
                $dis = substr($dis, 3);
            }
            $i++;
            echo '<tr>
                <td class="text-left" colspan="3">'.$row->PdNm.'</td>
            </tr>';
            echo '<tr>
                <td class="text-left"></td>
                <td class="text-left">'.$row->DSOQty.' @ '.number_format($row->DSOHrgSatNet,2,'.',',').'</span></td>
                <td class="text-right">'.number_format($row->DSOQty*$row->DSOHrgSatNet,2,'.',',').'</td>
            </tr>';
            $total += ($row->DSOQty*$row->DSOHrgSatNet);
            $total_qty += $row->DSOQty;
        }
    ?>
    </tbody>
    <tfoot>
    <tr>
        <th class="txt-xbig" align="right" colspan="2"><strong>TOTAL Rp.</strong></th>
        <th class="txt-xbig" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
    </tr>
    <tr>
        <th class="txt-big" align="right" colspan="2"><strong>Terbayar Rp.</strong></th>
        <th class="txt-big" align="right"><strong><?php echo number_format($total,2,'.',',') ?></strong></th>
    </tr>
    <tr>
        <th class="txt-big" align="right" colspan="2"><strong>Sisa Rp.</strong></th>
        <th class="txt-big" align="right"><strong><?php echo number_format(0,2,'.',',') ?></strong></th>
    </tr>
    </tfoot>
    </table>

    <script type="text/javascript">
        //window.print();
    </script>
</body>
</html>