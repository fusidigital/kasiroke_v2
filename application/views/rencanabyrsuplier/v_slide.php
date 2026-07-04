<link rel="stylesheet" href="<?=base_url() ?>/assets/bootstrap/css/bootstrap.min.css">
<script src="<?=base_url() ?>/assets/plugins/jQuery/jquery-2.2.4.min.js"></script>
  <script src="<?=base_url() ?>/assets/plugins/jQueryUI/jquery-ui.min.js"></script>
  <script src="<?=base_url() ?>/assets/bootstrap/js/bootstrap.min.js"></script>
  <style>
  .carousel-control.left{
    background-image:none;
  }
  .carousel-control.right{
    background-image:none;
  }
  .carousel-control{
    width: 3%;
    color:#3c763d;
  }
  .carousel-control .glyphicon-chevron-left, .carousel-control .glyphicon-chevron-right, .carousel-control .icon-next, .carousel-control .icon-prev{
    top:10%;
  }
  </style>
<div class="content-wrapper" style="background: #fff;">
<div id="carousel-example-generic" class="carousel slide" data-interval="false" data-wrap="false">
  <ol class="carousel-indicators">
    <?php 
      $no=0;
      $st='active';
      foreach ($dataRencana as $keyRencana => $valRencana) {
        echo '<li data-target="#carousel-example-generic" data-slide-to="'.$no.'" class="'.$st.'"></li>';
        $no++;
        $st='';
      }
    ?>
  </ol>

  <div class="carousel-inner" role="listbox">
    <?php 
      $st2='active';
      foreach ($dataRencana as $keyRencana => $valRencana) {
    ?>
    <div class="item <?=$st2?>" style="background: #efefef;min-height:300px;">
      <div style="padding:20px 50px 20px 50px;">
        <table class="table table-bordered table-striped" id="dataRencana" style="font-size:11px;">
          <thead>
            <tr>
              <th  class="text-center bg-primary">NO</th>
              <th  class="text-center bg-primary">NAMA SUPLIER</th>
              <th  class="text-center bg-primary">KONTRA BON</th>
              <th  class="text-center bg-primary">NOMINAL</th>
              <th  class="text-center bg-primary">JATUH TEMPO</th>
              <th  class="text-center bg-primary">TANGGAL BAYAR</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $no=1;
              $totNominal=0;
              foreach ($valRencana as $keyDtl => $valDtl) {
                $exTempo=explode('-',$valDtl['tgl_tempo']);
                $exBayar=explode('-',$valDtl['tgl_bayar']);
                echo'<tr>
                  <td>'.$no.'</td>
                  <td>'.$valDtl['SpNm'].'</td>
                  <td class="text-center">'.$valDtl['KBANo'].'</td>
                  <td class="text-right">'.number_format($valDtl['nominal'],2,',','.').'</td>
                  <td class="text-center">'.$exTempo[2].'-'.$exTempo[1].'-'.$exTempo[0].'</td>
                  <td class="text-center">'.$exBayar[2].'-'.$exBayar[1].'-'.$exBayar[0].'</td>
                </tr>';
                $no++;
                $totNominal=$totNominal+$valDtl['nominal'];
              }
            ?>
            <tr>
              <td class="text-right" colspan="3"><b>TOTAL</b></td>
              <td class="text-right"><b><?=number_format($totNominal,2,',','.')?></b></td>
              <td colspan="2"></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="carousel-caption">
      </div>
    </div>
    <?php $st2=''; } ?>
    
  </div>

  <!-- Controls -->
  <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
</div>