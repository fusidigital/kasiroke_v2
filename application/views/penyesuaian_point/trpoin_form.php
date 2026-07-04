<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">
      <input type="hidden" name="btn" id="btn" value="<?php echo $action; ?>" />
    </div>
    <div class="box-body">
      <div class="col-md-6">
        <div class="form-group col-md-6">
          <label for="char">Kode Transaksi#</label>
          <input readonly type="text" class="form-control input-sm" name="PnANo" id="PnANo" value="<?php echo $PnANo; ?>" />
        </div>
        <div class="form-group col-md-6">
          <label for="char">Tanggal</label>
          <input type="text" class="form-control input-sm date" name="PnTgl" id="PnTgl" placeholder="Tanggal" value="<?php echo $PnTgl==""?date('d/m/Y'):$PnTgl ; ?>" />
        </div>

        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs">
            <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Customer</a></li>
          </ul>
          <div class="tab-content">
            <!-- tab info penukaran_point -->
            <div class="tab-pane active" id="tab1">
             <div class="form-group">
              <div class="col-sm-6">
                <label>Kode Customer</label>
                <input type="text" class="form-control input-sm required" name="CsANo" id="CsANo" value="<?php echo $CsANo; ?>" />
              </div>
              <div class="col-sm-6">
                <label>Nama Customer</label>
                <div class="input-group">
                  <input type="text" class="form-control input-sm required" readonly name="CsNm" id="CsNm" value="<?php echo $CsNm ?>" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#CsANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <div class="col-sm-6">
                <label>Nomor Kartu</label>
                <input type="text" class="form-control input-sm required" name="CsMbNo" id="CsMbNo" value="<?php echo $CsMbNo; ?>" />
              </div>
              <div class="col-sm-6">
                <label>Nama Dikartu</label>
                <input type="text" class="form-control input-sm required" readonly name="CsMbNm" id="CsMbNm" value="<?php echo $CsMbNm ?>" />
              </div>
            </div>
            <div class="form-group">
              <label for="double">Point Customer</label>
              <input readonly type="text" class="form-control input-sm" name="CsPoinAwal" id="CsPoinAwal" value="<?php echo $CsPoinAwal; ?>" />
            </div>
            <div class="form-group">
              <label for="int">Penyesuaian Point</label>
              <input type="hidden" name="PnPoin_lama" id="PnPoin_lama" value="<?php echo $PnPoin; ?>" />
              <input onkeyup="hitung_point();" onkeypress="hitung_point()" type="text" class="form-control input-sm required" name="PnPoin" id="PnPoin" value="<?php echo $PnPoin; ?>" autocomplete="off" />
            </div>
            <div class="form-group">
              <label>Point Akhir</label>
              <input readonly type="text" class="form-control input-sm text-red" name="point_akhir" id="point_akhir" placeholder="Point Akhir" value="<?php echo $point_akhir; ?>" />
            </div>
            <div class="form-group">
              <label>Keterangan</label>
              <textarea class="form-control input-sm" name="PnKet"><?php echo $PnKet; ?></textarea>
            </div>
          </div>
          <!-- tab  -->
        </div>
      </div>
      <div class="box-footer">
      </div>
    </form>

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";

      $(document).ready(function() {
        uppercase();
        $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
        $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

        $("input.date").datepicker({
         format: 'dd/mm/yyyy',
         autoclose: true,
         forceParse: true,
         Default: true,
         pickDate: true,
         todayHighlight: true,
       });
      });

      var formHasChanged = false;
      var submitted = false;
      $(document).on('change', 'form input, form select, form textarea', function (e) {
        formHasChanged = true;
      });
      $(document).ready(function () {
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
      });
      $('#CsANo').autocomplete({
        serviceUrl: site+'penukaran_point/cari_customer',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#CsANo').val(''+data.id);
          $('#CsNm').val(''+data.nama);
          $('#CsMbNo').val(''+data.CsMbNo);
          $('#CsMbNm').val(''+data.CsMbNm);
          $('#CsPoinAwal').val(''+data.CsPoinAwal);
        }
      });
      $('#CsMbNo').autocomplete({
        serviceUrl: site+'penukaran_point/cari_customer',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#CsANo').val(''+data.id);
          $('#CsNm').val(''+data.nama);
          $('#CsMbNo').val(''+data.CsMbNo);
          $('#CsMbNm').val(''+data.CsMbNm);
          $('#CsPoinAwal').val(''+data.CsPoinAwal);
        }
      });
      function hitung_point(){
        p = parseFloat($('#CsPoinAwal').val());
        a  = parseFloat($("#PnPoin").val());
        t = (p+a);
        $("#point_akhir").val(t);
      }
    </script>