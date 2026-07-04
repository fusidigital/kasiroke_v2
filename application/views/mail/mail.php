<style type="text/css">
.hide{
	display: none;
}
.pagination{
	margin: 0 -2px;
	font-size: 11px;
}
.pagination>li>a, .pagination>li>span{
	margin-left: -5px;
	padding: 5px 11px;
}
.pagination>li>a>.fa{
	display: none;
}
.pagination>li.terkirim>a>.fa{
	display: initial;
}
.well>.checkbox>.badge{
	display: none;
}
.well>.checkbox.terkirim>.badge.success{
	display: initial;
}
.well>.checkbox.error>.badge.error{
	display: initial;
}
.well>.checkbox.loading>.badge.loading{
	display: initial;
}
span.nomor{    
	width: 32px;
	display: inline-block;
	text-align: right;
}

#ifmail td {
	padding: 0;
	border: none;
}

.note-editor.note-frame{
	margin: -20px;
    border-radius: 0;
    border: none;
}

tr:nth-child(even) {
    background-color: initial; 
  }

#gg_container>div{
	display: none;
}

 #gg_container:hover>div{
 	display: block;
 }
</style>

<div class="content-wrapper" style="background: #dde2e2;">
	<section class="content-header">
		<h1>
			Kirim Email Masal
		</h1>

		<ol class="breadcrumb">
			<li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="<?php echo site_url('mail') ?>"> E-mail</a></li>
		</ol>
	</section>
	<section class="content">
		<form method="POST" action="<?php echo base_url()."mail/send" ?>">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h3 class="panel-title">Kirim Email</h3>
				</div>
				<div class="panel-body">
					<div class="col-sm-8">
						<div class="form-group">
							<label>Subject</label>
							<input type="text" name="subject" class="form-control" id="email_subject">
						</div>
						<div class="form-group">
							<label>Isi pesan</label>
							<div class="text-center" style="position: absolute; width: 100%; margin-top: 10px;">
								<button type="button" id="btn_edit" class="btn btn-success btn-sm" onclick="edit_pesan()" style="display: none;">Edit</button>
								<button type="button" id="btn_simpan" class="btn btn-primary btn-sm" onclick="simpan_pesan()">Simpan</button>
							</div>
							<div id="ifmail" style="padding: 50px 0; background-color: #ddd;">
							</div>
						</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group">
						<label>Tanggal</label>
						<input type="text" name="tgl" class="form-control" value="<?php echo date('d-m-Y') ?>" readonly>
					</div>
					<div class="form-group">
						<label>Kirim Kepada</label>
						<select class="form-control" name="opsi_kirim" onchange="pilih()" id="opsi_kirim">
							<option value="pilih">Pilih dari daftar kontak</option>
							<option value="100">100 kontak dibawah ini</option>
							<option value="all">Semua kontak (<?php echo count($kontak)." Email"; ?>)</option>
						</select>
					</div>
					<div class="form-group">
						<div class="col-sm-12 text-center" style="margin-bottom: 15px">
							<div class="pagination">
								<li class=""><a href="javascript:void(0);" onclick="goto_page(1)">First</a></li>
								<li class="hide"><a href="javascript:void(0);" onclick="goto_page(page-1)">Prev</a></li>
								<?php 
								$perpage = 100;
								$total_page = ceil(count($kontak)/$perpage);
								for ($i=1; $i <= $total_page; $i++):
									?>
									<li class="page-no hide"><a href="javascript:void(0);" onclick="goto_page(<?php echo $i ?>)"><?php echo $i ?><i class="fa fa-check"></i></a></li>
								<?php endfor ?>
								<li class="hide"><a href="javascript:void(0);" onclick="goto_page(page+1)">Next</a></li>
								<li class=""><a href="javascript:void(0);" onclick="goto_page(<?php echo $total_page ?>)">Last</a></li>
								<li class="active"><a><?php echo count($kontak) ?> Email</a></li>
							</div>
						</div>
						<div class="well well-sm" id="ckemail" style=" height: 400px;overflow-y: scroll; margin-bottom: 5px">
							<?php $i=0; foreach ($kontak as $mail): $i++; ?>
							<div class="checkbox hide">
								<span class="nomor"><?php echo $i ?></span>
								<label>
									<input type="checkbox" name="email[]" value="<?php echo $mail->email ?>" onclick="hitung_email()"><?php echo $mail->email ?>
								</label>
								<span class="badge loading pull-right"><i class="fa fa-spinner fa-pulse fa-fw"></i></span>
								<span class="badge success label-success pull-right"><i class="fa fa-check fa-fw"></i></span>
								<span class="badge error label-danger pull-right"><i class="fa fa-warning fa-fw"></i></span>
							</div>
						<?php endforeach ?>
					</div>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-success" id="btnkirim" disabled onclick="init_kirim();">Kirim <span id="jml_email"></span></button>
				</div>
			</div>
		</div>
	</div>
</form>
</section>
</div>

<script type="text/javascript">
	var page = 1;
	var perpage = 100;
	var display_page = 2;

	window.onload = function() {
		load_tmp();
		goto_page(page);
	}

	function load_tmp() {
		$.ajax({
			method: "POST",
			url: "<?php echo base_url(); ?>mail/tmp_broadcast",
			success: function(data){
				document.getElementById('ifmail').innerHTML=data;
  				document.getElementById("inp").addEventListener("change", readFile);
  				$(".summernote").summernote({
  					toolbar: [
				    ['style', ['style','bold', 'italic', 'underline', 'clear']],
				    ['fontsize', ['fontname','fontsize']],
				    ['color', ['color']],
				    ['para', ['ul', 'ol', 'paragraph']],
				    ['act', ['undo', 'redo']]
				  ]
  				});
			},
			error: function(jqXHR, exception)
			{
				if (exception!="abort") {
					toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
				}
			}
		});
	}

	function edit_pesan() {
		psn_text = $("#pesan_container").html();
		$("#pesan_container").html('<textarea class="form-control summernote"></textarea>');
		$(".summernote").html(psn_text);
		$(".summernote").summernote({
			toolbar: [
			    ['style', ['style','bold', 'italic', 'underline', 'clear']],
			    ['fontsize', ['fontname','fontsize']],
			    ['color', ['color']],
			    ['para', ['ul', 'ol', 'paragraph']],
			    ['act', ['undo', 'redo']]
			  ]
		});
		$("#btn_edit").hide();	
		$("#btn_simpan").show();
				$("#gg_container div").show();
				$("#gg_container span").show();
	}

	function simpan_pesan(aksi) {
		var dtfile = new FormData();
	    dtfile.append('userfile', $('#inp')[0].files[0]);
	    $.ajax({
	      url: "<?php echo base_url(); ?>mail/upload_banner",
	      cache: false,
	      contentType: false,
	      processData: false,
	      method: 'POST',
	      type: 'POST',
	      data: dtfile,
	      beforeSend: function() {
	        $("#loading").show();
	      }
	    })
	    .done(function (data){
		    $("#loading").hide();
	    	dt = data.split("|");
	    	if (dt[0].trim()=="OK") {
	    		$("#img").attr("src",dt[1].trim());
				psn_text = $('.summernote').summernote('code');
				$(".summernote").remove();
				$(".note-editor").remove();
				$("#pesan_container").html(psn_text);
				$("#btn_edit").show();	
				$("#btn_simpan").hide();
				$("#gg_container div").hide();
				$("#gg_container span").hide();
				if (aksi!=undefined) {
					aksi();
				}
		    } else {
	      		showMsg("Peringatan",dt[1].trim());
		    }
	    })
	    .fail(function (jqXHR, textStatus, errorThrown){
	      $("#loading").hide();
	      console.error("The following error occurred: "+textStatus, errorThrown);
	      console.log(jqXHR.responseText);
	      showMsg("Peringatan",jqXHR.responseText);
	    });
	}

	function open_file() {
		document.getElementById("inp").click()
	}

	function readFile() {
		if (this.files && this.files[0]) {
		  var FR= new FileReader();
		  FR.addEventListener("load", function(e) {
		    document.getElementById("img").src       = e.target.result;
		  }); 
		  FR.readAsDataURL( this.files[0] );
		}
	}

	function goto_page(pg) {
		if(pg<1) pg = 1;
		$("#ckemail .checkbox").addClass("hide");
		mail = $("#ckemail").find(".checkbox");
		for (var i = (pg-1)*100; i < ((pg-1)*100)+perpage; i++) {
			$(mail[i]).removeClass("hide");
		}
		page = pg;
		pageno = $(".pagination .page-no");
		$(pageno).removeClass("active");
		$(pageno[pg-1]).addClass("active");

		$(pageno).addClass("hide");
		for (var i = pg-display_page-1; i < pg+display_page; i++) {
			$(pageno[i]).removeClass("hide");
		}
		pilih();
	}

	function hitung_email() {
		mail = $("#ckemail input[type=checkbox]:checked");
		if (mail.length>0) {
			$("#btnkirim").prop("disabled",false);
			$("#jml_email").html("ke "+mail.length+" email");
		} else {
			$("#btnkirim").prop("disabled",true);
			$("#jml_email").html("");
		}
	}

	var ie=0;
	var ajax_kirim;
	var mail;
	function init_kirim() {
		ie=0;
		mail = $(".well .checkbox");
		$(mail).removeClass("terkirim");
		simpan_pesan(kirim);
	}

	function kirim() {
		subject = $("#email_subject").val();
		pesan = $("#ifmail").html();
		ck = $(mail[ie]).find("input[type=checkbox]");
		if($(ck).is(":checked")){
console.log(pesan);
			email = $(ck).val();
			ajax_kirim = $.ajax({
				method: "POST",
				url: "<?php echo base_url(); ?>mail/send_mail",
				data: { email: email, subject: subject, pesan: pesan},
				beforeSend: function(){
					$(mail[ie]).removeClass("terkirim");
					$(mail[ie]).removeClass("error");
					$(mail[ie]).addClass("loading");
				},
				success: function(data){
					if (data==1) {
						$(mail[ie]).removeClass("loading");
						$(mail[ie]).removeClass("error");
						$(mail[ie]).addClass("terkirim");

					} else {
						$(mail[ie]).removeClass("loading");
						$(mail[ie]).removeClass("terkirim");
						$(mail[ie]).addClass("error");
						console.log(ie+": "+data);
					}

					ie++;
					if (ie<mail.length) {
						kirim();
					}
				},
				error: function(jqXHR, exception)
				{
					if (exception!="abort") {
						toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
					}
					$(mail[ie]).removeClass("loading");
					$(mail[ie]).removeClass("terkirim");
					$(mail[ie]).addClass("error");
					console.log(ie+": "+data);
					ie++;
					if (ie<mail.length) {
						kirim();
					}
				}
			});
		} else {
			ie++;
			if (ie<mail.length) {
				kirim();
			}
		}
	}

	function pilih() {
		var pilih = $("#opsi_kirim").val();
		if (pilih=="all") {
			$("#ckemail input[type=checkbox]").prop("checked", true);
		} else if(pilih=="100"){
			$("#ckemail input[type=checkbox]").prop("checked", false);
			cek =$("#ckemail input[type=checkbox]");
			for (var i = (page-1)*100; i < ((page-1)*100)+perpage; i++) {
				$(cek[i]).prop("checked", true);
			}
		} else {
			$("#ckemail input[type=checkbox]").prop("checked", false);
		}
		hitung_email();
	}


</script>
