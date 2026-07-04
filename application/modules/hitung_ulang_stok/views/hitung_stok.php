<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Hitung Ulang Stok
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Hitung">Data Hitung</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-header form-horizontal" style="padding-bottom: 0;">
        <div class="col-sm-6">
          <div class="form-group">
            <div class="col-sm-10">
              <label class="checkbox-inline"><input type="checkbox" name="cklimit" checked> Maks. 20 data</label>
              <label class="checkbox-inline"><input type="checkbox" name="cktampil" checked> Hanya Tampilkan yang tidak cocok</label>
            </div>
          </div>
        </div>
        <div class="col-sm-6 pull-right">
          <div class="form-group">
            <div class="col-sm-6"> 
              <select class="form-control input-sm" name="kolom" id="kolom">
                <option value='a.pdano'>Kode Produk</option>
                <option value='d.pdnm'>Nama Produk</option>
                <option value='e.MrANo'>Kode Merk</option>
                <option value='e.MrNm'>Merk</option>
                <option value='c.gdkd'>Gudang</option>
              </select>
            </div>
            <div class="col-sm-6">
              <div class="input-group input-group-sm">
                <?php 
                $q = "";
                if ($this->input->get('q')) {
                  $q = $this->input->get('q');
                  $q = str_replace_first("_","/",$q);
                }
                ?>
                <input type="text" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                <div class="input-group-btn">
                  <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
      <?php echo $this->ajax_pagination->create_script() ?>
      <div class="box-body" id="tbl_data">
        <div class="table-responsive" >
          <table class="table table-bordered">
            <thead>
              <tr>

              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  // getData(0);

  function show_detail(a) {
    tr = $(a).closest('tr');
    td = $(tr).find('td');
    pdano = $(td[1]).text().trim();
    gdano = $(tr).find('.gdano').text().trim();
    pdseri = $(td[3]).text().trim();
    if ($(a).text().trim()=="Detail") {
      $.ajax({
        url: site+"hitung_ulang_stok/get_detail",
        type: "post",
        data: {'pdano':pdano, 'gdano':gdano,'pdseri':pdseri},
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function(data){
        $('<tr class="sub success"><td colspan="14" class="text-center">'+data+'</td></tr>').insertAfter($(tr));
        $("#loading").hide();
        $(a).html('<i class="fa fa-arrow-circle-up"></i> Tutup');
        $(a).removeClass('btn-success').addClass('btn-danger');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    } else {
      $("#loading").hide();
      $('tr.sub').remove();
      $(a).html('<i class="fa fa-arrow-circle-down"></i> Detail');
      $(a).removeClass('btn-danger').addClass('btn-success');
    }
  }

  function terapkan(a) {
    tr = $(a).closest('tr');
    td = $(tr).find('td');
    pdano = $(td[1]).text().trim();
    pdnm = $(td[2]).text().trim();
    pdseri = $(td[3]).text().trim();
    gd = $(td[4]).text().trim();
    gd = gd.split(" ");
    gd = gd[0];
    gdano = $(tr).find('.gdano').text().trim();
    qtyh = $(td[8]).text().trim();
    qtyh = qtyh.split(" ");
    qtyh = qtyh[1];
    qtys = $(td[9]).text().trim();
    qtyup = $(td[10]).text().trim();

    $.ajax({
      url: site+"hitung_ulang_stok/terapkan",
      type: "post",
      data: {'pdano':pdano, 'gdano':gdano,'pdseri':pdseri,'qtyup':qtyup},
      beforeSend : function() {
        $("#loading").show();
      }
    })
    .done(function(data){
      $("#loading").hide();
      ket = data.trim();
      if (ket=="OK") {
        //showMsg("Informasi","Stok untuk produk <b>"+pdano+" "+pdnm+"</b> berhasil diupdate menjadi <b>"+qtyh+"</b>");
        $(tr).remove();
      } else if(ket=="IV") {
        showMsg("Peringatan","Gagal Update Stok, Produk atau Gudang Invalid");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      $("#loading").hide();
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
      showMsg("Peringatan","Error, Silahkan Refresh halaman ini\nError detail : "+jqXHR.responseText);
    });

    // const wrapper = document.createElement('div');
    // wrapper.innerHTML = "Yakin update stok barang <b>("+pdano+" "+pdnm+")</b> dengan seri <b>'"+pdseri+"'</b> di Gudang <b>"+gd+"</b>"+gdano+" dari <b>"+qtys+"</b> menjadi <b>"+qtyup+"</b>?";
    // swal({
    //   title: "Konfirmasi",
    //   content: wrapper,
    //   buttons: {
    //     no: {
    //       text: "Tidak, Batalkan",
    //       value: "t",
    //     },
    //     yes: {
    //       text: "Ya, Yakin",
    //       value: "y",
    //     },
    //   },
    // }).then((val) => {
    //   if (val=='y') {
    //     console.log(qtyup+pdseri+gdano+pdano);
    //     $.ajax({
    //       url: site+"hitung_ulang_stok/terapkan",
    //       type: "post",
    //       data: {'pdano':pdano, 'gdano':gdano,'pdseri':pdseri,'qtyup':qtyup},
    //       beforeSend : function() {
    //         $("#loading").show();
    //       }
    //     })
    //     .done(function(data){
    //       $("#loading").hide();
    //       ket = data.trim();
    //       if (ket=="OK") {
    //         showMsg("Informasi","Stok untuk produk <b>"+pdano+" "+pdnm+"</b> berhasil diupdate menjadi <b>"+qtyh+"</b>");
    //         $(tr).remove();
    //       } else if(ket=="IV") {
    //         showMsg("Peringatan","Gagal Update Stok, Produk atau Gudang Invalid");
    //       }
    //     })
    //     .fail(function (jqXHR, textStatus, errorThrown){
    //       $("#loading").hide();
    //       console.error("The following error occurred: "+ textStatus, errorThrown);
    //       console.log(jqXHR.responseText);
    //       showMsg("Peringatan","Error, Silahkan Refresh halaman ini\nError detail : "+jqXHR.responseText);
    //     });
    //}
    //});
  }
</script>

