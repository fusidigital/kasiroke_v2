    <form action="<?php echo $action; ?>" method="post">

      <input type="hidden" name="btn" value="<?php echo $button ?>" />

      <div class="box box-primary form-horizontal">

        <div class="box-body">

          <div class="col-md-6">

            <div class="col-md-6">

              <label for="char">Tanggal Terima Giro</label>

              <input required type="text" class="form-control date date2" name="GiTglTrans" id="GiTglTrans" placeholder="Tanggal terima" value="<?php echo $GiTglTrans==""?date('d/m/Y') : $GiTglTrans ?>" />

            </div>

            <div class="col-md-6">

              <label>Tanggal Jatuh Tempo<?php echo form_error('GiTglTmpo') ?></label>

              <input required type="text" class="form-control date date2" name="GiTglTmpo" id="GiTglTmpo" placeholder="Tanggal tempo" value="<?php echo $GiTglTmpo==""?date('d/m/Y') : $GiTglTmpo; ?>" />

            </div>

            <div class="col-md-6">

             <label for="char">GIRO # <?php echo form_error('GiNo') ?></label>

             <input required <?php echo $button=="Update"?"readonly":""; ?> type="text" class="form-control" name="GiNo" id="GiNo" placeholder="Giro" value="<?php echo $GiNo; ?>" />

           </div>

           

           <div class="col-md-12 form-group">

            <label for="varchar">Nama Bank</label>

            <input required type="text" class="form-control" name="GiNmBank" id="GiNmBank" placeholder="Nama Bank" value="<?php echo $GiNmBank; ?>" />

          </div>



          <div class="col-md-2 form-group">

            <label for="varchar">Nominal Rp.</label>

          </div>

          <div class="col-md-4">

            <input  type="text" class="form-control required" name="GiRp" id="totdebet" value="<?php echo $GiRp; ?>" />

            <input type="hidden"  id="nominal" value="<?php echo $GiRp; ?>" />

          </div>



          <div class="col-md-2 form-group">

            <label for="varchar">Digunakan Rp.</label>

          </div>

          <div class="col-md-4">

            <input readonly onkeyup="rupiah(this.value)" type="text" class="form-control" name="GiUsed" id="totkredit" value="<?php echo $GiUsed; ?>" />

          </div>

        </div>

        <!-- tabs -->

        <div class="nav-tabs-custom col-md-12">

          <ul class="nav nav-tabs">

            <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

            <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Pencairan Giro</a></li>

            <li><a href="#tab3" onclick="ambil_bayar_giro();" data-toggle="tab" aria-expanded="false">Penggunaan Giro</a></li>

          </ul>

          <div class="tab-content bg">

            <!-- tab info produk -->

            <div class="tab-pane active" id="tab1">

              <div class="row">

                <div class="col-md-6">

                  <label>Keterangan</label>

                  <textarea class="form-control" name="ket" id="ket"><?php echo $GiKet; ?></textarea>

                </div>

              </div>              

            </div>

            <!-- tab 1 -->



            <div class="tab-pane" id="tab2">

              <legend>Pencairan Giro</legend>

              

              <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">

                <div class="col-sm-6">

                 <button type="button" id="btn_baru_gm" class="btn btn-sm btn-default" onclick="cair_baru()" title="Pencairan Giro"><i class="fa fa-plus-circle "></i></button>

                 <button type="button" id="btn_btl_gm" class="btn btn-sm btn-default" onclick="batal_cair()" title="Batal Giro"><i class="fa fa-minus-square "></i></button>

                 <button type="button" id="btn_simpan_gm" class="btn btn-sm btn-info" disabled onclick="simpan_cairgiro()" title="Simpan Giro"><i class="fa fa-check "></i></button>

                 <button type="button" id="btn_close_gm" class="btn btn-sm btn-danger" disabled onclick="giro_close()" title="Batal"><i class="fa fa-close "></i></button>

               </div>

             </div> 



             <div class="row">

              <div class="col-md-11">

                <div class="col-md-3">

                  <label>Tanggal Cair Giro</label>

                  <input disabled type="text" class="form-control date date2" name="GiTglCair" id="GiTglCair" value="<?php echo $GiTglCair; ?>" />

                </div>

              </div>

              <div class="col-md-3">

                <label>Rekening Bank Setor</label>

                <input disabled value="<?php echo $BnANo; ?>" type="search" class="form-control" id="bank_auto"/>

                <input type="hidden" name="bank" id="bank" />

              </div>

              <div class="col-md-4">

                <label>Nama Bank</label>

                <div class="input-group">

                  <input type="search" readonly value="<?php echo $BnNm; ?>" class="form-control" name="namabank" id="namabank" />

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening/read") ?>/'+$('#bank').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>

              <div class="col-md-12">

                <i> Syarat Pencairan Giro Masuk :</i>

                <li> Tgl cair >= Tgl jatuh tempo.</li>

                <li> Sisa nominalnya = 0.</li>

                <li> Belum dicairkan.</li>

              </div>

            </div>



          </div>

          <!-- tab3 -->

          <div class="tab-pane" id="tab3">

            <legend>Penggunaan Giro <span class="text-danger" id="msg_pd"></span></legend>

            <div class="table-responsive" style="margin-top: 5px">

              <br>

              <table class="table table-bordered " id="tbl_produk">

                <thead>

                  <tr>

                    <th>Jenis</th>

                    <th>Tanggal</th>

                    <th>Pembayaran</th>

                    <th>Customer</th>

                    <th>Nama Customer Di SO</th>

                    <th>Jumlah</th>

                    <th>Link</th>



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

          <p>Akses Terakhir : <?php echo $user ?> | <?php echo $lastgl ?></p>

        </div>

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





    function init() {

      $('input.currency').change(function(event) {

        if(event.which >= 37 && event.which <= 40) return;

        $(this).val(function(index, value) {

          if (value=='') {return '0';}

          else

            return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});

        });

      });

    }



    init();

    var seq = 0;



    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({

      format: 'dd/mm/yyyy',

      autoclose: true,

      forceParse: true,

      Default: true,

      pickDate: true,

      todayHighlight: true,

    });



    $('#bank_auto').autocomplete({

      serviceUrl: site+'giro_masuk/cari_bank',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#bank_auto').val('');

        $('#bank').val(''+data.id);

        $('#namabank').val(''+data.id+' - '+data.nama);



      }

    });



    $('#GiNmBank').autocomplete({

      serviceUrl: site+'giro_masuk/cari_bank_byr',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#GiNmBank').val(''+data.id);



      }

    });





    function ambil_so(){

      GiNo = $('#GiNo').val();

      $.ajax({

        url: site+"giro_masuk/ambil_bayar_giro",

        type: "post",

        data: {'GiNo':GiNo},

        beforeSend: function(){

          $("#loading").show();

        },

        success: function(data) {

          $("#tbl_produk tbody").html(data);

          $("#loading").hide();

        },

        error: function(jqXHR, exception)

        {

          if (exception!="abort") {

            console.log(jqXHR.responseText);

          }

        }



      });

    } 



    function ambil_bayar_giro() {

      GiNo = $('#GiNo').val();



      if($("#tbl_produk tbody>tr").length==0 && $('#totkredit').val() !=='0' ){

        $.ajax({

          url: site+"giro_masuk/ambil_bayar_giro",

          type: "post",

          data: {'GiNo':GiNo},

          beforeSend: function(){

            $("#loading").show();

          },

          success: function(data) {

            $("#tbl_produk tbody").html(data);

            $("#loading").hide();

          },

          error: function(jqXHR, exception)

          {

            if (exception!="abort") {

              console.log(jqXHR.responseText);

            }

          }



        });



      }else{



      }

    }



    function cair_baru(){

      if ($("#tab2 #GiTglCair").val()=="") {

        $("#btn_baru_gm").attr("disabled", true);

        $("#btn_btl_gm").attr("disabled", false);

        $("#btn_simpan_gm").attr("disabled", false);

        $("#btn_close_gm").attr("disabled", false);

        $("#tab2 #GiTglCair").attr("disabled",false);

        $("#tab2 #bank_auto").attr("disabled",false);

      }else{

        alert("Giro Sudah Dicairkan Sebelumnya");

      }

    }



    function batal_cair(){

      if ($('#GiTglCair').val()=="") {

        alert('Giro Belum Dicairkan');

      }else{

        GiNo = $('#GiNo').val();

        $.ajax({

          url: site+"giro_masuk/batal_cair",

          type: "post",

          data: {'GiNo':GiNo},

          beforeSend: function(){

            $("#loading").show();

          },

          success: function(data) {

            $("#tbl_produk tbody").html(data);

            $("#loading").hide();

            alert("Batal Cair");

            $('#GiTglCair').val("");

            $('#bank').val("");

            $('#bank_auto').val("");

            $('#namabank').val("");

          },

          error: function(jqXHR, exception){



          }



        });

      }

    }



    function simpan_cairgiro(){

      GiNo = $('#GiNo').val();

      cair = $('#GiTglCair').val();

      tempo = $('#GiTglTmpo').val();

      bank = $('#bank').val();

      namabank = $('#namabank').val();

      used = $('#totkredit').val();



      if (cair>=tempo) {

        alert('Melebihi Tanggal Tempo');

      }else if (cair=="") {

        alert('Tanggal Cair Masih Kosong');

      }else{



        $.ajax({

          url: site+"giro_masuk/cair",

          type: "post",

          data: {'GiNo':GiNo, 'bank':bank, 'cair':cair, 'namabank':namabank, 'used':used},

          beforeSend: function(){

            $("#loading").show();

          },

          success: function(data) {

            $("#tbl_produk tbody").html(data);

            $("#loading").hide();

          },

          error: function(jqXHR, exception){

            console.log(jqXHR.responseText);

          }

        });

      }

    }



    function giro_close(){

      $("#tab2 #GiTglCair").attr("disabled",true);

      $("#tab2 #bank_auto").attr("disabled",true);



      $("#btn_baru_gm").attr("disabled", false);

      $("#btn_btl_gm").attr("disabled", true);

      $("#btn_simpan_gm").attr("disabled", true);

      $("#btn_close_gm").attr("disabled", true);

    }

  </script>