<!DOCTYPE html>
<html>
<head>
  <title></title>
  <style>
    html, body {
      font-family: "Trebuchet MS", Helvetica, sans-serif;
    }

    @page {
      font-family: "Trebuchet MS", Helvetica, sans-serif;
      size: 21.50cm 21.50cm;
    }
    table {
      border-collapse: collapse;
    }
    table tr, table th, table td {
      font-weight: bold;
      margin: 0;
    }  
    table th, table td {
      padding: 2px;
      font-size: 10.5px;
    }
    .cen {
      text-align: center;
    }
    .rig {
      text-align: right;
    }
    .bd {
      border: 1px solid black;
    }
    .bdr {
      border-right: 1px solid black;
    }
    .bdd {
      border: 1px dotted black;
      width: 20px;
    }
    .thin {
      font-weight: normal!important;
    }
  </style>
</head>
<body>
  <table style="width: 100%;">
    <tr>
      <td colspan="3" rowspan="2" style="border-left: 3px solid black; border-top: 3px solid black; border-bottom: 3px solid black;">
        <img src="<?=base_url()?>assets/images/qhomemart-new.png" style="width: 125px; margin: 1px 0 0 1px;">
      </td>
      <td class="cen" colspan="8" style="border-right: 3px solid black; border-top: 3px solid black;"><?php echo getconfig('nmpt'); ?></td>
    </tr>
    <tr>
      <td class="cen" colspan="8" style="border-right: 3px solid black; border-bottom: 3px solid black;">
        Jl. Raya Janti Ring Road Timur No. 96 Banguntapan Bantul D I Yogyakarta 55198
      </td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td colspan="2">NO :</td>
      <td colspan="7" class="cen"><h3 style="font-weight: bold;font-size: 18px;">NOTES FORM</h3></td>
      <td>VIA :</td>
      <td><?=$NFVia?></td>
    </tr>
    <tr>
      <td colspan="3">NAMA SUPPLIER</td>
      <td colspan="6">: <?=$SpNm?></td>
      <td>TGL :</td>
      <td><?=$NFTgl?></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td colspan="9">DAFTAR FAKTUR PAJAK, BL, KONTRA BON DAN PEMBAYARAN :</td>
      <td>TOP :</td>
      <td><?=$SpTOP?> HARI</td>
    </tr>

    <tr>
      <td rowspan="2" class="cen bd">NO</td>
      <td rowspan="2" class="cen bd" style="min-width:30px">TGL FP</td>
      <td rowspan="2" class="cen bd">NO INVOICE</td>
      <td rowspan="2" class="cen bd" style="min-width:100px">NO FP</td>
      <td rowspan="2" class="cen bd">DPP</td>
      <td rowspan="2" class="cen bd">PPN</td>
      <td rowspan="2" class="cen bd">TOTAL INV</td>
      <td rowspan="2" class="cen bd" style="min-width:100px">NO BL</td>
      <td rowspan="2" class="cen bd" style="min-width:60px">NO KB</td>
      <td colspan="2" class="cen bd">PEMBAYARAN</td>
    </tr>
    <tr>
      <td class="cen bd">TGL</td>
      <td class="cen bd">KAS BSR / NO GIRO</td>
    </tr>
    <?php $n=1; foreach ($det as $k => $v) { 
      $a = $v->DNFTipe=='dt' ? $n++ : '';
      if(!($v->DNFTipe=='cn' && $v->DNFInv==0)) {
        ?>
        <tr>
          <td class="rig bd"><?=$a?></td>
          <td class="cen bd thin"><?=$v->DNFTgl?></td>
          <td class="cen bd thin blinv"><?=$v->DNFNoInv?></td>
          <td class="cen bd thin blfak"><?=$v->DNFNoFP?></td>
          <td class="rig bd thin"><?=$v->dpprp?></td>
          <td class="rig bd thin"><?=$v->ppnrp?></td>
          <td class="rig bd thin"><?=$v->invrp?></td>
          <td class="cen bd"><?=$v->DNFBLAno?></td>
          <td class="bdr"></td>
          <td class="bdr"></td>
          <td class="bdr"></td>
        </tr>
      <?php }
    } ?>
    <tr>
      <td colspan="4" class="cen bd">TOTAL</td>
      <td class="rig bd" id="t-dpp"><?=$tdpp?></td>
      <td class="rig bd" id="t-ppn"><?=$tppn?></td>
      <td class="rig bd" id="t-inv"><?=$tinv?></td>
      <td class="bd"></td>
      <td class="bd"></td>
      <td class="bd"></td>
      <td class="bd"></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td colspan="11">TGL NOTE :</td>
    </tr>
    <tr>
      <td colspan="9"></td>
      <td colspan="2">PETUGAS TT :</td>
    </tr>

    <tr><td></td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">ACCOUNTING</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>BM VS SJ&nbsp;</th>
            <th class="bdd"></th>
            <th>BL VS INV&nbsp;</th>
            <th class="bdd"></th>
            <th>NOMINAL & NAMA DI FP&nbsp;</th>
            <th class="bdd"></th>
            <th>KB&nbsp;</th>
            <th class="bdd"></th>
            <th>SYSTEM&nbsp;</th>
          </tr>
        </table>
      </td>
      <td>1) ACC1</td>
      <td class="cen bd"><?=$tta?></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">MANAGER</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>BM VS SJ&nbsp;</th>
            <th class="bdd"></th>
            <th>BL VS INV&nbsp;</th>
            <th class="bdd"></th>
            <th>NOMINAL & NAMA DI FP&nbsp;</th>
            <th class="bdd"></th>
            <th>KB&nbsp;</th>
          </tr>
        </table>
      </td>
      <td>2) ACC2</td>
      <td class="cen bd"><?=$ttb?></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">MERCHANDISE</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>PO VS HARGA DI INVOICE&nbsp;</th>
            <th class="bdd"></th>
            <th>NAMA SUPPLIER DI PO VS DI FP&nbsp;</th>
          </tr>
        </table>
      </td>
      <td>3) FIN</td>
      <td class="cen bd"><?=$ttc?></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">FINANCE</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>BM VS SJ&nbsp;</th>
            <th class="bdd"></th>
            <th>BL VS INV&nbsp;</th>
            <th class="bdd"></th>
            <th>NOMINAL & NAMA DI FP&nbsp;</th>
            <th class="bdd"></th>
            <th>PEMBAYARAN&nbsp;</th>
            <th class="bdd"></th>
            <th>KB&nbsp;</th>
          </tr>
        </table>
      </td>
      <td>4) FC</td>
      <td class="cen bd"><?=$ttd?></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">COST CONTROL</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>KELENGKAPAN DOKUMEN&nbsp;</th>
            <th class="bdd"></th>
            <th>PEMBAYARAN&nbsp;</th>
          </tr>
        </table>
      </td>
      <td colspan="2"></td>
    </tr>
    <tr><td>&nbsp;</td></tr>
    <tr>
      <td class="bd"></td>
      <td colspan="2">DIREKTUR</td>
      <td colspan="6" class="bd">
        <table style="font-size: 8pt;">
          <tr>
            <th class="bdd"></th>
            <th>PEMBAYARAN&nbsp;</th>
            <th class="bdd"></th>
            <th>GIRO&nbsp;</th>
            <th class="bdd"></th>
            <th>CEK&nbsp;</th>
            <th class="bdd"></th>
            <th>TUNAI&nbsp;</th>
          </tr>
        </table>
      </td>
      <td colspan="2"></td>
    </tr>
  </table>

  <script type="text/javascript">
    window.print()
  </script>
</body>
</html>