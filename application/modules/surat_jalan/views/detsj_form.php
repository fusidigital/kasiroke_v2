    <form action="<?php echo $action; ?>" method="post">
      <input type="hidden" name="btn" value="<?php echo $button ?>">
      <div class="box box-primary">
        <div class="box-body">
          <div class="row" style="margin: 0; border: none;">
            <div class="col-md-6">
              <div class="col-md-6">
                <label>Surat Jalan </label>
                <input type="hidden" name="sjprint" id="sjprint" value="<?php echo $sjprint ?>">
                <input readonly class="form-control" type="text" name="SJANo" id="SJANo" value="<?php echo $SJANo; ?>" /> 
              </div>
              <div class="col-md-12">
                <div class="col-md-6">
                  <label>Tanggal </label>
                  <input readonly class="form-control date" type="text" name="SJTgl" value="<?php echo tgl($SJTgl); ?>" /> 
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <!-- Referensi -->
              <div style="width: 100%; height: 20px;"></div>
            </div>
          </div>
          <div class="row" style="margin: 0; border: none;">
            <div class="col-md-5" style="margin-right: 100px;">
              <div class="col-md-6">
                <label>Mobil</label>
                <input class="form-control" type="text" name="SJMobil" value="<?php echo $SJMobil; ?>" /> 
              </div>
              <div class="form-group col-md-6">
                <label>Sopir</label>
                <input required class="form-control" type="text" name="SJSopir" id="SJSopir" value="<?php echo $SJSopir; ?>" /> 
              </div>
              <div class="form-group col-md-12">
                <label>Keterangan</label>
                <textarea required class="form-control " name="SJKet" id="SJKet"><?php echo $SJKet; ?></textarea>
              </div>
            </div>
            <div class="col-md-5">
             <div class="form-group">
              <label>Kepada </label>
              <input required type="text" class="form-control " name="SJKpd" id="SJKpd"  value="<?php echo $SJKpd; ?>" />
            </div>
            <div class="form-group">
              <label>Alamat</label>
              <textarea required class="form-control " name="SJAlmt" id="SJAlmt"><?php echo $SJAlmt; ?></textarea>
            </div>
          </div>
        </div>
        
        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs">
            <li><a class="active" href="#tab1" data-toggle="tab" aria-expanded="false">Produk</a></li>
          </ul>
          <div class="tab-content bg">
            <!-- tab info produk -->
            <div class="tab-pane active" id="tab1">
              <label>No.Referensi</label>
              <div class="input-group" style="width:100%">
                <div class="input-group-btn">
                  <button type="button" onclick="referensi()" class="btn btn-danger"><i class="fa fa-search"></i></button>
                </div>
                <div class="input-group-btn" style="width:20%">
                  <select class="form-control" name="ref" id="ref"> 
                    <option value="DO"> DO</option>
                    <option value="SO"> POS/SO</option>
                    <option value="PO"> PO</option>
                    <option value="PS"> PO ref. SO</option>
                  </select>
                </div>
                <input readonly type="text" class="form-control" name="noref" id="noref"/>
              </div>

              <div class="table-responsive" style="margin-top:15px;">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <th class="text-center" width="40">Action</th>
                      <th class="text-center">Jenis</th>
                      <th class="text-center">Referensi</th>
                      <th class="text-center">Kode Produk</th>
                      <th class="text-center">Nama Produk</th>
                      <th class="text-center">Merk</th>
                      <th class="text-center">Satuan</th>
                      <th class="text-center">Seri</th>
                      <th class="text-center">Qty</th>
                      <th class="text-center">Sales</th>
                      <th class="text-center">Lunas</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
    <div class="box-footer">
      <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
    </div>

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";

      $(window).keydown(function(e){
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) { 
          if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){
          	console.log($(e.target).context.localName);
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

      tampil_pd();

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

      var seq = 0;

      function referensi() {
        var ref = $('#ref').val();
        if (ref=="SO") {
         $('#modal_cari_so').modal('show');
       }else if (ref=="DO"){
         $('#modal_cari_do').modal('show');
       }else if (ref=="PO"){
         $('#modal_cari_po').modal('show');
       }else if (ref=="PS"){
         $('#modal_cari_ps').modal('show');
       }
     }

     function pilih(tr) {
      td = $(tr).find('td');
      $($(tr).find("td>.alamat")).text();
      $("#noref").val($(td[6]).text());
      $("#SJKpd").val($(td[12]).text());
      $("#SJAlmt").val($(td[13]).text());
      $("#SJKet").val($(td[9]).text());
      $("#SJSopir").val($(td[8]).text());
      tambah();
    };

    function cek_sj() {
      doano = $('#doano').val();
      $.ajax({
        url: site+"surat_jalan/cek_sj",
        type: "post",
        data: {'doano':doano}
      })
      .done(function(data){
        $("#tbl_produk tbody").html(data);
        $(".edt").hide();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }

    function pilih_do(tr) {
      td = $(tr).find('td');
      $("#noref").val($(td[5]).text().trim());
      $("#SJKpd").val($($(tr).find("td>.cus")).text());
      $("#SJAlmt").val($($(tr).find("td>.almt")).text());
      $("#SJKet").val($(td[6]).text());
      $("#SJSopir").val($(td[8]).text());
      // input tempo
      DSJRefNo = $('#noref').val();
      // validasi 1 SO
      soano = DSJRefNo.split("-");
      soano = soano[0];
      valid_so = true;
      valid_do = true;
      tbl = $("#tbl_produk tbody tr");
      for (var i = 0; i < tbl.length; i++) {
        btn = $("input[name='btn']").val();
        if (btn.trim()=="Update") {
          id = $($(tbl[i]).find("td")[3]).text();
        } else {
          id = $($(tbl[i]).find("td")[3]).text();
        }
        iddo = id.split("-");
        iddo = iddo[0].substr(0, 15);
        if (DSJRefNo.trim()==id.trim()) {
          valid_do = false;
          showMsg("Peringatan","DO "+id.trim()+" sudah ditambahkan dalam SJ ini");
          break;
        }

        if (soano!=iddo) {
          valid_so = false;
          showMsg("Peringatan","Surat jalan Harus dalam 1 SO");
          break;
        }
      }
      

      if (valid_so && valid_do) {
        $.ajax({
          url: site+"surat_jalan/pilih_do",
          type: "post",
          data: {'DSJRefNo':DSJRefNo}
        })
        .done(function (data){
         if (data.trim()=="sama") {
          showMsg("Peringatan","Data DO Sudah Ditarik Surat Jalanya Semua");
        }else{
         $("#tbl_produk tbody").append(data);
         urut_seq();
       }
     })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }

    function pilih_ps(tr) {
      td = $(tr).find('td');
      $("#noref").val($(td[4]).text());
      $("#SJKpd").val($(td[10]).text());
      $("#SJAlmt").val($(td[11]).text());
      $("#SJKet").val($(td[12]).text());

      cek_ref = $($('#tbl_produk').find("td")[2]).text();
      if (cek_ref.trim() != $(td[4]).text().trim()) {
            // input tempo
            DSJRefNo = $('#noref').val().trim();
            $.ajax({
              url: site+"surat_jalan/pilih_ps",
              type: "post",
              data: {'DSJRefNo':DSJRefNo}
            })
            .done(function (data){
             $("#tbl_produk tbody tr").remove();
             $("#tbl_produk tbody").append(data);
             seq = $("#tbl_produk tbody>tr").length;
           })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+ textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          }else{
            alert("PO ref SO " +$(td[4]).text().trim()+ " Sudah Di Input");
          }
        };


        function urut_seq() {
          tr = $("#tbl_produk tbody tr");
          for (var i = 0; i < tr.length; i++) {
            nmr = i+1;
            td = $(tr[i]).find("td");
            $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
            $(tr[i]).find("input.inrefno").attr("name","refno["+nmr+"]");
            $(tr[i]).find("input.inrefseq").attr("name","refseq["+nmr+"]");
            $(tr[i]).find("input.inqty").attr("name","qty["+nmr+"]");
            $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]");
            $(tr[i]).find("input.injns").attr("name","jns["+nmr+"]");
          }
        }

        function hapus_pd(a){
          refno = $($(a).closest('tr').find("td")[2]).text();
          pdno = $($(a).closest('tr').find("td")[3]).text();
          pdnm = $($(a).closest('tr').find("td")[4]).text();
          id = refno+"&"+pdno;

          $('#modalHapusdetail #hps_pd').text('('+refno+') '+pdno+' - '+pdnm);
          $('#modalHapusdetail').modal('show');
          $('#modalHapusdetail #btnhapus').val(id);
        }

        function hapus_pd_ref(a){
          refno = $($(a).closest('tr').find("td")[3]).text();
          id = refno+'&all';

          $('#modalHapusdetail #hps_pd').text(''+refno+'');
          $('#modalHapusdetail').modal('show');
          $('#modalHapusdetail #btnhapus').val(id);
        }

        function hapus_pd_y(id){
          if (<?php echo cek_akses('sjdelpd')?"1":"0"; ?>==0) {
            showMsg("Peringatan","Anda Tidak Punya Akses");
          }else{
            id = id.split("&");
            tbl = $("#tbl_produk tbody tr");

            for (var i = 0; i < tbl.length; i++) {
              ref = $($(tbl[i]).find("td")[3]).text();
              prd = $($(tbl[i]).find("td")[4]).text();
              if (id[1].trim()!="all") {
                if (id[0].trim()==ref.trim() && prd.trim()==id[1].trim()) {
                  $(tbl[i]).remove();
                  break;
                }
              } else {
                if (id[0].trim()==ref.trim()) {
                  $(tbl[i]).remove();
                }
              }
            }
            $("#modalHapusdetail").modal("hide");
            urut_seq();
          }
        }

        function tampil_pd() {
          SJANo = $('#SJANo').val();
          $.ajax({
            url: site+"surat_jalan/get_produk",
            type: "post",
            data: {'SJANo':SJANo}
          })
          .done(function(data){
            $("#tbl_produk tbody").html(data);
            $(".edt").hide();
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }

        function reset_pd() {
          $('#produk').val('');
          $('#qty').val('1');
          $('#seri').val('');
          $('#namaproduk').val('');
          $('#merk').val('');
          $('#satuan').val('');
          tampil_pd();
        }

      </script>