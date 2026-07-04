<style>
  table.dn tr, table.dn th, table.dn td {
    border: none;
    background-color: initial!important;
    font-weight: bold;
  }  
  table.dn th, table.dn td {
    padding: 1px;
    font-size: 10px;
  }
  table.dn *:not(.trappend):hover {
    background-color: initial!important;
    cursor: initial!important;
    box-shadow: initial!important;
  }
  .cen {
    text-align: center;
  }
  .rig {
    text-align: right;
  }
  .bd {
    border: 1px solid black!important;
  }
  .bdr {
    border-right: 1px solid black!important;
  }
  .bdd {
    border: 1px dotted black!important;
    width: 20px;
  }
  .trappend:hover {
    cursor: pointer!important;
    background-color: #bde7ff!important;
    font-weight: bolder;
  }
  .thin {
    font-weight: normal!important;
  }
  #btn-supp:hover, #btn-supp *:hover, 
  .hand:hover, .hand *:hover {
    cursor: pointer!important;
  }
  .modal-dialog {
    margin-top: 0;
    margin-bottom: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .modal.fade .modal-dialog {
    transform: translate(0, -100%);
  }
  .modal.in .modal-dialog {
    transform: translate(0, 0);
  }
  .hand:hover {
    cursor: pointer;
  }
  .mrp-container{
    margin-top:10px;
  }

  .mrp-icon{
    border: solid 1px #ddd;
    border-radius: 5px 0px 0px 5px;
    /*color: #40667A;*/
    background: #eee;
    padding: 7px;
    margin-right:0px;
  }

  .mrp-monthdisplay{
    display:inline-block!important;
    border: solid 1px #ddd;
    padding: 5px 12px 5px 8px;
    border-radius: 0px 5px 5px 0px;
    background-color: #fff;
    cursor:pointer;
    margin-left: -5px;
  }

  .mrp-lowerMonth, .mrp-upperMonth{
    /*color: #40667A;*/
    font-weight:bold;
    font-size: 11px;
    text-transform:uppercase;
  }

  .mrp-to{
    color: #aaa;
    margin-right: 0px;
    margin-left: 0px;
    font-size: 11px;
    text-transform: uppercase;
    padding: 5px 3px 5px 3px;
  }

  .mpr-calendar{
    display:inline-block;
    padding: 3px 5px;
    border-right: solid #999 1px;
  }

  .mpr-calendar::last-child{
    border-right: none;  
  }

  .mpr-month{
    padding: 20px;
    text-transform: uppercase;
    font-size: 12px;
  }

  .mpr-calendar h5{
    width:100%;
    text-align:center;
    font-weight:bold;
    font-size:18px
  }

  .mpr-selected{
    background: rgba(64, 102, 122, 0.75);;
    color: #fff;
  }

  .mpr-month:hover{
    border-radius: 5px;
    box-shadow: 0 0 0 1px #ddd inset;
    cursor:pointer;
  }

  .mpr-selected.mpr-month:hover{
    border-radius: 0px;
    box-shadow: none;
  }
  .popover-content {
    padding: initial;
  }
  .mpr-calendarholder {
    margin-right: 0;
    margin-left: 0;
  }

  .mpr-calendarholder .col-xs-6 {
    max-width: 250px;
    min-width: 250px;
  }

  .mpr-calendarholder .col-xs-1 {
    max-width: 150px;
    min-width: 150px;
  }

  .mpr-calendarholder .btn-info{
    background-color: #40667A;
    border-color: #406670;
    width:100%;
    margin-bottom: 10px;
    text-transform: uppercase;
    font-size: 10px;
    padding: 10px 0px;
  }

  .mpr-quickset{
    color: #666;
    text-transform: uppercase;
    text-align: center;
  }

  .mpr-yeardown, .mpr-yearup{
    margin-left: 5px;
    cursor: pointer;
    color: #666;
  }

  .mpr-yeardown{
    float:left;
  }

  .mpr-yearup{
    float:right;
  }

  .mpr-yeardown:hover,.mpr-yearup:hover{
    color: #40667A;
  }

  .mpr-calendar:first .mpr-selected:first{
    background-color: #40667A;
  }

  .mpr-calendar:last .mpr-selected:last{
    background-color: #40667A;
  }

  .popover{
    max-width: 1920px!important;
  }
</style>

<input type="hidden" name="btn" id="btn" value="<?=$button?>" />
<input type="hidden" name="NFANo" id="NFANo" value="<?=$NFANo?>" />

<div class="box box-danger">
  <div class="box-body form-horizontal">
    <table class="dn" style="width: 100%;">
      <tr>
        <td colspan="3" rowspan="2" style="border-left: 3px solid black; border-top: 3px solid black; border-bottom: 3px solid black;">
          <img src="<?=base_url()?>assets/images/qhomemart-new.png" style="width: 125px; margin: 1px 0 0 1px;">
        </td>
        <td class="cen" colspan="8" style="border-right: 3px solid black; border-top: 3px solid black;"><?php echo getconfig('nmpt')?></td>
      </tr>
      <tr>
        <td class="cen" colspan="8" style="border-right: 3px solid black; border-bottom: 3px solid black;">
          Jl. Raya Janti Ring Road Timur No. 96 Banguntapan Bantul D I Yogyakarta 55198
        </td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td colspan="2">NO :</td>
        <td colspan="7" class="cen"><h3 style="font-weight: bold;">NOTES FORM</h3></td>
        <td>VIA :</td>
        <td>
          <select class="form-control inew" id="NFVia">
            <option value="Ekspedisi">Ekspedisi</option>
            <option value="TT" <?=$NFVia=='TT'?'selected':''?> >TT</option>
          </select>
          <font class="iread"><?=$NFVia?></font>
        </td>
      </tr>
      <tr>
        <td colspan="3">NAMA SUPPLIER :</td>
        <td colspan="6">
          <input type="text" readonly class="form-control inew" name="SpNm" id="SpNm" value="<?=$SpNm?>" onclick="cari_supp()" 
          style="cursor: pointer!important;" placeholder="Pilih supplier" />
          <input type="hidden" class="form-control inew" id="SpANo" value="<?=$SpANo?>">
          <font class="iread"><?=$SpNm?></font>
        </td>
        <td>TGL :</td>
        <td>
          <input type="text" class="form-control inew date" required name="NFTgl" id="NFTgl" value="<?=$NFTgl?>" />
          <font class="iread"><?=$NFTgl?></font>
        </td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td colspan="9">DAFTAR FAKTUR PAJAK, BL, KONTRA BON DAN PEMBAYARAN :</td>
        <td>TOP :</td>
        <td id="SpTOP"><?=$SpTOP?></td>
      </tr>

      <tr>
        <td rowspan="2" class="cen bd">NO</td>
        <td rowspan="2" class="cen bd">TGL FP</td>
        <td rowspan="2" class="cen bd">NO INVOICE</td>
        <td rowspan="2" class="cen bd">NO FP</td>
        <td rowspan="2" class="cen bd">DPP</td>
        <td rowspan="2" class="cen bd">PPN</td>
        <td rowspan="2" class="cen bd">TOTAL INV</td>
        <td rowspan="2" class="cen bd">NO BL</td>
        <td rowspan="2" class="cen bd">NO KB</td>
        <td colspan="2" class="cen bd">PEMBAYARAN</td>
      </tr>
      <tr id="afterthis" data="afterthis">
        <td class="cen bd">TGL</td>
        <td class="cen bd">KAS BSR / NO GIRO</td>
      </tr>
      <?php if(isset($det) && $type=='read') {
        $n=1; foreach ($det as $k => $v) { 
          $a = $v->DNFTipe=='dt' ? $n++ : '';
          if(!($v->DNFTipe=='cn' && $v->DNFInv==0)) {
            ?>
            <tr>
              <td class="rig bd"><?=$a?></td>
              <td class="cen bd thin"><?=$v->DNFTgl?></td>
              <td class="cen bd thin blinv"><?=$v->DNFNoInv?></td>
              <td class="cen bd thin blfak"><?=$v->DNFNoFP?></td>
              <td class="rig bd thin"><?=$v->dpprp?></td>
              <td class="rig bd thin"><?=$v->ppnrp?></td>
              <td class="rig bd thin"><?=$v->invrp?></td>
              <td class="cen bd"><?=$v->DNFBLAno?></td>
              <td class="bdr"></td>
              <td class="bdr"></td>
              <td class="bdr"></td>
            </tr>
          <?php }
        }
      } ?>
      <tr>
        <td colspan="4" class="cen bd">TOTAL</td>
        <td class="rig bd" id="t-dpp"><?=isset($tdpp)?$tdpp:''?></td>
        <td class="rig bd" id="t-ppn"><?=isset($tppn)?$tppn:''?></td>
        <td class="rig bd" id="t-inv"><?=isset($tinv)?$tinv:''?></td>
        <td class="bd"></td>
        <td class="bd"></td>
        <td class="bd"></td>
        <td class="bd"></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td colspan="11">TGL NOTE :</td>
      </tr>
      <tr>
        <td colspan="9"></td>
        <td colspan="2">PETUGAS TT :</td>
      </tr>

      <tr><td></td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">ACCOUNTING</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>BM VS SJ&nbsp;</th>
              <th class="bdd"></th>
              <th>BL VS INV&nbsp;</th>
              <th class="bdd"></th>
              <th>NOMINAL & NAMA DI FP&nbsp;</th>
              <th class="bdd"></th>
              <th>KB&nbsp;</th>
              <th class="bdd"></th>
              <th>SYSTEM&nbsp;</th>
            </tr>
          </table>
        </td>
        <td>1) ACC1</td>
        <td class="inew"><input type="search" class="form-control inew inp-tt" id="tta" value="<?=$tta?>"></td>
        <td class="iread bd cen"><?=$tta?></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">MANAGER</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>BM VS SJ&nbsp;</th>
              <th class="bdd"></th>
              <th>BL VS INV&nbsp;</th>
              <th class="bdd"></th>
              <th>NOMINAL & NAMA DI FP&nbsp;</th>
              <th class="bdd"></th>
              <th>KB&nbsp;</th>
            </tr>
          </table>
        </td>
        <td>2) ACC2</td>
        <td class="inew"><input type="search" class="form-control inew inp-tt" id="ttb" value="<?=$ttb?>"></td>
        <td class="iread bd cen"><?=$ttb?></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">MERCHANDISE</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>PO VS HARGA DI INVOICE&nbsp;</th>
              <th class="bdd"></th>
              <th>NAMA SUPPLIER DI PO VS DI FP&nbsp;</th>
            </tr>
          </table>
        </td>
        <td>3) FIN</td>
        <td class="inew"><input type="search" class="form-control inew inp-tt" id="ttc" value="<?=$ttc?>"></td>
        <td class="iread bd cen"><?=$ttc?></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">FINANCE</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>BM VS SJ&nbsp;</th>
              <th class="bdd"></th>
              <th>BL VS INV&nbsp;</th>
              <th class="bdd"></th>
              <th>NOMINAL & NAMA DI FP&nbsp;</th>
              <th class="bdd"></th>
              <th>PEMBAYARAN&nbsp;</th>
              <th class="bdd"></th>
              <th>KB&nbsp;</th>
            </tr>
          </table>
        </td>
        <td>4) FC</td>
        <td class="inew"><input type="search" class="form-control inew inp-tt" id="ttd" value="<?=$ttd?>"></td>
        <td class="iread bd cen"><?=$ttd?></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">COST CONTROL</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>KELENGKAPAN DOKUMEN&nbsp;</th>
              <th class="bdd"></th>
              <th>PEMBAYARAN&nbsp;</th>
            </tr>
          </table>
        </td>
        <td colspan="2"></td>
      </tr>
      <tr><td>&nbsp;</td></tr>
      <tr>
        <td class="bd"></td>
        <td colspan="2">DIREKTUR</td>
        <td colspan="6" class="bd">
          <table style="font-size: 8pt;">
            <tr>
              <th class="bdd"></th>
              <th>PEMBAYARAN&nbsp;</th>
              <th class="bdd"></th>
              <th>GIRO&nbsp;</th>
              <th class="bdd"></th>
              <th>CEK&nbsp;</th>
              <th class="bdd"></th>
              <th>TUNAI&nbsp;</th>
            </tr>
          </table>
        </td>
        <td colspan="2"></td>
      </tr>
    </table>
  </div>
</div>
<input type="hidden" id="SpNmT" value="<?=$SpNm?>">
<input type="hidden" id="tspnm" value="">
<input type="hidden" id="tspano" value="">
<input type="hidden" id="SpANoT" value="<?=$SpANo?>">
<input type="hidden" id="SpTOPT" value="<?=$SpTOP?>">

<div class="modal" id="modal-supp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="padding: 5px;">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"></i>Supplier</h4>
      </div>
      <div class="modal-body">
        <input type="search" class="form-control" name="produk" id="SpNmp" autocomplete="off" value="<?=$SpNm?>">
        <span style="color: red; display: none;" id="supp-wajib">Supplier belum benar</span>
        <hr>
        <form class="form-inline">
          <div class="form-group hand" style="margin-right: 20px">
            <label><input type="radio" name="frad-tanggal" checked value="all" /> Semua data</label>
          </div>
          <div class="form-group hand" style="margin-right: 20px">
            <label><input type="radio" name="frad-tanggal" value="tgl" /> Per-tanggal</label>
          </div>
          <div class="form-group hand" style="margin-right: 20px">
            <label><input type="radio" name="frad-tanggal" value="bln" /> Per-bulan</label>
          </div>
          <div class="form-group hand">
            <label><input type="radio" name="frad-tanggal" value="thn" /> Per-tahun</label>
          </div>
        </form>
        <br>
        <div class="fd" id="fd-all">
          <input type="hidden" id="f-all-start" value="0">
          <input type="hidden" id="f-all-end" value="0">
        </div>
        <div class="fd" id="fd-tgl">
          <div id="f-tgl" style="cursor: pointer; padding: 8px 10px; border: 1px solid #ccc; width: 100%; border-radius: 8px;">
            <i class="fa fa-calendar"></i>&nbsp;
            <span></span>
          </div>
          <span style="color: red; display: none;" id="tgl-wajib">Tanggal wajib diisi</span>
          <input type="hidden" id="f-tgl-start">
          <input type="hidden" id="f-tgl-end">
        </div>
        <div class="fd" id="fd-bln">
          <div id="sla-data-range" class="mrp-container">
            <span class="mrp-icon" style="width: 5%"><i class="fa fa-calendar"></i></span>
            <div class="mrp-monthdisplay" style="width: 95%">
              <span class="mrp-lowerMonth"><?=date('M Y', strtotime("-2 month"))?></span>
              <span class="mrp-to"> sampai </span>
              <span class="mrp-upperMonth"><?=date('M Y')?></span>
            </div>
            <input type="hidden" value="<?=date('Ym', strtotime("-2 month"))?>" id="f-bln-start" />
            <input type="hidden" value="<?=date('Ym')?>" id="f-bln-end" />
          </div>
        </div>
        <div class="fd" id="fd-thn">
          <div class="col-sm-5">
            <select class="form-control" id="f-thn-a" onchange="thn_end()">
              <?php for ($i=2008; $i < (int) date('Y'); $i++) { ?>
                <option value="<?=$i?>"><?=$i?></option>
              <?php } ?>
              <option value="<?=date('Y')?>" selected><?=date('Y')?></option>
            </select>              
          </div>
          <div class="col-sm-2 text-center" style="padding-top: 8px">SAMPAI</div>
          <div class="col-sm-5">
            <select class="form-control" id="f-thn-b">
              <?php for ($i=2008; $i < (int) date('Y'); $i++) { ?>
                <option value="<?=$i?>"><?=$i?></option>
              <?php } ?>
              <option value="<?=date('Y')?>" selected><?=date('Y')?></option>
            </select>              
          </div>
          <input type="hidden" id="f-thn-start" value="<?=date('Y')?>0101" />
          <input type="hidden" id="f-thn-end" value="<?=date('Y')?>1231" />
        </div>
        <br>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" onclick="sel_supp()" class="btn btn-primary"></i>Filter</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?=base_url()?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script>
  $(function() {
    uppercase()
    <?php if($type=='read') { ?>
      $('.inew').remove()
    <?php } else { ?>
      $('.iread').remove()
      $('.fd').hide()
      thn_end()

      $("input.date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        forceParse: true,
        Default: true,
        pickDate: true,
        todayHighlight: true,
      })

      $('[name="frad-tanggal"]').click(function() {
        $('.fd').hide()
        $('#fd-'+$(this).val().toLowerCase()).fadeIn('fast')
      })

      $('#f-tgl').daterangepicker({
        showDropdowns: true
      }, cbtgl)

      $('#f-thn-a').change(function() {
        $('#f-thn-start').val($(this).val()+'0101')
      })   
      $('#f-thn-b').change(function() {
        $('#f-thn-end').val($(this).val()+'1231')
      })   
      <?php if($type=='update') { ?>
        getbl('<?=$NFANo?>', 1)
      <?php } ?>
    <?php } ?>

    // getbl('yk0113') //MARK
  })

  <?php if($type!='read') { ?>
    function cbtgl(start, end) {
      $('#f-tgl span').html(start.format('D MMMM YYYY')+'-'+end.format('D MMMM YYYY'))
      $('#f-tgl-start').val(start.format('YYYYMMDD'))
      $('#f-tgl-end').val(end.format('YYYYMMDD'))
    }

    function thn_end() {
      $('#f-thn-b option').prop('disabled', false)
      let start = $('#f-thn-a').val()
      let end = $('#f-thn-b').val()

      $('#f-thn-b option').filter(function() {
        return $(this).val() < start
      }).prop('disabled', true)

      if(start>end) {
        $('#f-thn-b').val(start)
      }
    }

    function cari_supp() {
      $('#modal-supp').modal('show')
      setTimeout(function() { $('#SpNmp').select() }, 250)
    }

    function sel_supp() {
      let x = $('[name="frad-tanggal"]:checked').val().toLowerCase()

      if($('#SpANoT').val()=='') {
        $('#supp-wajib').show()
        $('#SpNmp').select()
      } else if(x=='tgl' && $('#f-tgl span').html()=='') {
        $('#tgl-wajib').show()
      } else {
        let id  = $('#SpANoT').val()
        let val = $('#SpNmT').val()
        let top = $('#SpTOPT').val()

        if($('#SpANo').val()!="" && $('#SpANo').val()!=id) {
          swal("Pilih supplier ini?", "Isi tabel akan di reset.",{
            buttons: {
              cancel: "Batal",
              yes: "Ya"
            },
          }).then((rep) => {
            if (rep=='yes') {
              $('.trappend').remove()
              $('#SpNm').val(val)
              $('#SpNmp').val(val)
              $('#tspnm').val(val)
              $('#SpANo').val(id)
              $('#tspano').val(id)
              $('#SpTOP').html(top)
              getbl(id)
              $('#modal-supp').modal('hide')
            } else {
              $('#SpANo').val($('#tspano').val())
              $('#SpNmp').val($('#tspnm').val())
            }
          })
        } else {
          $('.trappend').remove()
          $('#SpNm').val(val)
          $('#SpNmp').val(val)
          $('#tspnm').val(val)
          $('#SpANo').val(id)
          $('#tspano').val(id)
          $('#SpTOP').html(top)
          getbl(id)
          $('#modal-supp').modal('hide')
        }
      }
    }

    $('#SpNmp').autocomplete({
      serviceUrl: site+'notes_form/cari_supp',
      autoSelectFirst:true,
      width: 'calc(100% - 257px)',
      onSelect: function(data) {
        $('#SpNmT').val(data.value)
        $('#SpNmp').val(data.value)
        $('#SpANoT').val(data.id)
        $('#SpTOPT').html(data.top)
      }
    })

    $('#SpNm2').autocomplete({
      serviceUrl: site+'notes_form/cari_supp',
      autoSelectFirst:true,
      width: 'calc(100% - 257px)',
      onSelect: function(data) {
        if($('#SpANo').val()!="" && $('#SpANo').val()!=data.id) {
          swal("Pilih supplier ini?", "Isi tabel akan di reset.",{
            buttons: {
              cancel: "Batal",
              yes: "Ya"
            },
          }).then((val) => {
            if (val=='yes') {
              $('.trappend').remove()
              $('#SpNm').val(data.value)
              $('#tspnm').val(data.value)
              $('#SpANo').val(data.id)
              $('#SpTOP').html(data.top)
              getbl(data.id)
            } else {
              $('#SpNm').val($('#tspnm').val())
            }
          })
        } else if($('#SpANo').val().trim()=="") {
          $('.trappend').remove()
          $('#SpNm').val(data.value)
          $('#tspnm').val(data.value)
          $('#SpANo').val(data.id)
          $('#SpTOP').html(data.top)
          getbl(data.id)
        } else {
          $('#SpNm').select()
        }
      }
    })

    $('.inp-tt').autocomplete({
      serviceUrl: site+'notes_form/cari_tt',
      autoSelectFirst:true,
      width: 'calc(100% - 257px)',
      onSelect: function(data) {
        $(this).val(data.value)
      }
    })

    function getbl(spano, isupd=0) {
      let x = $('[name="frad-tanggal"]:checked').val().toLowerCase()
      let start = $('#f-'+x+'-start').val()
      let end   = $('#f-'+x+'-end').val()

      $.ajax({
        url : site+"notes_form/get_bl",
        type: "post",
        data: { 'spano': spano, 'isupd': isupd, 'start': start, 'end': end },
        beforeSend: function() { $("#loading").show() }
      }).done(function(data) {
        $("#loading").hide()
        data = JSON.parse(data)
        incr = 0
        $.each(data, function(i, v) {
          if(v.DNFTipe=='dt') {
            $('#afterthis').after('<tr class="trappend" id="afterthis2" data-type="dt">\
              <td class="cen bd">\
              <input class="cb-bl" type="checkbox" incr='+incr+' dpp="'+v.dpp+'" ppn="'+v.ppn+'" inv="'+v.inv+'" '+v.iscek+'/>\
              </td>\
              <td class="cen bd thin bltgl">'+v.BLTgl+'</td>\
              <td class="cen bd thin blinv">'+v.BLInvoice+'</td>\
              <td class="cen bd thin blfak">'+v.DBLFaktur+'</td>\
              <td class="rig bd thin">'+v.dpprp+'</td>\
              <td class="rig bd thin">'+v.ppnrp+'</td>\
              <td class="rig bd thin">'+v.invrp+'</td>\
              <td class="cen bd blano">'+v.BLANo+'</td>\
              <td class="bdr"></td>\
              <td class="bdr"></td>\
              <td class="bdr"></td>\
              </tr>')
            incr++
          } else {
            $('#afterthis').after('<tr class="row-cn trappend" id="afterthis2" data-type="cn">\
              <td class="cen bd"></td>\
              <td class="cen bd"></td>\
              <td class="cen bd thin">CN</td>\
              <td class="cen bd"></td>\
              <td class="rig bd"></td>\
              <td class="rig bd">-</td>\
              <td class="rig bd"><input type="text" class="inp-cn currency" id="cn_'+(incr-1)+'" style="width: 100px;" value='+v.invrp+' /></td>\
              <td class="cen bd"></td>\
              <td class="bdr"></td>\
              <td class="bdr"></td>\
              <td class="bdr"></td>\
              </tr>')
          }
          $('#afterthis').removeAttr('id')
          $('#afterthis2').attr('id', 'afterthis')
        })

        $('#afterthis').removeAttr('id')
        $('[data="afterthis"]').attr('id', 'afterthis')

        $(".cb-bl").click(function(e) {
          e.stopPropagation()
          if($(this).is(':checked')) {
            add_cn($(this).closest('tr'), $(this).attr('incr'))
          } else {
            remove_cn($(this).closest('tr'))
          }
          hitung_total()
        })

        $('.trappend[data-type="dt"]').click(function() {
          var selection = window.getSelection()
          if(selection.type != "Range") {
            var cb = $(this).find('.cb-bl')
            var id = cb.attr('incr')
            if(cb.is(':checked')) {
              cb.prop('checked', false)
              remove_cn(this)
            } else {
              cb.prop('checked', true)
              add_cn(this, id)
            }
            hitung_total()
            currency()
          }
        })
        hitung_total()
      }).fail(function(jqXHR, textStatus, errorThrown) {
        $("#loading").hide()
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR)
      })
    }

    function hitung_total() {
      var dppt = ppnt = invt = 0
      $('.cb-bl:checked').each(function() {
        dppt = dppt+parseFloat($(this).attr('dpp'))
        ppnt = ppnt+parseFloat($(this).attr('ppn'))
        invt = invt+parseFloat($(this).attr('inv'))
      })
      $('.inp-cn').each(function() {
        invt = invt-parseFloat($(this).val().replace(/[^0-9-.]/g,''))
      })
      $('#t-dpp').html(rp_dot(dppt.toFixed(0)))
      $('#t-ppn').html(rp_dot(ppnt.toFixed(0)))
      $('#t-inv').html(rp_dot(invt.toFixed(0)))
    }

    function add_cn(elem, id) {
      $(elem).after('<tr class="row-cn trappend" data-type="cn">\
        <td class="cen bd"></td>\
        <td class="cen bd"></td>\
        <td class="cen bd thin">CN</td>\
        <td class="cen bd"></td>\
        <td class="rig bd"></td>\
        <td class="rig bd thin">-</td>\
        <td class="rig bd thin"><input type="text" class="inp-cn currency" id="cn_'+id+'" style="width: 100px;" value=0 /></td>\
        <td class="cen bd"></td>\
        <td class="bdr"></td>\
        <td class="bdr"></td>\
        <td class="bdr"></td>\
        </tr>')
      $('#cn_'+id+'').select()

      currency()
      $('.inp-cn').keyup(function() {
        hitung_total()
      })
    }

    function remove_cn(elem) {
      $(elem).next('.row-cn').remove()
    }

    function currency() {
      $('input.currency').bind("keyup change", function() {
        rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''))
        rpp = isNaN(rpp)?0:rpp
        b = $(this).val()
        if (b.substr(b.length - 1)!=".") {
          if ((rpp % 1)<0) {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}))
          } else {
            if (b.substr(b.length - 2)!=".0") {
              $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}))
            }
          }
        }
      })
    }

    function rp_dot(t) {
      return rp(t).replace('/,/g', '.')
    }
  <?php } ?>
</script>

<script>
  var MONTHS = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]

  $(function () {
    startMonth  = 10
    startYear   = 2020
    endMonth    = 12
    endYear     = 2020
    if(startMonth < 10)
      startDate = parseInt("" + startYear + '0' + startMonth + "");
    else
      startDate = parseInt("" + startYear  + startMonth + "");
    if(endMonth < 10)
      endDate = parseInt("" + endYear + '0' + endMonth + "");
    else
      endDate = parseInt("" + endYear + endMonth + "");

    content = '<div class="row mpr-calendarholder">';
    calendarCount = endYear - startYear;
    if(calendarCount == 0)
      calendarCount++;
    var d = new Date();
    for(y = 0; y < 2; y++){
      content += '<div class="col-xs-6" ><div class="mpr-calendar row" id="mpr-calendar-' + (y+1) + '">'
      + '<h5 class="col-xs-12"><i class="mpr-yeardown fa fa-chevron-circle-left"></i><span>' + (startYear + y).toString() + '</span><i class="mpr-yearup fa fa-chevron-circle-right"></i></h5><div class="mpr-monthsContainer"><div class="mpr-MonthsWrapper">';
      for(m=0; m < 12; m++){
        var monthval;
        if((m+1) < 10)
          monthval = "0" + (m+1);
        else
          monthval = "" + (m+1);
        content += '<span data-month="' + monthval  + '" class="col-xs-3 mpr-month">' + MONTHS[m] + '</span>';
      }
      content += '</div></div></div></div>';
    }

    $(document).on('click','.mpr-month',function(e){
      e.stopPropagation();
      $month = $(this);
      var monthnum = $month.data('month');
      var year = $month.parents('.mpr-calendar').children('h5').children('span').html();
      if($month.parents('#mpr-calendar-1').size() > 0){
        startDate = parseInt("" + year + monthnum);
        if(startDate > endDate){

          if(year != parseInt(endDate/100))
            $('.mpr-calendar:last h5 span').html(year);
          endDate = startDate;
        }
      }else{
        endDate = parseInt("" + year + monthnum);
        if(startDate > endDate){
          if(year != parseInt(startDate/100))
            $('.mpr-calendar:first h5 span').html(year);
          startDate = endDate;
        }
      }

      paintMonths();
    })


    $(document).on('click','.mpr-yearup',function(e){
      e.stopPropagation();
      var year = parseInt($(this).prev().html());
      year++;
      $(this).prev().html(""+year);
      $(this).parents('.mpr-calendar').find('.mpr-MonthsWrapper').fadeOut(175,function(){
        paintMonths();
        $(this).parents('.mpr-calendar').find('.mpr-MonthsWrapper').fadeIn(175);
      });
    });

    $(document).on('click','.mpr-yeardown',function(e){
      e.stopPropagation();
      var year = parseInt($(this).next().html());
      year--;
      $(this).next().html(""+year);
      $(this).parents('.mpr-calendar').find('.mpr-MonthsWrapper').fadeOut(175,function(){
        paintMonths();
        $(this).parents('.mpr-calendar').find('.mpr-MonthsWrapper').fadeIn(175);
      });
    });

    var mprVisible = false;
    var mprpopover = $('.mrp-container').popover({
      container: "body",
      placement: "bottom",
      html: true,
      content: content
    }).on('show.bs.popover', function () {
      $('.popover').remove();
      var waiter = setInterval(function(){
        if($('.popover').size() > 0){
          clearInterval(waiter);
          setViewToCurrentYears();
          paintMonths();
        }
      },50);
    }).on('shown.bs.popover', function(){
      mprVisible = true;
    }).on('hidden.bs.popover', function(){
      mprVisible = false;
    }); 

    $(document).on('click','.mpr-calendarholder',function(e){
      e.preventDefault();
      e.stopPropagation();
    });
    $(document).on("click",".mrp-container",function(e){
      if(mprVisible){
        e.preventDefault();
        e.stopPropagation();
        mprVisible = false;
      }
    });
    $(document).on("click",function(e){
      if(mprVisible){
        $('.mpr-calendarholder').parents('.popover').fadeOut(200,function(){
          $('.mpr-calendarholder').parents('.popover').remove();
          $('.mrp-container').trigger('click');
        });
        mprVisible = false;
      }
    });
  });

function setViewToCurrentYears(){
  var startyear = parseInt(startDate / 100);
  var endyear = parseInt(endDate / 100);
  $('.mpr-calendar h5 span').eq(0).html(startyear);
  $('.mpr-calendar h5 span').eq(1).html(endyear);
}

function paintMonths(){
  $('.mpr-calendar').each(function(){
    var $cal = $(this);
    var year = $('h5 span',$cal).html();
    $('.mpr-month',$cal).each(function(i){
      if((i+1) > 9)
        cDate = parseInt("" + year + (i+1));
      else
        cDate = parseInt("" + year+ '0' + (i+1));
      if(cDate >= startDate && cDate <= endDate){
        $(this).addClass('mpr-selected');
      }else{
        $(this).removeClass('mpr-selected');
      }
    });
  });
  $('.mpr-calendar .mpr-month').css("background","")
  var startyear = parseInt(startDate / 100);
  var startmonth = parseInt(safeRound((startDate / 100 - startyear)) * 100);
  var endyear = parseInt(endDate / 100);
  var endmonth = parseInt(safeRound((endDate / 100 - endyear)) * 100);
  $('.mrp-monthdisplay .mrp-lowerMonth').html(MONTHS[startmonth - 1] + " " + startyear);
  $('.mrp-monthdisplay .mrp-upperMonth').html(MONTHS[endmonth - 1] + " " + endyear);
  $('#f-bln-start').val(startDate+'01');
  $('#f-bln-end').val(endDate+'31');
  if(startyear == parseInt($('.mpr-calendar:first h5 span').html()))
    $('.mpr-calendar:first .mpr-selected:first').css("background","#40667A");
  if(endyear == parseInt($('.mpr-calendar:last h5 span').html()))
    $('.mpr-calendar:last .mpr-selected:last').css("background","#40667A");
}

function safeRound(val){
  return Math.round(((val)+ 0.00001) * 100) / 100;
}
</script>
