<div class="row" style="margin: 0 -5px;">
	<div class="col-sm-3">
		<a onclick="show_filter()" class="btn btn-info btn-block btn-sm" id="btn-filter"><i class="fa fa-filter"></i> Filter</a>
	</div>
	<div class="col-sm-3">
		<a onclick="lap_pembukuan2()" class="btn btn-warning btn-block btn-sm"><i class="fa fa-search"></i></a>
	</div>
	<div class="col-sm-3">
		<a onclick="print_ipage()" class="btn btn-primary btn-block btn-sm"><i class="fa fa-print"></i></a>
	</div>
	<div class="col-sm-3">
		<button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" title="Cetak" class="btn btn-danger btn-block btn-sm"><i class="fa fa-file-excel-o"></i></button>
	</div>
</div>

<div class="col-md-12">
	<div class="radio lap">
		<label><input type="radio" onclick="use_filter('Y')" checked="true" name="pembukuan2" value="Buku Besar"> Buku Besar</label><br>
		<label><input type="radio" onclick="use_filter('Y')" name="pembukuan2" value="Neraca Saldo"> Neraca Saldo</label><br>
		<label><input type="radio" onclick="use_filter('Y')" name="pembukuan2" value="Jurnal"> Jurnal</label> <br>
		<label><input type="radio" onclick="use_filter('N')" name="pembukuan2" value="Jurnal Tidak Balance"> Jurnal Tidak Balance</label> <br>
		<label><input type="radio" onclick="use_filter('Y')" name="pembukuan2" value="Daftar Akun Perkiraan"> Daftar Akun Perkiraan</label>
	</div>
</div>

<script type="text/javascript">
	function use_filter(a) {
		if (a=='Y') {
			$('#btn-filter').show();
		} else {
			$('#btn-filter').hide();
		}
	}

	function show_filter() {
		inpmb = $('input[name=pembukuan2]:checked').val();
		$('.filter').hide();
		if (inpmb=='Buku Besar') {
			$('.filter.filter_buku_besar').show();
		} else if (inpmb=='Neraca Saldo') {
			$('.filter.filter_neraca_saldo').show();
		} else if (inpmb=='Jurnal') {
			$('.filter.filter_jurnal').show();
		}
		$('#modal_filter_pmb2').modal('show');
	}

	function lap_pembukuan2() {
		inpmb = $('input[name=pembukuan2]:checked').val();
		namauser = $('#namauser').val();
		tgl1 = $("#pb_tgl1").val();
		tgl2 = $("#pb_tgl2").val();
		cekacc = $('input[name=pb_jns_acp]:checked').val();
		acc    = $("#pb_acp_id").val();
		acs    = $("#pb_acs_id").val();
		acsnm = $("#pb_acs").val();
		acg    = $("#pb_acg_id").val();
		acgnm = $("#pb_acg").val();
		accnm    = $("#pb_acp").val();
		dep = $('input[name=pb_pil_dep]:checked').val();
		bln = $("#pb2_bulan").val();
		thn = $("#pb2_tahun").val();
		perpage = $("#perpage").val();
		page1 = $("#page1").val();
		page2 = $("#page2").val();

		valid = "true";
		if (dep!="all") {
			dep = $('#pb_'+dep+'_id').val();
		}
		if (inpmb=='Buku Besar') {
			var uri = site+"laporan/buku_besar";
			var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cekacc':cekacc, 'acc':acc, 'acs':acs, 'acg':acg, 
			'acsnm':acsnm,'acgnm':acgnm,
			'accnm':accnm, 'dep':dep, 'namauser':namauser};
			if (cekacc=="all") {
				alert('Akun Perkiraan Belum Dipilih');
				valid = false;
				show_filter();
			} 
		} else if (inpmb=='Neraca Saldo') {
			var uri = site+"laporan/neraca_saldo";
			var dat = {'bln':bln, 'thn':thn, 'acc':acc, 'acs':acs, 'acg':acg, 'cekacc':cekacc, 'namauser':namauser};
		} else if (inpmb=='Jurnal') {
			var uri = site+"laporan/jurnal";
			var dat = {'tgl1':tgl1, 'tgl2':tgl2,'cekacc':cekacc, 'acc':acc, 'acs':acs, 'acg':acg, 
			'acsnm':acsnm,'acgnm':acgnm,
			'accnm':accnm, 'dep':dep, 'namauser':namauser};
		} else if (inpmb=='Jurnal Tidak Balance') {
			var uri = site+"laporan/pb2_jurnal_tdk_balance";
			var dat = {};
		} else if (inpmb=='Daftar Akun Perkiraan') {
			var uri = site+"laporan/pb2_akun_perkiraan";
			var dat = {};
		}
		if (valid=="true") {
			$("#loading").show();
			link = uri+"?"+jQuery.param( dat );
			$('#ipage').show();
			$('#page').hide();
			$('#ipage').attr("src",link);
			console.log(link);
			$("#filter_pen").modal('hide');
		}
	}


</script>