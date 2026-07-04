<style type="text/css">a {
  color: #cd201f;
}</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Setting Formula
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Formula">Data Formula</a></li>
    </ol>
  </section>
  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <div class="action-devider"></div>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Formula</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Formula</a></li>
      </ul>
      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
           <div class="box-header form-horizontal">
            <div class="pull-left col-md-5">
              <div class="form-group">
                <label class="control-label col-sm-6 ">.</label>
                <div class="col-sm-6">
                 <select class="form-control input-sm" name="tipe" id="tipe" onchange="getData(0)">
                  <option value=""></option>
                  <option value="Y">Ya</option>
                  <option value="N">Tidak</option>
                </select>
              </div> 
            </div>
            <div class="form-group">
              <label class="control-label col-sm-6 ">Jasa</label>
              <div class="col-sm-6">
                <select class="form-control input-sm" name="f" id="f" onchange="getData(0)">
                  <option value=""></option>
                  <option value="Y">Ya</option>
                  <option value="N">Tidak</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-6 ">Locked</label>
              <div class="col-sm-6">
                <select readonly class="form-control input-sm" name="kirim" id="kirim" onchange="getData(0)">
                  <option value="N">Tidak</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6 pull-right" style="margin-right: 15px;">
              <div class="form-group">
                <div class="col-sm-6">
                  <select class="form-control input-sm" name="kolom" id="kolom">
                    <option value="p.PdANo">Kode Produk</option>
                    <option value="p.PdNm">Nama Produk</option>
                    <option value="s.SpNm">Supplier</option>
                    <option value="j.JnsNm">Jenis</option>
                    <option value="m.MrNm">Merk</option>
                    <option value="p.PdNoAlter">Kode Alternatif</option>
                    <option value="p.PdSat">Satuan</option>
                    <option value="p.PdKw">KW</option>
                    <option value="p.PdIsi">Isi</option>
                    <option value="p.PdUkrn">Ukuran</option> 
                    <option value="p.PdKonsy">.</option> 
                    <option value="p.PdPajak">Pajangan</option> 
                    <option value="p.PdJasa">Jasa</option>  
                    <option value="p.PdLock">Lock</option> 
                    <option value="p.PdFormula">Formula</option> 
                  </select>
                </div>
                <?php 
                $q = "";
                if ($this->input->get('q')) {
                  $q = $this->input->get('q');
                }
                ?>
                <div class="input-group input-group-sm col-sm-6" >
                  <input type="text" value="<?php echo $q ?>" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Search" class="form-control" name="q" id="keyword"> 
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Formula</label>
                <div class="col-sm-6">
                  <select class="form-control input-sm" name="lunas" id="lunas" onchange="getData(0)">
                    <option value="Y">Formula</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Kode Supplier</label>
                <div class="col-sm-6">
                  <input value="" type="text" placeholder="ketik ..." class="form-control input-sm" name="kode" id="kode" onkeyup="getData(0)"> 
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Isi Formula Produk</label>
                <div class="col-sm-6">
                  <input type="text" class="form-control input-sm" name="input1" id="input1" onkeyup="getData(0)"> 
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="checkbox-inline"><input type="checkbox" checked name="ckdesc"> Descending</label>
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
          </div>
        </div>
        <?php echo $this->ajax_pagination->create_script() ?>
        <div class="box-body" id="tbl_data">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Formula</th>
                  <th>Kode Produk</th>
                  <th>Nama Produk</th>
                  <th>Jenis</th>
                  <th>Merk</th>
                  <th>Satuan</th>
                  <th>KW</th>
                  <th>Isi</th>
                  <th>Ukuran</th> 
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
        <div class="box-footer clearfix">
        </div>
      </div>
    </div>
  </div>
</div>
</section>
</div>
<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>

      <?php if ($q!=""): ?>
        getData(0);
      <?php endif ?>
    });
  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      label = $(input[i]).closest('.form-group').find('label').text();
      if ($(input[i]).val()=='') {
        showMsg("Peringatan","Kolom "+label+" wajib diisi");
        $(input[i]).closest(".form-group").addClass("has-error");
        $(input[i]).focus();
        if(!$(input[i]).is(":visible")){
          $(".isi-container a[href='#tab1']").tab('show');
        }
        is_valid = false;
        break;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val())<=0) {
          showMsg("Peringatan","Kolom "+label+" tidak boleh 0");
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          is_valid = false;
          break;
        }
      }
    } 
    return is_valid;
  }
  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }
  function show_detail(PdANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_edit').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"formula/read",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function edit() {
    if (<?php echo cek_akses('sf-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      PdANo = $("#detail input#PdANo").val();
      if (PdANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('detail');
        $('#btn_edit').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"formula/update",
          type: "post",
          data: {'PdANo':PdANo}
        })
        .done(function (data){
          if (data.trim()!="notfound") {
            $("#detail").html(data);
          } else {
            showMsg("Peringatan","Data tidak ditemukan");
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  }
  function batal() {
    show_detail();
  }
  function simpan() {
    if(valid('#detail')){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"formula/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          showMsg('Informasi','Data Formula <strong>'+dt[1]+'</strong> berhasil disimpan');
          show_detail(dt[1]);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>formula');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
</script>