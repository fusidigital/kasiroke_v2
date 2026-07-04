  <style type="text/css">
  #tbl_produk td {
    text-align: center;
    font-size: 16px;
    font-weight: 600;
  }
</style>
<form action="#" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">
    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="col-md-6 form-group">
          <label>Tanggal</label>
          <input type="text" class="form-control date" name="VoTglTrans" id="VoTglTrans" value="<?php echo date('d/m/Y') ?>"/>
        </div>
        <div class="col-md-6 form-group">
          <label> Dapat digunakan sampai Tanggal</label>
          <input type="text" class="form-control date required" name="VoTglExp" id="VoTglExp" value="<?php echo date('d/m/Y') ?>"/>
        </div>
        <div class="form-group">
          <label class="control-label col-md-4 text-left">Keterangan</label>
          <div class="col-md-8">
            <input type="text" class="form-control required" name="ket" id="ket" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-md-4 text-left">Nominal</label>
          <div class="col-md-8">
            <input type="number" class="form-control" name="nominal" id="nominal" />
          </div>
        </div>
        <div class="col-md-12 form-group">
          <label class="control-label col-md-4 text-left">Rumusan #</label>
          <div class="col-md-8">
            <input style="text-transform: uppercase;" type="text" class="form-control" name="rumus" id="rumus" />
          </div>
        </div>
        <div class="col-md-6 form-group">
          <label for="varchar">Nomor Voucher</label>
          <input type="number" class="form-control" name="seri1" id="seri1" />
        </div>
        <div class="col-md-6 form-group">
          <label for="varchar">S/D</label>
          <input type="number" class="form-control" name="seri2" id="seri2" />
        </div>
        <div class="col-md-6 form-group">
          <a onclick="create_giro();" class="btn btn-info"><i class="fa fa-refresh"></i> Hasilkan Nomor Voucher</a>
        </div>
          <div class="form-group">
            <div class="box-body">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th colspan="2">Voucher Yang Dihasilkan</th>
                  </tr>
                </thead>
                <tbody>

                </tbody>
              </table>

            </div>
          </div>
        <div class="box-footer">
        </div>
      </div>
      <div class="col-md-6">
        <label for="varchar">Keterangan</label>
        <textarea readonly class="form-control" name="rumus" id="rumus" style="min-height: 250px">
          Contoh :
          Rumusan  : ABC123
          nb : ditulis tanpa tagar atau simbol.

          Serial No   : 1 s.d. 10
          Hasil          : 10 Voucher, yaitu : ABC12301 s.d. ABC12310

          Rumusan  : ABC
          Serial No   : 12301 s.d. 12310
          Hasil          : 10 Voucher, yaitu : ABC12301 s.d. ABC12310.
        </textarea>
      </div>
    </div>
  </form>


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
    var seq = 0;

    $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    $('#bank').autocomplete({
      serviceUrl: site+'giro_masuk/cari_bank',
      autoSelectFirst:true,
      width: 'auto',
      onSelect: function (data){
        $('#bank').val(''+data.id);
        $('#namabank').val(''+data.nama);
      }
    });
    ambil_voucher();
    function hapus(){
      $.ajax({
        url: site+"voucer/hapus_bukugiro",
        type: "post",
        data: {}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        ambil_voucher();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }

    function create_giro(){
      var str = $('#rumus').val();
      var res = str.replace("/#/gi", '');
      var i;
      var seri1 = $('#seri1').val();
      var seri2 = $('#seri2').val();

        //hapus();
        if (str=="") {
          alert('Rumus Masih Kosong');
        } else if (seri1=="") {
          alert('Voucher Masih Kosong');
        } else if (seri2=="") {
          alert('Voucher Masih Kosong');
        } else if (seri2.length < seri1.length) {
          alert('Digit kurang');
        }else{

          $('#tbl_produk tbody').html("");
          var no =0;
          for (i=parseFloat(seri1);i<=parseFloat(seri2); i=i+1) {
            no++;
            vou = res+i;
            $('#tbl_produk tbody').append('<tr><td><input readonly style="text-align: center;padding: 0px;color: #dd4b39;" name="voucer['+no+']" value="'+vou+'"/></td></tr>');
          }
        }
      }

      function ambil_voucher() {
        $.ajax({
          url: site+"voucer/ambil_voucher",
          type: "post",
          data: {},
          beforeSend: function(){
            $("#loading").show();
          },
          success: function(data) {
           $("#tbl_produk tbody").html(data);
           $("#loading").hide();
         },
         error: function(jqXHR, exception)
         {
          console.log(jqXHR.responseText);
          $("#loading").hide();
        }
      });
      }

      function simpan_voucer() {
        nominal = $('#nominal').val();
        if (nominal=="") {
         showMsg('Peringatan','Nominal Masih Kosong');
       }else if ($('#detail #tgl2').val()=="") {
        showMsg('Peringatan','Tanggal Masih Kosong');
      }else if ($('#tbl_produk tbody>tr').length <=0) {
        showMsg('Peringatan','Nomor Voucer Belum Dibuat');
      }else{
        form = $('#detail form');
        inp = $(form).find('input,textarea,select');
        var post = {};
        for (var i = 0; i < inp.length; i++) {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
        $.ajax({
          url: site+"voucer/create_action",
          type: "post",
          data : post,
          beforeSend: function(){
            $("#loading").show();
          },
          success: function(data) {
           $("#loading").hide();
           if (data.trim()=="OK") {
            showMsg('Informasi','Data Voucher Berhasil Disimpan');
            show_detail(post.VoNo);
          }
        },
        error: function(jqXHR, exception){
          console.log(jqXHR.responseText);
          $("#loading").hide();
        }

      });

      }
    }

  </script>