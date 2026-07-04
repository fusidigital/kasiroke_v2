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
</style>

<div class="content-wrapper" style="background: #dde2e2;">
	<section class="content-header">
		<h1>
			Send Email Ulang Tahun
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
					<h3 class="panel-title">Kirim Email <span class="pull-right">Terakhir dikirim tanggal <strong id="last_send"><?php echo date_format(date_create($last_send->tgl),'d/m/Y H:i:s') ?></strong></span></h3>
				</div>
				<div class="panel-body">
					<div class="col-sm-8">
						<div class="form-group">
							<label>Subject</label>
							<input type="text" name="subject" class="form-control" id="email_subject" value="SELAMAT ULANG TAHUN" readonly>
						</div>
						<div class="form-group">
							<label>Isi pesan <span style="font-weight: normal;">Ket. : [NAMA_CUSTOMER] dan [UMUR] otomatis disesuaikan dengan data customer.</span></label>
							<div>
								<iframe src="<?php echo site_url('mail/tmp') ?>" style="
								width: 100%;
							    height: 1000px;
							    overflow: hidden;
							    border: none;
							    background: #eeeeee;
							    padding-top: 30px;"></iframe>
							</div>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="form-group">
							<label>Tanggal</label>
							<input type="text" name="tgl" id="tgl" class="form-control" value="<?php echo date('d/m/Y H:i:s') ?>" readonly>
						</div>
						<div class="form-group">
							<label>Kirim Kepada</label>
							<div class="well well-sm" id="ckemail" style=" height: 500px;overflow-y: scroll; margin-bottom: 15px">
								<?php $i=0; foreach ($kontak as $mail): $i++; ?>
								<div class="checkbox hide">
									<span class="nomor"><?php echo $i ?></span>
									<label>
										<input type="hidden" name="nama[]" class="email_nama" value="<?php echo $mail->nama ?>">
										<input type="hidden" name="umur[]" class="email_umur" value="<?php echo $mail->umur ?>">
										<input type="checkbox" disabled checked name="email[]" value="<?php echo $mail->email ?>" onclick="hitung_email()"><?php echo $mail->email ?>
									</label>
									<span class="badge loading pull-right"><i class="fa fa-spinner fa-pulse fa-fw"></i></span>
									<span class="badge success label-success pull-right"><i class="fa fa-check fa-fw"></i></span>
									<span class="badge error label-danger pull-right"><i class="fa fa-warning fa-fw"></i></span>
								</div>
							<?php endforeach ?>
							</div>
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
		$('.summernote').summernote({
			height: 500,          
			focus: true  
		});
		goto_page(page);
		var date = new Date();
		if(date.getHours() === 8){ // Check the time
			init_kirim();
	    }
	}

	// $(document).ready(function() {
	// 	$('.summernote').summernote({
	// 		height: 500,          
	// 		focus: true  
	// 	});
	// 	goto_page(page);
	// 	var date = new Date();
	// 	if(date.getHours() === 8){ // Check the time
	// 		init_kirim();
	//     }
	// });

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
		//pilih();
	}

	var ie=0;
	var ajax_kirim;
	var mail;
	function init_kirim() {
		ie=0;
		mail = $(".well .checkbox");
		$(mail).removeClass("terkirim");
		kirim();
	}

	function kirim() {
		subject = $("#email_subject").val();
		ck = $(mail[ie]).find("input[type=checkbox]");
		nm = $(mail[ie]).find("input.email_nama");
		um = $(mail[ie]).find("input.email_umur");
		if($(ck).is(":checked")){
			email = $(ck).val();
			nama = $(nm).val();
			umur = $(um).val();
			ajax_kirim = $.ajax({
                method: "POST",
                url: "<?php echo base_url(); ?>mail/send_mail_ultah",
                data: { email: email, subject: subject, nama: nama, umur : umur},
                beforeSend: function(){
                	$(mail[ie]).removeClass("terkirim");
                	$(mail[ie]).removeClass("error");
                   	$(mail[ie]).addClass("loading");
                },
                success: function(data){
                	date = new Date();
                	tgl = date.getDate()+"/"+(date.getMonth()+1)+"/"+date.getFullYear();
                	tgl += " "+date.getHours()+":"+date.getMinutes()+":"+date.getSeconds();
                	$("#last_send").text(tgl);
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

	function refresh_date() {
		$.ajax({
            url: "<?php echo base_url(); ?>mail/get_date",
            success: function(data){
            	$("#tgl").val(data.trim());
            }
        });
	}

	window.setInterval(function(){ // Set interval for checking
	    var date = new Date(); // Create a Date object to find out what time it is
	    if(date.getHours() === 8){ // Check the time
			location.reload();
	    } else {
	    	refresh_date();
	    }
	}, 3600000); // Repeat every 1 hour 3600000
</script>