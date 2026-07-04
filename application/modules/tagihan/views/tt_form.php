<?php 
// error_reporting(0);
// ini_set('display_errors', 0); 
?>
<style type="text/css">
	center {
		font-weight: bold;
	}
	img.img-thumbnail{
		cursor: pointer;
		border-color: transparent;
		border-radius: 8px;
	}
	img.img-thumbnail:hover{
		opacity: 50%;
	}
	button.btn_clrimg{
		position: absolute;
		color: #dd4b39;
		right: 0;
		z-index: 1000;
	}
	button.btn_clrimg:hover{
		color: #d60c0e;
	}
	button.btn_addimg{
		position: absolute;
		color: #337ab7;
		right: calc(50% - 24px);
		top: calc(50% - 31px);
	}
  .input-group-addon {
    padding: 5px 5px;
    font-size: 12px;
  }
</style>
<?php $nopoto = site_url('assets/images/no_photo_produk.png'); ?>
<form id="form-detail">
	<div class="box-body form-horizontal">

      <div class="row no-margin">
        <div class="form-group col-sm-5">
          <label class="col-sm-2 control-label text-left">Nomor TT</label>
          <div class="col-sm-10">
            <input type="text" <?= $mode==1?"readonly":"" ?> class="form-control input-sm" name="POANo" id="POANo" placeholder="ISI NOMOR PO DISINI" value="<?php echo $POANo ?>" />
          </div>
          <label class="col-sm-2 control-label text-left">Nomor PO</label>
          <div class="col-sm-10">
            <input type="text" <?= $mode==1?"readonly":"" ?> class="form-control input-sm" style="margin-top:5px;" name="POANo" id="POANo" placeholder="ISI NOMOR PO DISINI" value="<?php echo substr($POANo,0,(strlen($POANo)>20?30:15)) ?>" />
          </div>

        </div>
        <div class="form-group col-sm-1">
          <label class="checkbox-inline">
            <input type="checkbox" onclick="hitung()" disabled name="pajangan" id="pajangan"  value="Y" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan
          </label>
        </div>
        <div class="form-group col-sm-2">
          <label class="col-sm-5 control-label text-left">Tanggal</label>
          <div class="col-sm-7">
            <input type="text" class="form-control input-sm" readonly name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label class="col-sm-2 control-label text-left text-red">Tgl Approve</label>
            <div class="col-sm-9">
            <div class="input-group" style="width: 100%">
              <div class="input-group-btn" style="width: 93px">
                <input type="text" name="poapptime" readonly class="form-control input-sm text-red" value="<?= $poapptime ?>">
              </div>
              <input type="text" name="poappusr" readonly class="form-control input-sm text-red" value="<?= $poappusr!=""?"Di Approve Oleh: ".$poappusr:"" ?>">
            </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row no-margin">
        <div class="form-group col-sm-5">
          <label class="col-sm-2 control-label text-left">Supplier</label>
          <div class="input-group">
            <div class="input-group-btn" style="width: 100px">
              <input type="text" readonly class="form-control input-sm required" required name="id_sup" id="id_sup" value="<?php echo $SpANo ?>" autocomplete="off">
            </div>
            <input required type="text" class="form-control input-sm required" name="nama_sup" id="nama_sup" readonly value="<?php echo $SpNm ?>">
            <div class="input-group-btn">
              <button type="button" onclick="#" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="col-sm-2">
          <div class="form-group">
            <!-- <label class="col-sm-2 control-label text-left">Status</label>
            <div class="col-sm-9">
              <input type="text" readonly class="form-control input-sm sts" name="po_status" id="po_status" value="<?php echo $status_bm ?>">
            </div> -->
            <label class="col-sm-5 control-label text-left">Status</label>
            <div class="col-sm-7">
              <input type="text" class="form-control input-sm sts" readonly name="po_status" id="po_status"  value="<?php echo $status_bm ?>" />
            </div>
          </div>
        </div>
        <div class="col-sm-2 col-sm-offset-1">
          <div class="form-group">
            <!-- <label class="col-sm-2 control-label text-left">Total</label>
            <div class="input-group">
              <span class="input-group-addon">Rp</span>
              <input type="text" id="total_po" readonly class="form-control input-sm text-right" name="po_total" id="po_total" value="<?= $po_total ?>">
            </div> -->
            <label class="col-sm-5 control-label text-left">Total Rp</label>
              <div class="col-sm-7">
                <input type="text" class="form-control input-sm text-right" id="total_po" readonly name="po_total" id="po_total" value="<?php echo $po_total ?>" />
              </div>
          </div>
        </div>
      </div>

		<div class="nav-tabs-custom" id="po_tab">
	        <ul class="nav nav-tabs">
	          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
	          <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
	          <li class="active"><a href="#tab3" data-toggle="tab" aria-expanded="false">Foto Dokumen Pendukung</a></li>
	        </ul>

        	<div class="tab-content">

          <div class="tab-pane row" style="margin: 0" id="tab1">
            <div class="col-sm-6">
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Sales</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="width:100px">
                      <input type="text" class="form-control input-sm " readonly name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" id="SaANo">
                    </div>
                    <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="#" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label text-left">Gudang</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <div class="input-group-btn" style="width:100px">
                      <input type="text" class="form-control input-sm " readonly name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" id="GdKd">
                    </div>
                    <input type="text" class="form-control input-sm" name="gdnama" value="<?php echo $GdKd!=NULL?$GdNm:'' ?>" id="GdNama" readonly>
                    <div class="input-group-btn">
                      <button type="button" onclick="#" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                  <input type="hidden" name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">
                </div>
              </div>
              <div class="form-group">
               <label class="col-sm-2 control-label text-left">Alamat</label>
               <div class="col-sm-9">
                 <textarea class="form-control input-sm" name="po_alamat" readonly id="gdalamat" rows="3"><?php echo $POAlmt ?></textarea>
               </div>
             </div>
             <div class="form-group">
              <label class="col-sm-2 control-label text-left">Sopir</label>
              <div class="col-sm-9">
                <input type="text" class="form-control input-sm" readonly name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
             <label class="col-sm-2 control-label text-left">Ket Nomor SO</label>
             <div class="col-sm-9">
               <input class="form-control input-sm" name="po_ketso" id="po_ketso" readonly value="<?php echo $POKetRefSO ?>">
             </div>
           </div>
           <div class="form-group">
            <label class="col-sm-2 control-label text-left">Keterangan</label>
            <div class="col-sm-9">
              <textarea class="form-control input-sm" name="po_ket" id="po_ket" readonly rows="3"><?php echo $POKet ?></textarea>
            </div>
          </div>

          <div class="form-group">
            <label class="col-sm-2 control-label text-left">Tag</label>
            <div class="col-sm-9">
              <input type="text" class="form-control input-sm" readonly name="po_tag" id="po_tag" placeholder="Tag" value="<?php echo $POTag ?>" />
            </div>
          </div>
        </div>
      </div>
      <!-- /.tab-pane -->
      <div class="tab-pane row" style="margin: 0" id="tab2">
        <legend>Detail Produk </legend>
      <div style="margin-top:15px;">
        <div class="table-responsive">
          <table class="table table-bordered " id="tbl_produk">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Formula</th>
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Satuan</th>
                <th class="text-center">Seri</th>
                <th class="text-center">%1</th>
                <th class="text-center">%2</th>
                <th class="text-center">%3</th>
                <th class="text-center">Disc Rp</th>
                <th class="text-center">Nett</th>
                <th class="text-center">Qty</th>
                <th class="text-center">BM</th>
                <th class="text-center">Total</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- tab 3 -->
    <div class="tab-pane active row" style="margin: 0" id="tab3">
      <legend>Foto Dokumen :</legend>
      <a href="<?= $folderAll ?>" class="btn btn-sm btn-success"><i class="fa fa-arrow-down"></i>Download All Documents</a>
		<div class="form-group">
			<div class="row roh">
				<div class="col-sm-2">
					<div class="img-container">
						<img width="100%" src="<?=$folder.$TtPO."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
					</div>
          <a href="<?=$folder.$TtPO."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
				</div>	
				<div class="col-sm-2">
					<div class="img-container">
						<img width="100%" src="<?=$folder.$TtInv."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
					</div>
          <a href="<?=$folder.$TtInv."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
				</div>	
				<div class="col-sm-2">
					<div class="img-container">
						<img width="100%" src="<?=$folder.$TtSJ."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
					</div>
          <a href="<?=$folder.$TtSJ."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
				</div>	
				<div class="col-sm-2">
					<div class="img-container">
						<img width="100%" src="<?=$folder.$TtFP."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
					</div>
          <a href="<?=$folder.$TtFP."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
				</div>	
        <div class="col-sm-2">
          <div class="img-container">
            <img width="100%" src="<?=$folder.$TtKwitansi."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
          </div>
          <a href="<?=$folder.$TtKwitansi."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
        </div>  
        <div class="col-sm-2">
          <div class="img-container">
            <img width="100%" src="<?=$folder.$TtBuktiByr."?lastupdate=".$lastupdate?>" onerror="this.onerror=null; this.src='<?=$nopoto?>'" alt="Foto Seri" class="img-thumbnail" onclick="img_box(this)">
          </div>
          <?php 
           // if($TtBuktiByr==''){
              if(cek_akses("tt-6")){
                echo '<a href="#" id="uploadBukti" class="btn btn-block btn-sm btn-warning" data-toggle="modal" data-target="#uploadModal"> <i class="fa fa-arrow-up"></i> Upload </a>';
              }
            if($TtBuktiByr!=''){
          ?>
          <a href="<?=$folder.$TtBuktiByr."?lastupdate=".$lastupdate?>" class="btn btn-block btn-sm btn-primary" target="_blank"><i class="fa fa-arrow-down"></i> Download</a>
            <?php } ?>
        </div>  
			</div>
			<div class="row ror">
				<div class="col-sm-2 foto">
					<div class="img-container">
						<button type="button" class="btn btn-link btn_clrimg"><i class="fa fa-times "></i></button>
						<button type="button" class="btn btn-link btn_addimg"><i class="fa fa-plus "></i></button>
						<img width="100%" src="<?=$nopoto?>" id="PdFoto1" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
						<input type="file" id="foto1" accept="image/*" style="display: none;">
						<input type="hidden" id="foto1changed" value=0>
					</div>
				</div>
				<div class="col-sm-2 foto">
					<div class="img-container">
						<button type="button" class="btn btn-link btn_clrimg" ><i class="fa fa-times "></i></button>
						<button type="button" class="btn btn-link btn_addimg" ><i class="fa fa-plus "></i></button>
						<img width="100%" src="<?=$nopoto?>" id="PdFoto2" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
						<input type="file" id="foto2" accept="image/*" style="display: none;">
						<input type="hidden" id="foto2changed" value=0>
					</div>
				</div>
				<div class="col-sm-2 foto">
					<div class="img-container">
						<button type="button" class="btn btn-link btn_clrimg" ><i class="fa fa-times "></i></button>
						<button type="button" class="btn btn-link btn_addimg" ><i class="fa fa-plus "></i></button>
						<img width="100%" src="<?=$nopoto?>" id="PdFoto3" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
						<input type="file" id="foto3" accept="image/*" style="display: none;">
						<input type="hidden" id="foto3changed" value=0>
					</div>
				</div>
				<div class="col-sm-2 foto">
					<div class="img-container">
						<button type="button" class="btn btn-link btn_clrimg" ><i class="fa fa-times "></i></button>
						<button type="button" class="btn btn-link btn_addimg" ><i class="fa fa-plus "></i></button>
						<img width="100%" src="<?=$nopoto?>" id="PdFoto4" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
						<input type="file" id="foto4" accept="image/*" style="display: none;">
						<input type="hidden" id="foto4changed" value=0>
					</div>
				</div>
        <div class="col-sm-2 foto">
          <div class="img-container">
            <button type="button" class="btn btn-link btn_clrimg" ><i class="fa fa-times "></i></button>
            <button type="button" class="btn btn-link btn_addimg" ><i class="fa fa-plus "></i></button>
            <img width="100%" src="<?=$nopoto?>" id="PdFoto5" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
            <input type="file" id="foto5" accept="image/*" style="display: none;">
            <input type="hidden" id="foto5changed" value=0>
          </div>
        </div>
        <div class="col-sm-2 foto">
          <div class="img-container">
            <button type="button" class="btn btn-link btn_clrimg" ><i class="fa fa-times "></i></button>
            <button type="button" class="btn btn-link btn_addimg" ><i class="fa fa-plus "></i></button>
            <img width="100%" src="<?=$nopoto?>" id="PdFoto6" class="img-thumbnail" onclick="$(this).closest('.img-container').find('input[type=file]').click()" onerror="this.onerror=null; this.src='<?=$nopoto?>'">
            <input type="file" id="foto6" accept="image/*" style="display: none;">
            <input type="hidden" id="foto6changed" value=0>
          </div>
        </div>
			</div>
			<div class="row">
				<div class="col-sm-2"><center>PO</center></div>
				<div class="col-sm-2"><center>Invoice</center></div>
				<div class="col-sm-2"><center>SJ</center></div>
        <div class="col-sm-2"><center>FP</center></div>
        <div class="col-sm-2"><center>Kwitansi</center></div>
				<div class="col-sm-2"><center>Bukti Bayar</center></div>
			</div>
		</div>
    </div>
        	</div>
		</div>


	</div>
	<div class="box-footer roh">
		<b><?php echo $TtLsUsr ?> | <?php echo $TtTgl ?></b>
	</div>
</form>
<input type="hidden" id="last_po">
<input type="hidden" id="isedit" value=0>
<input type="hidden" id="valid_po" value=0>

<div id="img_box"></div>
<!-- Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="uploadModalLabel">Upload Bukti Bayar</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="upBukti" name="upBukti" action="<?php echo base_url('tagihan/uploadbuktibayar'); ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
              <img style="max-width: 100%;height:auto;margin-bottom:5px;" id="output"/>
            <input type="file" id="file" name="file" accept="image/png, image/jpeg, application/pdf" onchange="loadFile(event)">
        </div>
        <div class="modal-footer">
          <input type="hidden" name="idKB" id="idKB" value="<?php echo $POANo ?>" />
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script src="<?php echo site_url("assets/dist/js/img_box.js") ?>"></script>
<script>

  <?php 
    if(!empty($this->input->get('gup'))){

      echo 'showMsg("Peringatan","Gagal upload bukti bayar")';
    }
     if(!empty($this->input->get('sup'))){
      echo 'showMsg("Informasi","Sukses upload bukti bayar")';
    }
  ?>

  <?php if($TtBuktiByr==''){ ?>
    var loadFile = function(event) {
      var output = document.getElementById('output');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    };
  <?php } ?>

	load_imgbox()
	<?php if ($POANo!="") { ?>
		get_detail_po("<?= $POANo ?>")
	<?php } ?>
	<?php if($mode==1) { ?> //ro
		$('.rod').attr('disabled', true)
		$('.roh').show()
		$('.ror').hide()
	<?php } else { ?> //rw
		$('.rod').removeAttr('disabled')
		$('.roh').hide()
		$('.ror').show()
		if($("#POANo").val().trim()!='') {
			$('#POANo').attr('disabled', true)
		} else {
			$('#POANo').focus()
		}
		tampilFoto($('#foto1'), '<?=$folder.$TtPO."?lastupdate=".$lastupdate?>')
		tampilFoto($('#foto2'), '<?=$folder.$TtInv."?lastupdate=".$lastupdate?>')
		tampilFoto($('#foto3'), '<?=$folder.$TtSJ."?lastupdate=".$lastupdate?>')
		tampilFoto($('#foto4'), '<?=$folder.$TtFP."?lastupdate=".$lastupdate?>', false)
	<?php } ?>

	$('.btn_clrimg').hide()
	
	$('button.btn_clrimg').click(function() {
		$(this).closest('.col-sm-2').find("input[type=file]").val(null)
		$(this).closest('.col-sm-2').find('img').attr('src', site+'assets/images/no_photo_produk.png')
		$(this).closest('.col-sm-2').find('.btn_clrimg').hide()
		$(this).closest('.col-sm-2').find('.btn_addimg').show()
		$(this).closest('.col-sm-2').find("input[type=hidden]").val(1)
	})

	$('#POANo').autocomplete({
		serviceUrl: site+'tagihan/get_po',
		autoSelectFirst:true,
		onSelect: function (data){
			$('#POANo').val(data.id);
			$('#id_sup').val(data.spano);
			$('#nama_sup').val(data.spnama);
			$('#total_po').val(data.total);
			$('#po_ket').val(data.poket);
			$('#po_status').val(data.status);
			$('#SaANo').val(data.SaANo);
			$('#SaNm').val(data.SaNm);
			$('#GdKd').val(data.GdKd);
			$('#gdnama').val(data.GdNm);
			$('#gdalamat').val(data.poalamat);
			$('#po_sopir').val(data.sopir);
			$('#po_ketso').val(data.poketso);
			$('#po_tag').val(data.potag);
			$('#pajangan').attr('checked',data.POstPj=='Y');
			get_detail_po(data.id);
		}
	});

	function get_detail_po(poano) {
		$.ajax({
			url: site+"tagihan/get_detail_po",
			type: "post",
			data : {'id':$('#POANo').val()}
		})
		.done(function(data) {
			$("#tbl_produk>tbody").html(data)
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}

	function readFile(a) {
		if(a.files && a.files[0]) {
			var FR = new FileReader()
			FR.addEventListener("load", function(e) {
				$(a).closest('.col-sm-2').find('input[type="hidden"]').val(1)
				$(a).closest('.col-sm-2').find('img').attr('src', e.target.result)
				$(a).closest('.col-sm-2').find('img').load(function() {
					if ($(a).closest('.col-sm-2').find('img').attr('src')!=site+'assets/images/no_photo_produk.png') {
						$(a).closest('.col-sm-2').find('.btn_clrimg').show()
						$(a).closest('.col-sm-2').find('.btn_addimg').hide()
					}
				})
			})
			FR.readAsDataURL( a.files[0] )
		}
	}

	function tampilFoto(a, b, c=true) {
		$(a).closest('.col-sm-2').find('img').attr('src', b)
		$(a).closest('.col-sm-2').find('img').load(function() {
			if($(a).closest('.col-sm-2').find('img').attr('src')!=site+'assets/images/no_photo_produk.png') {
				$(a).closest('.col-sm-2').find('.btn_clrimg').show()
				$(a).closest('.col-sm-2').find('.btn_addimg').hide()
			}
		})
	}

	$("input[type=file]").change(function(e) {
		readFile(e.target)
	})
</script>
