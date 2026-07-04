<form action="<?php echo $action; ?>" method="post">
  <input type="hidden" name="btn" value="<?php echo $button; ?>" />
  <div class="box box-primary">
    <div class="box-header with-border">
     <input type="hidden" name="BnKd" value="<?php echo $BnKd; ?>" /> 
   </div>
   <div class="box-body form-horizontal">
    <div class="col-md-12">
      <input type="hidden" name="BnKd" id="BnKd" value="<?php echo $BnKd; ?>" />
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Ref. SO</label>
        <div class="col-md-9">
          <div class="input-group">
            <div class="input-group-btn">
              <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal_so_lunasbk"><i class="fa fa-search"></i></button>
            </div>
            <input type="search" readonly class="form-control" name="so" id="so" value="" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#so').val(),'_blank');" class="btn btn-default" title="Link SO"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Penjualan : </label>
        <div class="col-md-9">
          <input type="text" readonly class="form-control" name="penjualan" id="penjualan" value="" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Margin : </label>
        <div class="col-md-9">
          <input type="text" readonly class="form-control" name="margin" id="margin" value="" />
        </div>
      </div>
      <div class="form-group">
        <label class="col-md-3 control-label text-left">Komisi : </label>
        <div class="col-md-9">
          <input type="text" readonly class="form-control" name="komisi" id="komisi" value="" />
        </div>
      </div>
      <div class="nav-tabs-custom col-md-12" id="do_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="true">Info Produk</a></li>
        </ul>
        <div class="tab-content bg">
          <div class="tab-pane" id="tab1">
            <div class="form-group">
              <label class="control-label">Sales</label>
              <div class="input-group">
                <div class="input-group-btn" style="min-width:120px">
                  <input type="text" class="form-control" name="SaANo" value="<?php echo $SaANo ?>" placeholder="Ketik 2 Huruf" id="SaANo">
                </div>
                <input type="text" class="form-control" name="sanm" value="" id="sanm" readonly>
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
          </div>
          <!-- tabs -->
          <div class="tab-pane active" id="tab2">
            <legend>Detail Produk</legend>
            <div class="">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Kode</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">Qty</th>
                    <th class="text-center">Hrg Sat</th>
                    <th class="text-center">Hrg Min</th>
                    <th class="text-center">Penjualan</th>
                    <th class="text-center">HPP</th>
                    <th class="text-center">Margin</th>
                    <th class="text-center">Komisi</th>
                    <th class="text-center">Harga</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>
  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type="text/javascript">
    $('#SaANo').autocomplete({
      serviceUrl: site+'autocomplete/cari_sales',
      autoSelectFirst:true,
      width:'250px',
      onSelect: function (data){
        $('#SaANo').val(''+data.id);
        $('#SaNm').val(''+data.SaNm);
      }
    });

    function pilih(tr) {
      td = $(tr).find('td');
      $('#so').val($(td[6]).text());
      $('#SaANo').val($(td[7]).text());
      tampil_pd();
    };

    function tampil_pd() {
      so = $('#so').val();
      $.ajax({
        url: site+"komisi/get_produk",
        type: "post",
        data: {'so':so}
      })
      .done(function(data){
        $("#tbl_produk tbody").html(data);
        hitung_total();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
    function hitung_total(){
      row = $('#tbl_produk tbody>tr');
      total = 0; mar = 0; kom = 0;
      for (var i = 0; i < row.length; i++) {
        hrg = $($(row[i]).find("td")[9]).text();
        hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
        total += isNaN(hrg)?0:hrg;

        mgn = $($(row[i]).find("td")[11]).text();
        mgn = parseFloat(mgn.replace(/[^0-9-.]/g,''));
        mar += isNaN(mgn)?0:mgn;

        kms = $($(row[i]).find("td")[12]).text();
        kms = parseFloat(kms.replace(/[^0-9-.]/g,''));
        kom += isNaN(kms)?0:kms;
      }
      $("#penjualan").val(rp(total));
      $("#komisi").val(rp(kom));
      $("#margin").val(rp(mar));
    }

    function sesuaikan(e,a) {
      keys = [37,38,39,40,8,16,17,18,35,36,109,110,9,189];
      peny = parseFloat($(a).val());
      peny = isNaN(peny)?0:peny;
      tot_awal = parseFloat($($(a).closest("tr").find("td")[8]).text().replace(/[^0-9.]/g,''));
      tot_awal = isNaN(tot_awal)?0:tot_awal;
      tot_final = (tot_awal+peny).toLocaleString(local, {minimumFractionDigits: 2});
      $($($(a).closest("tr").find("td")[10]).find("strong")[0]).text(tot_final);
      $($(a).closest("tr").find("td>input.tot")).val(tot_awal+peny);

      hitung_total();
    }
    function hapus_produk(a){
      kode = $($(a).closest('tr').find("td")[1]).text();
      nama = $($(a).closest('tr').find("td")[2]).text();

      swal({
        title: "Konfirmasi Hapus Detail",
        text: "Yakin hapus Produk "+kode+" - "+nama+" ini?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {
          $(a).closest('tr').remove();
        } 
      });
    }
  </script>