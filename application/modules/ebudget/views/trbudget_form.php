<style type="text/css">
  span.input-group-addon{
    font-size: 12px;
    color: #000;
  }
</style>
<form action="<?php echo $action ?>" method="post">
  <div class="box box-primary">
    <div class="box-body">
      <div class="form-horizontal">
        <div class="col-md-4">
          <div class="form-group">
            <label class="control-label text-left col-sm-4">E-Budget #</label>
            <div class="col-sm-8">
              <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">
              <input type="text" class="form-control input-sm"  name="bgano" id="bgano" placeholder="Nomor E-Budget" value="<?php echo $bgano; ?>" readonly>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label text-left col-sm-4">Periode <span class="msg text-danger"></span></label>
            <div class="col-sm-8">
              <input type="number" min="2000" max="<?php echo date('Y')+5 ?>" class="form-control input-sm" name="bgperiode" id="bgperiode" value="<?php echo $bgperiode; ?>">
            </div>  
          </div>
        </div>
        <div class="col-md-5">
          <div class="form-group">
            <label class="control-label text-left col-sm-3">Keterangan</label>
            <div class="col-sm-9">
              <textarea class="form-control" name="bgket" id="bgket" rows="3"><?php echo $bgket ?></textarea>
            </div>
          </div>
        </div>
        <!-- Colom 2 -->
        <div class="col-md-3">
          <div class="form-group">
            <label class="control-label text-left col-sm-5">Tanggal</label>
            <div class="col-sm-7">
              <input type="text" class="form-control input-sm date date2" name="bgtgl" id="bgtgl" placeholder="Tanggal E-Budget" value="<?php echo $bgtgl; ?>" readonly>
            </div>
          </div>
          <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon bg-blue text-bold" style="border: 0; border-radius: 7px 0 0 7px">TOTAL Rp :</span>
              <input type="text" class="form-control currency bg-blue" name="bgtotal" id="bgtotal" value="<?php echo $bgtotal; ?>" readonly style="border: 0;">
            </div>
          </div>
        </div>
      </div>

      <div class="nav-tabs-custom col-md-12" id="do_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Akun Perkiraan</a></li>
        </ul>
        <div class="tab-content" style="border: 1px solid #ddd">
          <div class="tab-pane active" id="tab1">
            <div class="table-responsive">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th class="text-center" rowspan="2">No</th>
                    <th class="text-center" rowspan="2">Sub Akun</th>
                    <th class="text-center" rowspan="2">Kode Akun</th>
                    <th class="text-center" rowspan="2">Nama Akun</th>
                    <th class="text-center" colspan="3">Budget</th>
                  </tr>
                  <tr>
                    <th class="text-center">/Tahun</th>
                    <th class="text-center">/Bulan</th>
                    <th class="text-center">/Hari</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    $i=0; $tmp = "";
                    foreach ($data_acp as $row) : 
                    $i++;
                    if ($tmp!=$row->AcGNm) {
                      echo "<tr><td colspan='5'><strong style='font-size:14px;'>Group : ".$row->AcGNm."</strong></td></tr>";
                      $tmp = $row->AcGNm;
                    }
                  ?>
                  <tr>
                    <td class="text-center"><?php echo $i ?></td>
                    <td ><?php echo $row->AcSNm ?></td>
                    <td class="text-center"><?php echo $row->AcPKd ?></td>
                    <td ><?php echo $row->AcPNm ?></td>
                    <td class="text-center" width="200">
                      <input type="text" name="budget[<?php echo ($i-1) ?>]" class="form-control input-sm currency inpbd" value="<?php echo rp($row->dbgvalue) ?>">
                      <input type="hidden" name="acpkd[<?php echo ($i-1) ?>]" value="<?php echo $row->AcPKd ?>">
                    </td>
                    <td class="text-center" width="150">
                      <input type="text" name="bdbln" id="bdbln" class="form-control input-sm currency" readonly>
                    </td>
                    <td class="text-center" width="150">
                      <input type="text" name="bdhr" id="bdhr" class="form-control input-sm currency" readonly>
                    </td>
                  </tr>
                  <?php endforeach ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <p class="pull-right">
          Akses Terakhir : <?php echo $user.' '.last_tgl($tgl); ?>
        </p>
      </div>
    </div>
  </form>


  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
    var seq = 0;
    var ket="i";
    var action="<?php echo $button ?>";
    var locale = "en-US";
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });
    var formHasChanged = false;
    var submitted = false;
    $(document).on('change', 'form input, form select, form textarea', function (e) {
      formHasChanged = true;
    });

    $(document).ready(function () {
      hitung_total();
      window.onbeforeunload = function (e) {
        if (formHasChanged && !submitted) {
          var message = "You have not saved your changes.", e = e || window.event;
          if (e) {
            e.returnValue = message;
          }
          return message;
        }
      }
      $("form").submit(function() {
        submitted = true;
      });

      $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
      $("input.date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        forceParse: true,
        Default: true,
        pickDate: true,
        todayHighlight: true,
      });
      
      $('input.currency').bind("keyup change",function (){
        rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
        rpp = isNaN(rpp)?0:rpp;
        b = $(this).val();
        if (b.substr(b.length - 1)!=".") {
          if ((rpp % 1)<0) {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
          } else {
            if (b.substr(b.length - 2)!=".0") {
              $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
            }
          }
        }
      });

      $('input.currency').focus(function(){
        $(this).select();
      });
    });

    $('.inpbd').keyup(function(e) {
      bt = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
      bb = bt/12;
      bh = bt/365;
      $(this).closest('tr').find('input#bdbln').val(rp(bb));
      $(this).closest('tr').find('input#bdhr').val(rp(bh));
      hitung_total();
      ri = parseInt($(this).attr('name').match(/\d+/)[0]);
      inp = $('.inpbd');
      if(e.keyCode==40){
        if (ri<inp.length) {
          inp[ri+1].focus();
          inp[ri+1].select();
        }
      } else if (e.keyCode==38) {
        if (ri>0) {
          $(inp[ri-1]).focus();
          $(inp[ri-1]).select();
        }
      }
    });

    function hitung_total() {
      inp = $('input.inpbd');
      total = 0;
      for (var i = 0; i < inp.length; i++) {
        bt = parseFloat($(inp[i]).val().replace(/[^0-9-.]/g,''));
        bb = bt/12;
        bh = bt/365;
        $(inp[i]).closest('tr').find('input#bdbln').val(rp(bb));
        $(inp[i]).closest('tr').find('input#bdhr').val(rp(bh));
        a = parseFloat($(inp[i]).val().replace(/[^0-9-.]/g,''));
        a = isNaN(a)?0:a;
        total += a;
      }
      $('#bgtotal').val(rp(total));
    }

  </script>