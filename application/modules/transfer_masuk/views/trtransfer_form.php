  <form action="<?php echo $action; ?>" method="post">
    <input type="hidden" name="action" id="action" value="<?php echo $action; ?>" />
    <div class="box box-primary">
      <div class="box-header with-border">
      </div>
      <div class="box-body">
        <div class="row" style="margin:0">
          <div class="form-horizontal">
            <div class="form-group">
              <label class="control-label text-left col-sm-2">Tanggal Transfer</label>
              <div class="col-sm-3">
                <input required type="text" class="form-control input-sm date date2" name="TfTgl" id="TfTgl" placeholder="Tanggal tempo" value="<?php echo $TfTgl==""?date('d/m/Y'):$TfTgl; ?>" />
              </div>
            </div>
            <div class="form-group">
              <label class="control-label text-left col-sm-2">Transfer# </label>
              <div class="col-sm-3">
               <input readonly type="text" class="form-control input-sm" name="TfANo" id="TfANo" placeholder="(OTOMATIS)" value="<?php echo $TfANo; ?>" />
             </div>
           </div>

           <div class="form-group">
            <label class="control-label text-left col-sm-2">Rekening Bank</label>
            <div class="col-sm-6">
              <div class="input-group">
                <input value="<?php echo $BnANo; ?>" type="search" class="form-control input-sm required" name="BnANo" id="BnANo" placeholder="Ketik min 2 digit"/>
                <div class="input-group-btn" style="width: 50%">
                  <input type="text" value="<?php echo $BnNm; ?>" readonly class="form-control input-sm" name="namabank" id="namabank" />
                </div>
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening") ?>?q='+$('#skodeakun').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label text-left col-sm-2">Bank Rekanan <?php echo form_error('TfNmBank') ?></label>
            <div class="col-sm-6">
              <input type="text" class="form-control input-sm" name="TfNmBank" id="TfNmBank" value="<?php echo $TfNmBank; ?>" />
            </div>
          </div>
          <div class="row" style="margin:0">
            <div class="col-sm-4">
              <div class="form-group">
                <label class="control-label col-md-5 text-left">Nominal Rp.</label>
                <div class="col-md-7">
                  <input required type="text" class="form-control input-sm required currency" name="TfRp" id="totdebet" value="<?php echo $TfRp; ?>" />
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                <label class="control-label col-md-5 text-left">Digunakan Rp.</label>
                <div class="col-md-7">
                  <input readonly  type="text" class="form-control input-sm" name="TfUsed" id="totkredit" value="<?php echo $TfUsed; ?>" />
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label text-left col-sm-2">Keterangan</label>
            <div class="col-sm-6">
              <textarea class="form-control input-sm" name="TfKet" id="TfKet" rows="3"><?php echo $TfKet; ?></textarea>
            </div>
          </div>
        </div>
      </div>
      <!-- tabs -->
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
          <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Penggunaan Transfer</a></li>
        </ul>
        <div class="tab-content bg">
          <div class="tab-pane active" id="tab1">
            <span class="text-danger" id="msg_pd"></span>
            <div class="table-responsive">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Pembayaran</th>
                    <th>Customer</th>
                    <th>Nama Customer Di SO</th>
                    <th>Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- tab 2 end -->
        <div class="box-footer">
        </div>
      </div>
    </div>
  </form>

  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

  <script type='text/javascript'>

    var site = "<?php echo site_url();?>";
    $(document).ready(function() {
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });
      $('input.currency').bind("keyup change",function (){
        rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
        rpp = isNaN(rpp)?0:rpp;
        b = $(this).val();
        if (b.substr(b.length - 1)!=".") {
          if ((rpp % 1)<0) {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
          } else {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
          }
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


    function init() {
      $('input.currency').change(function(event) {
        if(event.which >= 37 && event.which <= 40) return;
        $(this).val(function(index, value) {
          if (value=='') {return '0';}
          else
            return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDiTfts: 2});
        });
      });
    }

    init();
    ambil_bayar_Tfro();
    var seq = 0;

    $("#tdetail input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("#tdetail input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });

    $('#BnANo').autocomplete({
      serviceUrl: site+'transfer_masuk/cari_bank',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#BnANo').val(''+data.id);
        $('#namabank').val(''+data.nama);

      }
    });


    function hapus_pdpo(a){
      acc = $($(a).closest('tr').find("td")[1]).text();
      accname = $($(a).closest('tr').find("td")[2]).text();

      $('#modalHapus #hps_pd').text(acc+' - '+accname);
      $('#modalHapus').modal('show');
      $('#modalHapus #btnhapus').val(acc);
    }

    function hapus_pdpo_y(AcPKd){
      TfANo = $('#TfANo').val();
      akun = $('#kodeakun').val();
      $.ajax({
        url: site+"transfer_masuk/hapus_detail",
        type: "post",
        data: {'TfANo':TfANo, 'AcPKd':AcPKd}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
        $(".sp").show();
        $("#modalHapus").modal("hide");
        toast("Produk <strong>"+akun+" - "+$('#akun').val()+"</strong> berhasil dihapus");
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }

    <?php if ($button!="Simpan") { ?>

      function ambil_bayar_Tfro() {
        TfANo = $('#TfANo').val();
        $.ajax({
          url: site+"transfer_masuk/ambil_bayarso",
          type: "post",
          data: {'TfANo':TfANo},
          beforeSend: function(){
            $("#loading").show();
          },
          success: function(data) {
           $("#tbl_produk tbody").html(data);
           $("#loading").hide();
           toast("Selesai","<i class=\'fa fa-check \'></i>","fadeout","center");
         },
         error: function(jqXHR, exception)
         {
          if (exception!="abort") {
            toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
            console.log(jqXHR.responseText);
            $("#loading").hide();
          }
        }

      });
      }

      <?php } ?>


    </script>