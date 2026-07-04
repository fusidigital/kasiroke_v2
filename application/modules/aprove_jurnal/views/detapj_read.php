<div class="box box-primary">
  <div class="box-header with-border">
  </div>
  <div class="box-body">
    <div class="col-sm-6">
      <div class="col-sm-6">
        <label>Jurnal #</label>
        <input type="text" readonly class="form-control" name="JmANo" id="JmANo" value="<?php echo $JmANo; ?>" />
      </div>
      <div class="col-sm-6">
        <label>Tanggal</label>
        <input readonly required type="text" class="form-control date" name="JmTgl" id="JmTgl" value="<?php echo tgl($JmTgl); ?>" />
      </div>
      <div class="col-sm-6">
        <label>Voucher</label>
        <input readonly type="text" class="form-control" name="JmVouc" id="JmVouc" placeholder="Voucher" value="<?php echo $JmVouc; ?>" />
      </div>
      <div class="col-sm-6">
        <label>Tag</label>
        <input required type="text" readonly class="form-control" name="JmTag" id="JmTag" maxlength="3" placeholder="Tag" value="<?php echo $JmTag; ?>" />
      </div>
    </div>

    <div class="col-sm-6">
      <div class="col-sm-12">
        <div class="col-sm-6">
          <label class="red">Tgl Approval</label>
          <input readonly type="text" readonly class="form-control text-red" name="JmApprTgl" id="JmApprTgl" value="<?=$JmApprTgl?>" />
        </div>
        <div class="col-sm-6">
          <label class="red">&nbsp;</label>
          <input required type="text" readonly class="form-control text-red" name="JmApprUsr" id="JmApprUsr" value="<?=$JmApprUsr?>" />
        </div>
      </div>
      <div class="col-sm-12">
        <div class="form-group">
          <label>Keterangan</label>
          <textarea readonly required rows="3" class="form-control" name="JmKet" rows="1" id="JmKet"><?php echo $JmKet; ?></textarea>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="col-sm-1">
          <label>Debet</label>
        </div>
        <div class="col-sm-5">
          <input readonly type="text" class="form-control" name="totdebet" id="totdebet" value="<?php echo $d; ?>" />
        </div>

        <div class="col-sm-1">
          <label>Kredit</label>
        </div>
        <div class="col-sm-5">
          <input readonly type="text" class="form-control" name="totkredit" id="totkredit" value="<?php echo $k; ?>" />
        </div>
      </div>   
    </div>

    <!-- tabs -->
    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs">
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Detail Jurnal</a></li>
      </ul>
      <div class="tab-content bg">
        <!-- tab 1 -->
        <div class="tab-pane active" id="tab2">
          <legend>Detail Jurnal <span class="text-danger" id="msg_pd"></span></legend>
            <table class="table table-bordered " id="tbl_produk">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Akun Perkiraan</th>
                  <th>Nama Perkiraan</th>
                  <th>Dept.</th>
                  <th>Nama Departemen</th>
                  <th>Debet</th>
                  <th>Kredit</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- tab 2 end -->
    </div>
  </div>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript'>
    var site = "<?php echo site_url();?>";
    $(document).ready(function() {
      $(window).keydown(function(event){
        if(event.keyCode == 13) {
          event.preventDefault();
          return false;
        }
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
    var locale = "en-US";

    tampil_pd();

    var seq = 0;

    function tampil_pd() {
      JmANo = $('#JmANo').val();
      $.ajax({
        url: site+"aprove_jurnal/get_produk/read",
        type: "post",
        data: {'JmANo':JmANo}
      })
      .done(function(data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        hitung_total_d();

      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }

    function hitung_total_d(){
      row = $('#tbl_produk tbody>tr');
      totald = 0;
      totalk =0;
      for (var i = 0; i < row.length; i++) {
        hrg = $($(row[i]).find("td")[5]).text();
        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));

        k = $($(row[i]).find("td")[6]).text();
        k = parseFloat(k.replace(/[^0-9-.]/g,''));

        totalk += isNaN(k)?0:k;
        totald += isNaN(hrg)?0:hrg;
      }
      $("#totkredit").val(parseFloat(totalk).toLocaleString(locale, {minimumFractionDigits: 2}));
      $("#totdebet").val(parseFloat(totald).toLocaleString(locale, {minimumFractionDigits: 2}));
    }


  </script>