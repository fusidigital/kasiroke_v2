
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
          <input type="radio" name="versi" value="Print Label Versi 1 (Semula)" <?php echo $versi=="Print Label Versi 1 (Semula)"?"checked":""; ?> disabled>
          Print Label Versi 1 (Semula)
        </label>
        <label>
          <input type="radio" name="versi" value="Print Label Versi 2" <?php echo $versi=="Print Label Versi 2"?"checked":""; ?> disabled>
          Print Label Versi 2
        </label>
        <label>
          <input type="radio" name="versi" value="Print Label Versi HS" <?php echo $versi=="Print Label Versi HS"?"checked":""; ?> disabled>
          Print Label Versi HS
        </label>
        <label>
          <input type="radio" name="versi" value="Print Label Versi BMJ" <?php echo $versi=="Print Label Versi BMJ"?"checked":""; ?> disabled>
          Print Label Versi BMJ
        </label>
      </div>
    </div>
    <div class="box-footer"></div>
  </div>
  <div class="col-md-2" id="pilih_label_1">
    <div class="form-group">
      <label>Tipe Print Label</label>
      <div class="radio">
        <label>
          <input type="radio" name="label" value="Label Kecil / Barcode" <?php echo $label=="Label Kecil / Barcode"?"checked":"" ?> disabled>
          Label Kecil / Barcode
        </label>
        <label>
          <input type="radio" name="label" value="Label Besar" <?php echo $label=="Label Besar"?"checked":"" ?> disabled>
          Label Besar
        </label>
        <label>
          <input type="radio" name="label" value="qr kecil" <?php echo $label=="qr kecil"?"checked":"" ?> disabled>
          Label Kecil QR Code
        </label>
        <label>
          <input type="radio" name="label" value="qr besar" <?php echo $label=="qr besar"?"checked":"" ?> disabled>
          Label Besar QR Code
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
    </div>
  </div>
  <div class="col-md-3">
    <div class="form-group">
      <label>Setting Print Harga</label>
      <div class="checkbox">
        <label>
          <input type="checkbox" name="print_harga" value="Y" <?php echo $print_harga=="Y"?"checked":"" ?> disabled>
          Print Harga
        </label>
      </div>
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="radio" style="margin: 0;">
            <label>
              <input type="radio" name="jenis_harga" value="Harga Saat Ini" <?php echo $jenis_harga=="Harga Saat Ini"?"checked":"" ?> disabled>
              Harga Saat Ini
            </label>
            <label>
              <input type="radio" name="jenis_harga" value="Harga Promosi Saat Ini" <?php echo $jenis_harga=="Harga Promosi Saat Ini"?"checked":"" ?>>
              Harga Promosi Saat Ini
            </label>
            <label>
              <input type="radio" disabled name="jenis_harga" value="Harga Promosi di Tanggal" <?php echo $jenis_harga=="Harga Promosi di Tanggal"?"checked":"" ?> >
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
              <input type="radio" name="jenis_harga" value="Harga Pricelist" <?php echo $jenis_harga=="Harga Pricelist"?"checked":"" ?> disabled>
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
          <input type="radio" name="merk_pd" value="Merk" <?php echo $merk_pd=="Merk"?"checked":"" ?> disabled> Merk
        </span>
        <input type="hidden" name="mrano" id="mrano" value="<?php echo $mrano ?>">
        <input type="text" name="merk" id="merk" class="form-control input-sm" value="<?php echo $merk ?>" disabled>
      </div>
    </div>
    <div class="form-group">
      <div class="input-group" style="width: 100%">
        <span class="input-group-addon" style="width: 95px; text-align: left;">
          <input type="radio" name="merk_pd" value="Produk" <?php echo $merk_pd=="Produk"?"checked":"" ?> disabled> Produk
        </span>
        <input type="hidden" name="pdano" id="pdano" value="<?php echo $pdano ?>">
        <input type="text" name="pdnm" id="pdnm" class="form-control input-sm" value="<?php echo $pdnm; ?>" disabled>
      </div>
    </div>
    <div class="form-group" style="margin-left: 95px;">
      <div class="checkbox" >
        <label>
          <input type="checkbox" name="hapus_daftar" value="Y" disabled> Hapus Daftar Produk Sebelumnya
        </label>
        <button type="button" disabled class="btn btn-sm btn-default pull-right" onclick="tambah_produk()"><i class="fa fa-plus"></i> Tambah Produk</button>
      </div>
    </div>
    <div class="form-inline text-right" style="margin-top: 60px">
      <div class="form-group">
        <label>Jumlah Print :</label>
        <input type="number" name="jml_print" class="input-sm form-control" value="<?php echo $jml_print ?>" disabled>
        <button type="button" id="btncetak" disabled class="btn btn-sm btn-primary">Cetak Barcode</button>
      </div>
    </div>
  </div>
  <div class="row" style="margin: 0;">
    <div class="col-sm-12">
      <div class="table-responsive" >
        <table class="table table-bordered" id="table_print">
          <thead>
            <tr>
              <th>No</th>
              <th>Merk</th>
              <th>Barcode</th>
              <th>Deskripsi</th>
              <th>Satuan</th>
              <th>Harga JK</th>
              <th>Pricelist</th>
              <th>Harga</th>
              <th>Kode Alternatif</th>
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
    getproduk();
    $("input[name=versi]").click();
    $('#merk').autocomplete({
      serviceUrl: site+'produk/cari_merk',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#mrano').val(data.id);
        $('#merk').val(data.id+' - '+data.nama);
      }
    });

    $('#pdnm').autocomplete({
      serviceUrl: site+'so/cari',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#pdano').val(data.id);
        $('#pdnm').val(data.id+' - '+data.nama);
      }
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

    $("input.date").datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      forceParse: true,
      Default: true,
      pickDate: true,
      todayHighlight: true,
    });

    $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $('#pdnm, #merk').focus(function() {
      $(this).select();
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

    function tambah_produk() {
      merk_pd = $("input[name='merk_pd']:checked").val();
      jenis_harga = $("input[name='jenis_harga']:checked").val();
      pdano = $("#pdano").val();
      mrano = $("#mrano").val();
      $.ajax({
        url: site+"barcode/addproduk",
        type: "post",
        data: {'pdano':pdano,'merk_pd':merk_pd,'jenis_harga':jenis_harga,'mrano':mrano}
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
      for (var i = 0; i < tr.length; i++) {
        td = $(tr[i]).find("td");
        $(td[0]).text(i+1);
        $(inPdANo[i]).attr("name","inPdANo["+(i+1)+"]");
        $(inPdHrg[i]).attr("name","inPdHrg["+(i+1)+"]");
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
        } else if($(inp[i]).attr('type')=="radio") {
          if ($(inp[i]).is(":checked")) {
            dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
          }
        } else {
          dtpost[$(inp[i]).attr('name')] = ($(inp[i]).is(":checked")?$(inp[i]).val():"");
        }
      }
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