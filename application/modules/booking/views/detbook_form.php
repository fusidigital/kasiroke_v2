    <form action="<?php echo $action; ?>" method="post" class="form-horizontal">
      <input type="hidden" name="btn" value="<?php echo $button ?>">
      <div class="box box-primary">
        <div class="box-body">
          <div class="row" style="margin: 0">
            <div class="col-sm-6">
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">#Booking</label>
                <div class="col-sm-10">
                  <input required readonly type="text" class="form-control input-sm" name="BoANo" id="BoANo" value="<?php echo $BoANo; ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Tanggal</label>
                <div class="col-sm-3">
                  <input required type="text" class="form-control input-sm date" name="BoTgl" id="BoTgl" value="<?php echo $BoTgl==''?date('d/m/Y'):$BoTgl; ?>" />
                </div>
                <label class="col-sm-3 control-label text-left">Tanggal Expired</label>
                <div class="col-sm-4">
                  <input required type="text" class="form-control input-sm date" name="BoTglExp" id="BoTglExp" value="<?php echo $BoTglExp==''?date('d/m/Y'):$BoTglExp; ?>" />
                </div>
              </div>
            </div>          
            <div class="col-sm-6">
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Keterangan</label>
                <div class="col-sm-10">
                  <textarea class="form-control input-sm" name="BoKet" rows="3" id="BoKet"><?php echo $BoKet; ?></textarea>
                  <span class="label label-warning"><?php echo $BoStsExp; ?></span>
                </div>
              </div>
            </div>
          </div>

          <div class="nav-tabs-custom no-margin">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Produk</a></li>
            </ul>
            <div class="tab-content bg">
              <div class="tab-pane active" id="tab1">
                <div class="form-horizontal" style="margin: -15px;
                padding: 15px;
                background-color: #eeeeee;
                margin-bottom: 0;
                box-shadow: 0px 5px 10px -7px black;
                border-radius: 9px 9px 0 0;">
                <div class="form-group no-margin">
                  <label class="col-sm-1 control-label text-left">Referensi SO</label>
                  <div class="form-group no-margin">
                    <div class="input-group">
                      <input type="search" <?= $button=="Update"?"readonly":"" ?> class="form-control input-sm" name="so" id="so" placeholder="Ketik Nomor SO" value="<?= $SOANo ?>"/>
                      <div class="input-group-btn" style="width: 50px">
                        <input type="text" name="sotipe" class="form-control input-sm" readonly id="sotipe" value="<?= $SOTipe ?>">
                      </div>
                      <div class="input-group-btn" style="width: 100px">
                        <input type="text" name="sotgl" class="form-control input-sm" readonly id="sotgl" value="<?= $SOTgl ?>">
                      </div>
                      <div class="input-group-btn" style="width: 300px">
                        <input type="text" name="csnm" class="form-control input-sm" readonly id="csnm" value="<?= $SOCsNm ?>">
                      </div>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#so').val().replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="panel-action" style="
              width: 40px;
              display: block;
              background: #eee;
              padding: 4px;
              float: left;
              border-radius: 10px;
              box-shadow: 0px 6px 10px -7px black;
              margin-top: 15px;">
              <button type="button" id="btn_dnew" onclick="new_detail()" class="btn btn-default btn-block btn-sm" title="Tambah Baru"><i class="fa fa-plus-circle"></i></button>
              <button type="button" disabled="" id="btn_dsave" onclick="simpan_detail()" class="btn btn-success btn-block btn-sm" title="Simpan"><i class="fa fa-check"></i></button>
            </div>
            <div class="panel-input" style="float: left; width: calc(100% - 40px);">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="inseq" id="inseq" value="0">
            <input type="hidden" name="inqty_lama" id="inqty_lama" value="0">
            <input type="hidden" name="inlepas_lama" id="inlepas_lama" value="0">
            <div class="form-group" style="margin-top: 20px">
              <div class="input-group">
                <span class="input-group-addon"><b>Produk :</b></span>
                <input type="text" readonly class="form-control input-sm" name="produk" id="produk" placeholder="Ketik Barcode/Nama Min 2 digit"/>
                <div class="input-group-btn" style="width: 550px;">
                  <input type="text" readonly class="form-control input-sm" name="namaproduk" id="namaproduk" />
                </div>
                <div class="input-group-btn" style="width: 200px;">
                  <input type="text" readonly class="form-control input-sm" name="merk" id="merk" />
                </div>
                <div class="input-group-btn" style="width: 100px;">
                  <input type="text" readonly class="form-control input-sm" name="satuan" id="satuan" />
                </div>
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>

              <div class="form-group">  
                <div class="input-group">  
                    <span class="input-group-addon"><b>Seri :</b></span>
                    <input type="text" readonly class="form-control input-sm capital" name="pdseri" id="pdseri"/>
                    <span class="input-group-addon"><b>Booking :</b></span>
                    <input readonly placeholder="Qty" min="1" type="number" class="form-control input-sm" name="DBoQty" id="DBoQty"  value="" />
                    <span class="input-group-addon"><b>Sudah Lepas Booking :</b></span>
                    <input readonly placeholder="Lepas" type="number" class="form-control input-sm" name="lepas" id="lepas"  value="0" />
                </div>
              </div>
              </div>

              <div class="table-responsive" style="margin-top: 5px">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center">Hapus</th>
                      <th class="text-center">Kode Produk</th>
                      <th>Nama Produk</th>
                      <th>Merk</th>
                      <th>Satuan</th>
                      <th>Seri</th>
                      <th class="text-center">Booking</th>
                      <th class="text-center">Sudah Lepas</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- end tab -->
          </div>
        </div>
      </div>
      <div class="box-footer">
        <i>Akses Terakhir : <b><?php echo $user; ?></b> Pada <b><?php echo last_tgl($BoLsUpd); ?></b></i></div>
    </form>
    <input type="hidden" id="curmax" />

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";
      var ket ="i";
      var seq = 0;
      $(document).ready(function() {
        uppercase();
        $(window).keydown(function(event){
          if(event.keyCode == 13) {
            event.preventDefault();
            return false;
          }
        });
        jQuery('input.capital').keyup(function() {
          $(this).val($(this).val().toUpperCase());
        });
        $("input.date").datepicker({
          format: 'dd/mm/yyyy',
          autoclose: true,
          forceParse: true,
          Default: true,
          pickDate: true,
          todayHighlight: true,
        });
        $('textarea').keydown(function(event){
          if (event.keyCode == 13) {
            event.preventDefault();
            var s = $(this).val();
            $(this).val(s+"\n");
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
        <?php if ($button=="Update"): ?>
          tampil_pd();
        <?php endif ?>
      });

      function get_maxseq() {
        tr = $("#tbl_produk tbody tr");
        max = 0;
        for (var i = 0; i < tr.length; i++) {
          seq = parseFloat($(tr[i]).find(".seq").val());
          if (seq>max) {
            max = seq;
          }
        }
        return max;
      }

      function valid(paren) {
        input = $(paren).find("input.required");
        $(input).closest("div").find(".msg").removeClass("text-danger");
        $(input).closest("div").find(".msg").text("");
        is_valid = true;
        for (var i = 0; i < input.length; i++) {
          if ($(input[i]).val()=='') {
            $(input[i]).closest("div").find(".msg").text("wajib diisi");
            $(input[i]).closest("div").find(".msg").addClass("text-danger");
            is_valid = false;
          }
          if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
            if (parseFloat($(input[i]).val())<=0) {
              $(input[i]).closest("div").find(".msg").text("Harus lebih besar dari 0");
              $(input[i]).closest("div").find(".msg").addClass("text-danger");
              is_valid = false;
            }
          }
        } 
        return is_valid;
      }

      $('#produk').autocomplete({
        serviceUrl: site+'booking/cari',
        autoSelectFirst:true,
        width: '1030px',
        onSelect: function (data){
          $('#produk').val(''+data.id);
          $('#namaproduk').val(''+data.nama);
          $('#satuan').val(''+data.satuan);
          $('#merk').val(''+data.merk);
          $('#pdfml').val(''+data.fml);
          $("#qty").focus();
        }
      });
      $('#so').autocomplete({
        serviceUrl: site+'booking/so',
        autoSelectFirst:true,
        width: '1057px',
        onSelect: function (data){
          $('#so').val(data.id);
          $('#sotipe').val(data.sotipe);
          $('#csnm').val(data.csnm);
          $('#sotgl').val(data.sotgl);
          $("#simpan_detail").show();
          ambil_so(''+data.id); 
        }
      });
      function ambil_so(soano) {
        $.ajax({
          url: site+"booking/ambil_so",
          type: "post",
          data: {'soano':soano}
        })
        .done(function(data){
          if (data.trim()=="") {
            showMsg('Peringatan','Produk di SO tersebut sudah dibooking/dikirim semua');
          }
          $("#tbl_produk tbody").html(data);
          urut_seq();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function new_detail() {
        if (<?= cek_akses('bstso')?"false":"true" ?>) {
          if ($('#so').val().trim()=="") {
            showMsg('Peringatan','Anda tidak punya akses booking tanpa referensi SO');
            return false;
          }
        }

        ket = "i";
        reset_pd();
        $("#btn_dnew").attr("disabled", true);
        $("#btn_dedit").attr("disabled", true);
        $("#btn_ddelete").attr("disabled", true);
        $("#btn_dsave").attr("disabled", false);
        $("#btn_dclose").attr("disabled", false);
      }

      function edit_detail() {
        ket = "u";
        PdANo = $('#produk').val();
        if (PdANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          $("#produk").removeAttr("readonly");
          $("#DBoQty").removeAttr("readonly");
          $("#pdseri").removeAttr("readonly");
          $("#namaproduk").removeAttr("readonly");
          $("#merk").removeAttr("readonly");
          $("#satuan").removeAttr("readonly");
          $("#btn_dnew").attr("disabled", true);
          $("#btn_dedit").attr("disabled", true);
          $("#btn_ddelete").attr("disabled", true);
          $("#btn_dsave").attr("disabled", false);
          $("#btn_dclose").attr("disabled", false);
        }
      }
      function delete_detail(a){
        PdANo = $($(a).closest('tr').find("td")[2]).text();;
        if (PdANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          swal({
            title: "Konfirmasi Hapus Produk",
            text: "Yakin hapus Produk "+PdANo+" ini?",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete) => {
            if (willDelete) {
              $(a).closest('tr').remove();
              reset_pd();
              urut_seq();
              ket ="i";
              swal("Produk "+PdANo+" berhasil dihapus.", {
                icon: "success",
              });
            } 
            reset_pd();
          });
        }
      }
      function simpan_detail() {
        if($('#namaproduk').val()=="") {
          showMsg("Peringatan", "Produk Belum Dipilih")
        } else {
          tambah()
        }
      }

      function batal_detail(){
        reset_pd();
        $("#btn_dnew").attr("disabled", false);
        $("#btn_dedit").attr("disabled", false);
        $("#btn_ddelete").attr("disabled", false);
        $("#btn_dsave").attr("disabled", true);
        $("#btn_dclose").attr("disabled", true);

        $("#produk").prop("readonly", true);
        $("#DBoQty").prop("readonly", true);
        $("#pdseri").prop("readonly", true);
        $("#lepas").prop("readonly", true);
        $("#namaproduk").prop("readonly", true);
        $("#merk").prop("readonly", true);
        $("#satuan").prop("readonly", true);
      }
      function reset_pd() {
        $('#produk').val('');
        $('#DBoQty').val('0');
        $('#pdseri').val('');
        $('#namaproduk').val('');
        $('#merk').val('');
        $('#satuan').val('');
        $('#lepas').val('0');
        $("#produk").removeAttr("readonly");
        $("#DBoQty").removeAttr("readonly");
        $("#pdseri").removeAttr("readonly");
        $("#lepas").removeAttr("readonly");
        $('#DBoQty').attr("max", 999)
        $('#curmax').val(999)
      }

      function tambah() {
        seq = get_maxseq();
        seq++;
        PdANo = $('#produk').val();
        PdNm = $('#namaproduk').val();
        MrNm = $('#merk').val();
        PdSat = $('#satuan').val();
        pdseri = $('#pdseri').val();
        DBoQty = parseFloat($('#DBoQty').val());
        lepas = ($('#lepas').val());
        PdFml = $('#pdfml').val();
        inseq = $("#inseq").val();
        inqty_lama = $("#inqty_lama").val();
        if (DBoQty=="" || lepas=="" || DBoQty=="0") {
          showMsg("Peringatan","Silahkan Isi Qty Dahulu");
        }else if(parseFloat(lepas) > parseFloat(DBoQty)){
          showMsg("Peringatan","Qty Lepas Tidak Boleh Lebih Dari Qty BOOKING");
        }else{
          if (PdFml=="Y") {
            $.ajax({
              url: site+"booking/get_formula",
              type: "post",
              data: {'id':PdANo,'seq':seq, 'inseq':inseq, 'qty':DBoQty}
            })
            .done(function (data){
              $("#tbl_produk tbody").append(data);
              urut_seq();
              reset_pd();
              batal_detail();
              seq = $("#tbl_produk tbody tr").length;
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+ textStatus, errorThrown);
              console.log(jqXHR);
            });
          } else {
            tdo = '<tr onclick="read_detail($(this),'+seq+')">';
            td =  '<td class="text-center">'+seq+'</td>'+
            '<td class="text-center">'+
            '<a href="javascript:void(0);" title="Hapus Produk" '+
            'onclick="delete_detail($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
            '<td class="text-center">'+PdANo+'</td>'+
            '<td>'+PdNm+'</td>'+
            '<td>'+MrNm+'</td>'+
            '<td>'+PdSat+'</td>'+
            '<td>'+pdseri+'</td>'+
            '<td class="text-center">'+DBoQty+'</td>'+
            '<td class="text-center">'+
            '<span class="lepas">'+lepas+'</span>'+
            '<input type="hidden" class="seq" name="seq['+seq+']" value="'+seq+'">'+
            '<input type="hidden" class="inPdANo" name="inPdANo['+seq+']" value="'+PdANo+'">'+
            '<input type="hidden" class="inpdseri" name="inpdseri['+seq+']" value="'+pdseri+'">'+
            '<input type="hidden" class="inDBoQty" name="inDBoQty['+seq+']" value="'+DBoQty+'">'+
            '<input type="hidden" class="inlepas" name="inlepas['+seq+']" value="'+lepas+'">'+
            '<input type="hidden" class="inqty_lama" name="inqty_lama['+seq+']" value="'+inqty_lama+'">'+
            '<input type="hidden" class="inlepas_lama" name="inlepas_lama['+seq+']" value="'+inlepas_lama+'">'+
            '</td>';
            tdc = '</tr>';
            if (ket=="i") {
              $("#tdetail #tbl_produk tbody").append(tdo+td+tdc);
            } else if (ket=="u") {
              tr = $("#tdetail #tbl_produk tbody tr.info");
              $(tr).html(td);
              ket ="i";
            }
            urut_seq();
            reset_pd();
            batal_detail();
          }
        }
      }

      function urut_seq() {
        tr = $("#tbl_produk tbody tr");
        for (var i = 0; i < tr.length; i++) {
          nmr = i+1;
          td = $(tr[i]).find("td");
          $(tr[i]).attr("onclick","read_detail($(this),"+nmr+")");
          $(td[0]).html(nmr);
          $(tr[i]).find("input.seq").attr("name","seq["+nmr+"]");
          $(tr[i]).find("input.inPdANo").attr("name","inPdANo["+nmr+"]");
          $(tr[i]).find("input.inpdseri").attr("name","inpdseri["+nmr+"]");
          $(tr[i]).find("input.inDBoQty").attr("name","inDBoQty["+nmr+"]");
          $(tr[i]).find("input.inlepas").attr("name","inlepas["+nmr+"]");
          $(tr[i]).find("input.inqty_lama").attr("name","inqty_lama["+nmr+"]");
          $(tr[i]).find("input.inlepas_lama").attr("name","inlepas_lama["+nmr+"]");
        }
      }

      function read_detail(a){
        ket = "u";
        tr = $(a).closest('tr');
        $('tbody>tr').removeClass("info");
        $(tr).addClass("info");
        pdano = $($(tr).find("td")[2]).text();
        pdnm  = $($(tr).find("td")[3]).text();
        pdmr  = $($(tr).find("td")[4]).text();
        pdst = $($(tr).find("td")[5]).text();
        qty   = $($(tr).find("td")[7]).text();
        pdsr = $($(tr).find("td")[6]).text();
        lepas = $($(tr).find(".lepas")).text();
        $('#DBoQty').attr("max", qty)
        $('#curmax').val(qty)

        $("#produk").val(pdano);
        $("#namaproduk").val(pdnm);
        $("#merk").val(pdmr);
        $("#satuan").val(pdst);
        $("#pdseri").val(pdsr);
        $("#DBoQty").val(qty);
        $("#inqty_lama").val(qty);
        $("#lepas").val(lepas);
        $("#DBoQty").removeAttr("readonly");
        $("#pdseri").removeAttr("readonly");
        $("#lepas").removeAttr("readonly");
        $("#btn_dnew").attr("disabled", false);
        $("#btn_dsave").attr("disabled", false);
      }

      function tampil_pd() {
        BoANo = $('#BoANo').val();
        $.ajax({
          url: site+"booking/get_produk",
          type: "post",
          data: {'BoANo':BoANo}
        })
        .done(function(data){
          $("#tbl_produk tbody").html(data);
          $(".edt").hide();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }
    </script>
