<style>
  table.dntt tr, table.dntt th, table.dntt td {
    border: none;
    background-color: initial!important;
    font-weight: bold;
  }  
  table.dntt th, table.dntt td {
    padding: 4px 1px;
    font-size: 10px;
  }
  table.dntt *:not(.trappend):hover {
    background-color: initial!important;
    cursor: initial!important;
    box-shadow: initial!important;
  }
  .cen {
    text-align: center;
  }
  .rig {
    text-align: right;
  }
  .bd {
    border: 1px solid black!important;
  }
  .bdr {
    border-right: 1px solid black!important;
  }
  .bdd {
    border: 1px dotted black!important;
    width: 20px;
  }
  .trappend:hover {
    cursor: pointer!important;
    background-color: #bde7ff!important;
    font-weight: bolder;
  }
</style>

<div class="box box-danger">
  <div class="box-body form-horizontal">
    <table class="dntt" style="width: 100%; border: 3px solid black;">
      <tr>
        <td colspan="2" rowspan="3" style="border-left: 3px solid black; border-top: 3px solid black; border-bottom: 1px solid black;">
          <img src="<?=base_url()?>assets/images/qhomemart-new.png" style="width: 130px; margin: 1px 0 0 1px;">
        </td>
        <td class="cen" colspan="2" style="font-size: 13px;"><?php echo getconfig('nmpt'); ?></td>
        <td></td>
      </tr>
      <tr>
        <td class="cen" colspan="2">
          Jl. Raya Janti Ring Road Timur No. 96 Banguntapan Bantul
        </td>
        <td></td>
      </tr>
      <tr>
        <td class="cen" colspan="2" style="border-bottom: 1px solid black; font-size: 13px;">
          D I Yogyakarta 55198
        </td>
        <td style="border-bottom: 1px solid black;"></td>
      </tr>
      <tr>
        <td colspan="3" style="font-size: 15px; padding-left: 20px;">NO : <?=$TTANo?></td>
        <td>VIA :</td>
        <td class="cen"><?=$NFVia?></td>
      </tr>
      <tr>
        <td colspan="5" class="cen"><h3 style="font-weight: bold;">TANDA TERIMA</h3></td>
      </tr>
      <tr>
        <td colspan="2" style="font-size: 14px;">NAMA SUPPLIER</td>
        <td style="font-size: 14px;">: <?=$SpNm?></td>
        <td>TGL :</td>
        <td class="cen"><font><?=$NFTgl?></font></td>
      </tr>
      <tr>
        <td colspan="3"></td>
        <td>TOP :</td>
        <td class="cen"><?=$SpTOP?> HARI</td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
      <tr style="height: 30px;">
        <td class="cen bd">NO</td>
        <td class="cen bd">TGL FP</td>
        <td class="cen bd">NO FP</td>
        <td class="cen bd">NO INV</td>
        <td class="cen bd">TOTAL INV</td>
      </tr>
      <?php if(isset($det) && $type=='read') {
        $n=0; foreach ($det as $k => $v) { $n++; ?>
          <tr>
            <td class="cen bd"><?=$n?></td>
            <td class="cen bd "><?=$v->DNFTgl?></td>
            <td class="cen bd  blfak"><?=$v->DNFNoFP?></td>
            <td class="cen bd  blinv"><?=$v->DNFNoInv?></td>
            <td class="rig bd "><?=$v->invrp?></td>
          </tr>
          <?php 
        } 
      } ?>
      <tr>
        <td colspan="3" class="cen bd">TOTAL</td>
        <td class="bd"></td>
        <td class="rig bd"><?=isset($tinv)?$tinv:''?></td>
      </tr>
      <tr><td colspan="5">&nbsp;</td></tr>
      <tr>
        <td rowspan="4" style="border-right: 1px solid black;"></td>
        <td colspan="2" style="border-top: 1px solid black;">Adm Keuangan :</td>
        <td colspan="2" style="border-top: 1px solid black;">Dibayar</td>
      </tr>
      <tr>
        <td colspan="2"></td>
        <td colspan="2">TGL :</td>
      </tr>
      <tr>
        <td colspan="2"></td>
        <td colspan="2">Dng :</td>
      </tr>
      <tr>
        <td colspan="4" style="border-bottom: 1px solid black;">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="5">&nbsp;</td>
      </tr>
    </table>
  </div>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script>
  $(function() {
  })
</script>