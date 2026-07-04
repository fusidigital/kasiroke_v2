<style>
  .list-group-item, .panel-heading {
    padding: 5px 7px;
  }
  .list-group-item {
    font-size: 11px;
  }
  .panel-title {
    font-size: 13px;
  }
  .bdg-det {
    margin-top: 0px;
  }
  .badge {
    font-size: 10px;
  }
  .spinn {
    position: absolute;
    top: 55%;
    left: 50%;
    margin: -25px 0 0 -25px;
  }
  .notbadge {
    float: right;
  }
  #data-2-<?=$akses?> > font {
    font-size: 13px;
  }
  .lbl-cek:hover {
    text-decoration: line-through;
  }
</style>

<div class="box box-default" style="margin-top: 15px;">
  <div class="box-body" style="padding: 20px;">
    <div class="row" style="margin: -20px 10px 0;">
      <div class="col-md-6" style="">
        <h3 style="font-size: 22px"><?=$header?></h3>
      </div>
      <div class="col-md-6" style="text-align: right; display: none;">
        <h3>
          <button id="btr-<?=$akses?>" class="btn btn-home-refresh" onclick="refresh('<?=$akses?>')" title="Refresh"><i class="fa fa-fw fa-refresh"></i></button>
        </h3>
      </div>
    </div>
    <div class="row" style="margin: 5px;">
      <div class="col-md-4">
        <div class="panel panel-primary" style="margin-bottom: 12px;">
          <div class="panel-heading">
            <font id="pt-0-<?=$akses?>" class="panel-title" style="font-size: 17px">Memuat judul..</font>
            <a id="det-1-<?=$akses?>" class="bdg-det" href="" style="margin-top: 2px;" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-1-<?=$akses?>" class="list-group" style="height: 288px; position: relative;"></div>
        </div>
        <div class="panel panel-warning">
          <div class="panel-heading">
            <font id="pt-5-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-6-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-6-<?=$akses?>" class="list-group" style="height: 130px; position: relative;"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panel-danger" style="margin-bottom: 12px;">
          <div class="panel-heading">
            <font id="pt-1-<?=$akses?>" class="panel-title" style="font-size: 17px">Memuat judul..</font>
            <a id="det-2-<?=$akses?>" class="bdg-det" href="" style="margin-top: 2px;" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-2-<?=$akses?>" class="list-group" style="height: 288px; position: relative;"></div>
        </div>
        <div class="row" style="margin: 0 5px;">
          <div class="col-md-12">
            <div class="panel panel-info">
              <div class="panel-heading">
                <font id="pt-4-<?=$akses?>" class="panel-title">Memuat judul..</font>
                <a id="det-5-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
              </div>
              <div id="data-5-<?=$akses?>" class="list-group" style="height: 130px"></div>
            </div>
          </div>              
        </div>
      </div>
      <div class="col-md-4">
        <div class="row" style="margin: 0 5px;">
          <div class="col-md-12">
            <div class="panel panel-warning" style="margin-bottom: 10px;">
              <div class="panel-heading">
                <font id="pt-2-<?=$akses?>" class="panel-title">Memuat judul..</font>
                <a id="det-3-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
              </div>
              <div id="data-3-<?=$akses?>" class="list-group" style="height: 130px"></div>
            </div>
          </div>              
        </div>
        <div class="row" style="margin: 0 5px;">
          <div class="col-md-12">
            <div class="panel panel-success" style="margin-bottom: 10px;">
              <div class="panel-heading">
                <font id="pt-3-<?=$akses?>" class="panel-title">Memuat judul..</font>
                <a id="det-4-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
              </div>
              <div id="data-4-<?=$akses?>" class="list-group" style="height: 130px"></div>
            </div>
          </div>              
        </div>
      </div>
      <?php  if(cek_akses('dbfin7')){ ?>
      <div class="col-md-12">
        <div class="row" style="margin: 0 5px;">
          <div class="col-lg-12">
            <div class="panel panel-success" style="margin-bottom: 10px;">
              <div class="panel-heading">
                <font id="judulRencana" class="panel-title">Rencana Pembayaran Suplier</font>
                <a id="detRencana" href="<?=base_url('rencanabyrsuplier'); ?>"><span class="badge">DETAIL</span></a>
              </div>
              <div id="dataRencana" class="list-group" style="height: 350px;">
                <iframe src="<?=base_url('rencanabyrsuplier/datahome') ?>" style="height:100%;width:100%;" title="Iframe Example"></iframe>
              </div>
            </div>
          </div>              
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</div>

<script>
  $(function() {
    var <?=$akses?> = []
    get_tf('title', '<?=$akses?>')

    <?php for ($i=1; $i<=6; $i++) { 
      if(cek_akses('db'.$akses.$i)) { ?>
        get_tf('<?=$i?>', '<?=$akses?>')
        <?=$akses?>.push('<?=$i?>')
      <?php } else { ?>
        get_tf('<?=$i?>', '<?=$akses?>', true)
      <?php } ?>
    <?php } ?>

    ax.<?=$akses?> = <?=$akses?>;
  })

  async function po_cbd_check(v, a) {
    console.log(a)
    if(a!='1') {
      showMsg('Peringatan', 'Anda tidak punya akses')
      $('.lbl-cek [type="checkbox"]').prop("checked", false)
    } else {
      var x = await ajaxx('po_cbd_check', {id:v})
      get_tf(6, '<?=$akses?>')
    }
  }

</script>
