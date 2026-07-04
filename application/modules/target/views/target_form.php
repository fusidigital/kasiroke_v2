<style type="text/css">
  .input-group-addon {
    padding: 5px 5px;
    font-size: 12px;
  }
  .white-bg {
    background-color: white!important;
  }
</style>
<form>
  <div class="box box-danger">
    <div class="box-body form-horizontal">
      <input type="hidden" name="TgId" id="TgId" value="<?=$TgId?>">
      <div class="row no-margin">
        <div class="col-md-3">
          <div class="form-group">
            <label class="col-sm-6 control-label text-left">Periode</label>
            <div class="col-sm-6">
              <input type="text" class="form-control input-sm date date2" readonly name="TgPeriode" id="TgPeriode" 
              value="<?= $TgPeriode ?>" />
            </div>
          </div>
        </div>
      </div>

      <div class="nav-tabs-custom" id="po_tab">
        <ul class="nav nav-tabs">
          <?php for ($i=1; $i < 13; $i++) { ?>
            <li onclick="hitung_total(<?=$i?>)">
              <a href="#tab<?=$i?>" data-toggle="tab" aria-expanded="false"><?=date('M', mktime(0, 0, 0, $i, 10))?></a>
            </li>
          <?php } ?>
        </ul>
        <div class="tab-content">
          <?php for ($i=1; $i < 13; $i++) { ?>
            <div class="tab-pane row" style="margin: 0" id="tab<?=$i?>">
              <div class="col-md-7"><h3 style="margin:10px 0 20px;"><?=date('F', mktime(0, 0, 0, $i, 10))?></h3></div>
              <div class="col-md-5">
                <div class="input-group">
                  <span class="input-group-addon bg-blue text-bold" style="border: 0;border-top-left-radius: 8px;border-bottom-left-radius: 8px;">Total Rp. </span>
                  <input id="total_<?=$i?>" type="text" readonly class="form-control input-lg currency text-right bg-blue text-bold" style="border: 0">
                </div>
              </div>
              <div class="col-md-7" style="max-width: 600px; margin: 0 20px;">
                <?php foreach ($detail[$i] as $k => $v) { ?>
                  <div class="form-group">
                    <label class="col-sm-6 control-label text-left"><?=$v->KtgNm?></label>
                    <div class="input-group col-sm-6">
                      <div class="input-group-btn" style="width: 50px">
                        <input type="text" disabled class="form-control input-sm " value="Rp">
                      </div>
                      <input type="text" class="form-control input-sm inp-detail text-right inp-on currency bulan_<?=$i?>" 
                      id="detail-<?=$i?>-<?=$v->KtgANo?>" value="<?= rp($v->target) ?>" name="detail[<?=$i?>][<?=$v->KtgANo?>]" readonly />
                    </div>
                  </div>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
        </div> 
      </div>
    </div>
    <div class="box-footer">
      <i>Terakhir diakses oleh : <strong><?= $TgLsUsrNm ?></strong> Pada <strong><?= last_tgl($TgLsUpd) ?></strong></i>
    </div>
  </div>
</form>

<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>
<script type="text/javascript">
  var curmon = 1
  $(function() {
    hitung_total(curmon)
    $('[href="#tab1"]').closest('li').addClass('active')
    $('#tab1').addClass('active')

    $('input.currency').bind("keyup change",function() {
      let rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''))
      rpp = isNaN(rpp)?0:rpp
      b = $(this).val();
      if (b.substr(b.length - 1)!=".") {
        if ((rpp % 1)<0) {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}))
        } else {
          if (b.substr(b.length - 2)!=".0") {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}))
          }
        }
      }
      hitung_total(curmon)
    })

    <?php if($button!='Read') { ?>
      $('input.currency').focus(function(){
        $(this).select()
      });
      $("input.date").datepicker({
        format: 'yyyy',
        autoclose: true,
        viewMode: "years", 
        minViewMode: "years"
      })

      $('.inp-on').removeAttr('readonly')
      $('#TgPeriode').addClass('white-bg')

      //DEBUG
      // $('.inp-detail').val('230000000')
    <?php } ?>
  })

  function hitung_total(mon) {
    curmon = mon
    let total = 0
    $('.inp-detail.bulan_'+mon).each(function() {
      total += parseInt($(this).val().replace(/\,/g, ''))
    })
    $('#total_'+mon).val(rp(total))
  }

  function edit_pdpo() {}

</script>
