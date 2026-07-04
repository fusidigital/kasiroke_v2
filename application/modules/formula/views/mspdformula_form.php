<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">
      <input type="hidden" id="stts_btn" value="">
    </div>
    <div class="box-body">
      <div class="row">
        <div class="col-md-4">
          <label for="char">Kode Produk/Formula </label>
          <div class="input-group">
            <input readonly type="text" class="form-control input-sm required" name="PdANo" id="PdANo" placeholder="Cari Produk Formula" value="<?php echo $PdANo; ?>" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#PdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="col-md-5">
          <label >Nama Produk</label>
          <input readonly class="form-control input-sm" name="PdNm" id="PdNm" value="<?php echo $PdNm; ?>">
        </div>
        <div class="col-md-2">
          <label for="char">Kode Alternatif<?php echo form_error('PdNoAlter') ?></label>
          <input type="text" class="form-control input-sm" name="PdNoAlter" id="PdNoAlter" placeholder="kode alternatif" value="<?php echo $PdNoAlter; ?>" />
        </div>
      </div>
      <hr>
      <div class="panel-action" style="width: 50px;
      display: block;
      height: 120px;
      background: #eee;
      padding: 7px;
      float: left;">
      <button type="button" onclick="baru_detail()" id="btn_baru" class="btn btn-default btn-block btn-xs" title="Tambah Detail"><i class="fa fa-plus-circle "></i></button>
      <button disabled type="button" onclick="tambah_detail()" id="btn_tambah" class="btn btn-success btn-block btn-xs" title="OK"><i class="fa fa-check "></i></button>
      <button disabled type="button" onclick="tambah_detail()" id="btn_batald" class="btn btn-danger btn-block btn-xs" title="OK"><i class="fa fa-times "></i></button>

    </div>

    <div class="col-md-3">
      <label>Kode <span class="msg"></span></label>
      <input readonly type="search" class="form-control input-sm" name="produk" id="produk"/>
    </div>
    <div class="col-md-4">
      <label>Nama Produk <span class="msg"></span></label>
      <div class="input-group">
        <input type="search" readonly class="form-control input-sm" name="namaproduk" id="namaproduk" />
        <div class="input-group-btn">
          <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
        </div>
      </div>
    </div>
    <div class="col-md-2">
      <label>Merk</label>
      <input type="search" readonly class="form-control input-sm" name="merk" id="merk" />
    </div>
    <div class="col-md-2">
      <label>Satuan</label>
      <input type="search" readonly class="form-control input-sm" name="satuan" id="satuan" />
    </div>
    <div class="col-md-1">
      <label>Qty <span class="msg"></span></label>
      <input readonly placeholder="Qty" min="1" type="text" class="form-control input-sm" name="qty" id="qty"  value="1" />
    </div>
    <label id="tampil_fm"></label>

    <div class="table-responsive">
      <br>
      <table class="table table-bordered " id="tbl_produk">
        <thead>
          <tr>
            <th>No</th>
            <th></th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Merk</th>
            <th>Satuan</th>
            <th>Qty</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>

  <div class="box-footer">
  </div>
</form>

<div class="modal fade bs-example-modal-sm" id="modalfml" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Tambah Produk</h4>
      </div>
      <div class="modal-body">
        <p><strong><span id="fml"></span></strong></p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal"> Batal</button>
          <button type="button" onclick="tambah_fml()" class="btn btn-danger"><i class="fa fa-save"></i> Lanjutkan</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> ini?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_pdpo_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var ket ="i";
  var seq = 0;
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
  $('#produk').autocomplete({
    serviceUrl: site+'formula/cari',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#produk').val(''+data.id);
      $('#namaproduk').val(''+data.nama);
      $('#merk').val(''+data.merk);
      $('#satuan').val(''+data.satuan);
    }
  });
  function baru_detail(){
    $('#btn_tambah').attr("disabled",false);
    $('#btn_baru').attr("disabled",true);
    $('#btn_batald').attr("disabled",true);
    reset_pd();
  }
  valid_pd = true;
  function tambah_detail(){
    seq++;
    PdANo = $('#PdANo').val();
    DetPdANo = $('#produk').val();
    PdNm = $('#namaproduk').val();
    MrNm = $('#merk').val();
    PdSat = $('#satuan').val();
    qty = $('#qty').val();
    tbl = $("#tbl_produk tbody tr");
    for (var i = 0; i < tbl.length; i++) {
      id = $($(tbl[i]).find("td")[2]).text();
      if ($('#produk').val().trim()==id.trim() && ket=="i") {
        valid_pd = false;
        showMsg("Peringatan","Produk Sudah Ada Di Daftar");
        break;
      }
    }
    if (valid_pd) {
      if (DetPdANo=="" && produk=="") {
        showMsg("Peringatan", "Detail Produk Belum Dipilih");
      }else if(qty=="0"){
        showMsg("Peringatan", "Qty Belum Lengkap");
      }else{
        tdo = '<tr onclick="edit_pdpo($(this),'+seq+')">';
        td =  '<td class="text-center">'+seq+'</td>'+
        '<td class="text-center">'+
        '<a href="javascript:void(0);" title="Hapus Produk" onclick="delete_detail($(this))" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>'+
        '</td>'+
        '<td>'+DetPdANo+'</td>'+
        '<td>'+PdNm+'</td>'+
        '<td>'+MrNm+'</td>'+
        '<td>'+PdSat+'</span>'+
        '<input type="hidden" class="DetPdANo" name="DetPdANo['+seq+']" value="'+DetPdANo+'">'+
        '<input type="hidden" class="detqty" name="detqty['+seq+']" value="'+qty+'">'+
        '</td>'+
        '<td class="text-center">'+qty+'</td>';
        tdc = '</tr>';
        if (ket=="i") {
          $("#detail #tbl_produk tbody").append(tdo+td+tdc);
        } else if (ket=="u") {
          tr = $("#detail #tbl_produk tbody tr.info");
          $(tr).html(td);
          ket ="i";
        }
        batal_detail();
        urut_seq();
        reset_pd();
      }
    }
  }
  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pdpo($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.DetPdANo").attr("name","DetPdANo["+nmr+"]");
      $(tr[i]).find("input.detqty").attr("name","detqty["+nmr+"]");
    }
  }
  function batal_detail(){
    $('#btn_baru').attr("disabled",false);
    $('#btn_tambah').attr("disabled",true);
    $('#btn_batald').attr("disabled",true);
    reset_pd();
  }

  function edit_pdpo(a,s){
    ket="u";
    baru_detail()
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    pdano = $($(tr).find("td")[2]).text();
    pdnm  = $($(tr).find("td")[3]).text();
    pdmr  = $($(tr).find("td")[4]).text();
    pdst  = $($(tr).find("td")[5]).text();
    qty  = $($(tr).find("td")[6]).text();
    td = $(tr).find('td');
    $("#produk").val(pdano);
    $("#namaproduk").val(pdnm);
    $("#merk").val(pdmr);
    $("#satuan").val(pdst);
    $("#qty").val(qty);
  }

  function delete_detail(a){
    PdANo = $('#produk').val();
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

  function tampil_pd() {
    PdANo = $('#PdANo').val();
    $.ajax({
      url: site+"formula/get_produk",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function(data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
  function reset_pd() {
    $('#produk').val('');
    $('#qty').val();
    $('#namaproduk').val('');
    $('#merk').val('');
    $('#satuan').val('');
    $('#produk').attr("readonly",false);
    $('#qty').attr("readonly",false);
  }
</script>