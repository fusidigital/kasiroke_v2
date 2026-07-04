  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
   <div class="box-body">
    <div class="form-group">
      <label>ID Cetakan Label :</label>
      <input type="text" class="form-control" readonly placeholder="OTOMATIS" name="id" id="id" value="<?php echo $id; ?>" />
    </div>
    <div class="col-md-2">
      <div class="form-group">
        <label>Tipe Print Label :</label>
        <div class="radio">
          <label>
            <input type="radio" name="versi" value="Print Label Versi 1 (Semula)" checked>
            Print Label Versi 1 (Semula)
          </label>
          <label>
            <input type="radio" name="versi" value="Print Label Versi 2">
            Print Label Versi 2
          </label>
          <label>
            <input type="radio" name="versi" value="Print Label Versi HS" disabled>
            Print Label Versi HS
          </label>
          <label>
            <input type="radio" name="versi" value="Print Label Versi BMJ" disabled>
            Print Label Versi BMJ
          </label>
        </div>
      </div>
      <div class="box-footer"></div>
    </div>

    <div class="col-md-2" id="pilih_label_1" >
      <div class="form-group">
        <label>Tipe Print Label</label>
        <div class="radio">
<!--           <label>
            <input type="radio" name="label" value="Label Kecil / Barcode" checked>
            Label Kecil / Barcode
          </label>
          <label>
            <input type="radio" name="label" value="Label Besar" >
            Label Besar
          </label><br> -->
          <label>
            <input type="radio" name="label" value="qr kecil" >
            Label Kecil QR Code
          </label>
          <label>
            <input type="radio" name="label" value="qr besar" >
            Label Besar QR Code
          </label>
          <label>
            <input type="radio" name="label" value="qr kecil qhomeliving" >
            Label Kecil QR Code (Qhomeliving)
          </label>
        </div>
      </div>
    </div>
    <div class="col-md-2" id="pilih_label_2" style="display: none;">
      <div class="form-group">
        <label>Tipe Print Label</label>
        <div class="radio">
          <label>
            <input type="radio" name="label" value="Label BJ Home">
            Label BJ Home
          </label>
        </div>
        <div class="radio">
          <label>
            <input type="radio" name="label" value="Label Qhomemart">
            Label Qhomemart
          </label>
        </div>
        <div class="radio">
          <label>
            <input type="radio" name="label" value="Label Qhomeliving">
            Label Qhomeliving
          </label>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="form-group">
        <label>Setting Print Harga</label>
        <div class="checkbox">
          <label>
            <input type="checkbox" name="print_harga" value="Y" checked>
            Print Harga
          </label>
        </div>
        <div class="panel panel-default">
          <div class="panel-body">
            <div class="radio" style="margin: 0;">
              <label>
                <input type="radio" name="jenis_harga" value="Harga Saat Ini" checked>
                Harga Saat Ini
              </label>
              <label>
                <input type="radio" name="jenis_harga" value="Harga Promosi Saat Ini" >
                Harga Promosi Saat Ini
              </label>
              <label>
                <input type="radio" disabled name="jenis_harga" value="Harga Promosi di Tanggal" >
                Harga Promosi di Tanggal
                <div class="input-group">
                  <input type="text" disabled class="date form-control input-sm" name="tgl_promosi">
                  <div class="input-group-btn">
                    <button class="btn btn-default btn-sm"><i class="fa fa-calendar"></i></button>
                  </div>
                </div>
                <label style="padding-left: 0;">
                  <input type="checkbox" disabled name="harga_member" value="Y" >
                  Harga Member
                </label>
              </label>
              <label>
                <input type="radio" name="jenis_harga" value="Harga Pricelist" >
                Harga Pricelist
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-5">
      <div class="form-group">
        <label>Sumber Data Print :</label>
        <div class="input-group" style="width: 100%">
          <span class="input-group-addon" style="width: 95px; text-align: left;">
            <input type="radio" name="merk_pd" value="Merk" checked> Merk
          </span>
          <input type="hidden" name="mrano" id="mrano">
          <input type="text" name="merk" id="merk" class="form-control input-sm">
        </div>
      </div>
      <div class="form-group">
        <div class="input-group" style="width: 100%">
          <span class="input-group-addon" style="width: 95px; text-align: left;">
            <input type="radio" name="merk_pd" value="Produk"> Produk
          </span>
          <input type="hidden" name="pdano" id="pdano">
          <input type="text" name="pdnm" id="pdnm" class="form-control input-sm">
        </div>
      </div>
      <div class="form-group">
        <div class="input-group" style="width: 100%">
          <span class="input-group-addon" style="width: 95px; text-align: left;">
            <input type="radio" name="merk_pd" value="Rencana Set Harga"> Renc.Set Hrg
          </span>
          <input type="hidden" name="shano" id="shano">
          <input type="text" name="shket" id="shket" class="form-control input-sm">
        </div>
      </div>
      <div class="form-group" style="margin-left: 95px;">
        <div class="checkbox" >
          <label>
            <input type="checkbox" name="hapus_daftar" value="Y"> Hapus Daftar Produk Sebelumnya
          </label>
          <button type="button" class="btn btn-sm btn-default pull-right" onclick="tambah_produk()"><i class="fa fa-plus"></i> Tambah Produk</button>
        </div>
        <div class="alert alert-info" id="info-promo" style="margin-top: 20px; margin-bottom: 0; padding: 10px; display: none;">
        </div>
      </div>
      <div class="form-inline text-right" style="margin-top: 24px;">
        <div class="form-group">
          <label>Jumlah Print :</label>
          <input type="number" name="jml_print" class="input-sm form-control" value="1">
          <button type="button" id="btncetak" class="btn btn-sm btn-primary">Cetak Barcode</button>
        </div>
      </div>
    </div>
    <div class="row" style="margin: 0;">
      <div class="col-sm-12">
        <div class="table-responsive" >
          <table class="table table-bordered" id="table_print">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Barcode</th>
                <th class="text-center">Deskripsi</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Harga JK</th>
                <th class="text-center">Pricelist</th>
                <th class="text-center" style="background: #337ab7;color:#fff">Harga Label</th>
                <th class="text-center">Kode Alternatif</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      $('#merk').autocomplete({
        serviceUrl: site+'autocomplete/cari_merk',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#mrano').val(data.id);
          $('#merk').val(data.id+' - '+data.nama);
          cekpromo();
        }
      });

      $('#pdnm').autocomplete({
        serviceUrl: site+'autocomplete/cari_produk',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#pdano').val(data.id);
          $('#pdnm').val(data.id+' - '+data.nama);
          cekpromo();
        }
      });

      $('#shket').autocomplete({
        serviceUrl: site+'autocomplete/cari_sethrg',
        autoSelectFirst:true,
        onSelect: function (data){
          $('#shano').val(data.id);
          $('#shket').val(data.value);
          cekpromo();
        }
      });

      $("input.date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        forceParse: true,
        Default: true,
        pickDate: true,
        todayHighlight: true,
      });

      $("input[name=versi]").click(function() {
        if ($("input[name=versi]:checked").val()=="Print Label Versi 1 (Semula)") {
          $("input[name=label][value='Label Kecil / Barcode']").prop("checked",true);
          $("#pilih_label_1").show();
          $("#pilih_label_2").hide();
        } else {
          $("input[name=label][value='Label BJ Home']").prop("checked",true);
          $("#pilih_label_1").hide();
          $("#pilih_label_2").show();
        }
      });

      $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

      $('#pdnm, #merk').focus(function() {
        $(this).select();
      });

      $("input[name=jenis_harga]").click(function() {
        cekpromo();
      });

      function getproduk() {
        id = $("#id").val();
        $.ajax({
          url: site+"barcode/getproduk",
          type: "post",
          data: {'id':id}
        })
        .done(function (data){
          $("#table_print tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function cekpromo(){
        PdANo = $("#pdano").val();
        member = "C";
        jenis_harga = $("input[name=jenis_harga]:checked").val();
        SOTgl = "<?php echo date('d/m/Y') ?>";
        $("#info-promo").hide();
        if ((jenis_harga=="Harga Promosi Saat Ini" || jenis_harga=="Harga Promosi di Tanggal") && PdANo!='') {
          $.ajax({
            url: site+"produk/cekpromo_so/",
            type: "post",
            data: { 'SOTgl':SOTgl, 'PdANo':PdANo, 'member':member},
          })
          .done(function(data){
            var row = JSON.parse(data);
            if (row.ket!= "") {
              $("#info-promo").show();
              $("#info-promo").html("<i class='fa fa-info'></i> "+row.ket+
                "<br>Periode Promo : "+row.tgl1+" s.d "+row.tgl2);
            }
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
          });
        }
      }

      function tambah_produk() {
        merk_pd = $("input[name='merk_pd']:checked").val();
        jenis_harga = $("input[name='jenis_harga']:checked").val();
        pdano = $("#pdano").val();
        mrano = $("#mrano").val();
        shano = $("#shano").val();
        $.ajax({
          url: site+"barcode/addproduk",
          type: "post",
          data: {'pdano':pdano,'merk_pd':merk_pd,'jenis_harga':jenis_harga,'mrano':mrano,'shano':shano}
        })
        .done(function (data){
          if ($("input[name=hapus_daftar]").is(":checked")) {
            $("#table_print tbody").html(data);
          } else {
            $("#table_print tbody").append(data);
          }
          urut_seq();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function urut_seq() {
        tr = $("#table_print tbody tr");
        inPdANo = $(".inPdANo");
        inPdHrg = $(".inPdHrg");
        inTgl1 = $(".inTgl1");
        inTgl2 = $(".inTgl2");
        for (var i = 0; i < tr.length; i++) {
          td = $(tr[i]).find("td");
          $(td[0]).text(i+1);
          $(inPdANo[i]).attr("name","inPdANo["+(i+1)+"]");
          $(inPdHrg[i]).attr("name","inPdHrg["+(i+1)+"]");
          $(inTgl1[i]).attr("name","inTgl1["+(i+1)+"]");
          $(inTgl2[i]).attr("name","inTgl2["+(i+1)+"]");
        }
      }

      $("#btncetak").click(function() {
        id = $("#id").val();
        merk_pd = $("input[name='merk_pd']:checked").val();
        jenis_harga = $("input[name='jenis_harga']:checked").val();
        harga_member = $("input[name='harga_member']:checked").val();
        harga_member = (harga_member=="Y"?"Y":"N");
        print_harga = $("input[name='print_harga']:checked").val();
        print_harga = (print_harga=="Y"?"Y":"N");
        label = $("input[name='label']:checked").val();
        versi = $("input[name='versi']:checked").val();
        tgl_promosi = $("input[name='tgl_promosi']").val();
        jml_print = $("input[name='jml_print']").val();
        pdano = $("#pdano").val();
        mrano = $("#mrano").val();

        inp = $('input,textarea,select');
        var dtpost = {};
        for (var i = 0; i < inp.length; i++) {
          if($(inp[i]).attr('type')!="radio" && $(inp[i]).attr('type')!="checkbox") {
            dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
          } else if($(inp[i]).attr('type')=="radio" || $(inp[i]).attr('type')=="checkbox") {
            if ($(inp[i]).is(":checked")) {
              dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
            }
          } else {
            dtpost[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked")?$(inp[i]).val():"");
          }
        }
        console.log(dtpost);
        $.ajax({
          url: site+"barcode/cetak",
          type: "post",
          data: dtpost,
          beforeSend: function() {
            $("#loading").show();
          }
        })
        .done(function (data){
          $("#loading").hide();
          ex = data.split("|");
          if (ex[0].trim()=="OK") {
            cetak(site+"barcode/cetak_barcode/"+ex[1].trim());
          } else {
            showMsg("Peringatan",data);
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      });
    </script>