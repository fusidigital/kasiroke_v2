<script src="<?php echo site_url('assets/plugins/chartjs/dist/Chart.min.js') ?>"></script>
<script src="<?php echo site_url('assets/plugins/chartjs/samples/utils.js') ?>"></script>
<div class="content-wrapper" style="background: #dde2e2;">
	<section class="content-header" style="padding-top: 10px;padding-bottom: 10px;">
		<h1 id="chart_title">
			Laporan Chart
		</h1>
	</section>
	<section class="content" style="min-height: 100vh; margin-top: 0px;">
		<div class="">
			<div class="col-sm-2" style="margin-top: 0px;position: fixed;">
				<button id="btnback" class="btn btn-danger btn-sm" style="margin-bottom: 7px; display: none;"><i class="fa fa-arrow-left"></i> Kembali</button>
				<div id="menu">
					<div class="list-group">
						<a href="#budget_tahunan" class="list-group-item list-group-item-action">Budget Tahunan</a>
						<a href="#budget_bulanan" class="list-group-item list-group-item-action">Budget Bulanan</a>
						<a href="#budget_harian" class="list-group-item list-group-item-action">Budget Harian</a>
						<a href="#omzet_bulanan" class="list-group-item list-group-item-action">Omzet Bulanan</a>
						<a href="#omzet_harian" class="list-group-item list-group-item-action">Omzet Harian</a>
					</div>
				</div>
				<div id="filter" style="display: none;padding: 10px;background: #fff;">
					<div class="filter filter_budget_tahunan" style="display: none;margin-bottom: 10px">
						<div class="input-group">
							<input type="text" name="cariAcp_thn" id="cariAcp_thn" class="form-control input-sm" placeholder="Cari Akun Perkiraan">
							<div class="input-group-btn">
								<button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
							</div>
						</div>
						<select class="form-control input-sm" id="cbPeriode" name="periode" style="margin-top: 10px;">
							<?php 
							for ($i=date('Y'); $i > date('Y')-10; $i--) { 
								echo "<option value='$i'>Periode $i</option>";
							}
							?>
						</select>
						<button class="btn btn-sm btn-danger btn-block" id="btnSelectAll_thn" style="margin-top: 10px;">Select All</button>
						<div class="acp-container" style="height: calc(100vh - 259px); overflow: auto; margin-top: 10px;">
							<?php $i=0; $ck = "checked"; foreach ($acp as $row): $i++; if($i>10){$ck="";} ?>
							<div class="checkbox">
								<label><input type="checkbox" name="acp[<?php echo $i ?>]" value="<?php echo $row->AcPKd ?>" <?php echo $ck ?>><?php echo $row->AcPNm ?></label>
							</div>
						<?php endforeach ?>
						</div>
					</div>
					<div class="filter filter_budget_bulanan" style="display: none;margin-bottom: 10px">
						<div class="input-group">
							<input type="text" name="cariAcp" id="cariAcp" class="form-control input-sm" placeholder="Cari Akun Perkiraan">
							<div class="input-group-btn">
								<button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
							</div>
						</div>
						<select class="form-control input-sm" id="cbblnPeriode" name="cbblnPeriode" style="margin-top: 10px;">
							<?php 
							for ($i=date('Y'); $i > date('Y')-10; $i--) { 
								echo "<option value='$i'>Periode $i</option>";
							}
							?>
						</select>
						<button class="btn btn-sm btn-danger btn-block" id="btnSelectAll" style="margin-top: 10px;">Select All</button>
						<div class="acp-container" style="height: calc(100vh - 259px); overflow: auto; margin-top: 10px;">
							<?php $i=0; $ck = "checked"; foreach ($acp as $row): $i++; if($i>10){$ck="";} ?>
							<div class="checkbox">
								<label><input type="checkbox" name="acp[<?php echo $i ?>]" value="<?php echo $row->AcPKd ?>" <?php echo $ck ?>><?php echo $row->AcPNm ?></label>
							</div>
						<?php endforeach ?>
						</div>
					</div>
					<div class="filter filter_budget_harian" style="display: none;margin-bottom: 10px">
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Dari Tgl : </span>
							<input type="text" name="tgl1" class="form-control input-sm date" autocomplete="off">
						</div>
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Sampai : </span>
							<input type="text" name="tgl2" class="form-control input-sm date" autocomplete="off">
						</div>
						<div class="input-group" style="margin-bottom: 8px">
							<input type="text" name="cariAcp_hr" id="cariAcp_hr" class="form-control input-sm" placeholder="Cari Akun Perkiraan">
							<div class="input-group-btn">
								<button class="btn btn-default btn-sm"><i class="fa fa-search"></i></button>
							</div>
						</div>
						<button class="btn btn-sm btn-danger btn-block" id="btnSelectAll" style="margin-top: 10px;">Select All</button>
						<div class="acp-container" style="height: calc(100vh - 302px); overflow: auto; margin-top: 10px;">
							<?php $i=0; $ck = "checked"; foreach ($acp as $row): $i++; if($i>10){$ck="";} ?>
							<div class="checkbox">
								<label><input type="checkbox" name="acp[<?php echo $i ?>]" value="<?php echo $row->AcPKd ?>" <?php echo $ck ?>><?php echo $row->AcPNm ?></label>
							</div>
							<?php endforeach ?>
						</div>
					</div>

					<div class="filter filter_omzet_bulanan" style="display: none;margin-bottom: 10px">
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Dari Tgl : </span>
							<input type="text" name="tgl1" class="form-control input-sm date" autocomplete="off">
						</div>
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Sampai : </span>
							<input type="text" name="tgl2" class="form-control input-sm date" autocomplete="off">
						</div>
					</div>

					<div class="filter filter_omzet_harian" style="display: none;margin-bottom: 10px">
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Dari Tgl : </span>
							<input type="text" name="tgl1" class="form-control input-sm date" autocomplete="off">
						</div>
						<div class="input-group" style="margin-bottom: 8px">
							<span class="input-group-addon" style="
    border: 1px solid #a7a7a7;
    border-radius: 8px 0 0 8px;
    border-right: none;
    width: 74px;
    text-align: left;
    font-size: 12px;
    padding-left: 8px;
    background-color: #f4f4f4;
    padding-right: 8px;">Sampai : </span>
							<input type="text" name="tgl2" class="form-control input-sm date" autocomplete="off">
						</div>
					</div>
				<button class="btn btn-success btn-block" id="btnchart">Tampilkan Chart</button>
			</div>
		</div>
		<div class="col-sm-10" style="margin-left: 16.66666666666666666667%;">
			<div id="chart_container" class=".img-responsive" style="padding: 10px; padding-top: 30px; background: #fff; min-height: 550px; box-shadow: 0px 0px 10px -1px #000">
				<canvas id="chart"></canvas>
			</div>
		</div>
	</div>
</section>
</div>

<script type="text/javascript">	
	var site = "<?php echo site_url(); ?>";
	var ctx = document.getElementById('chart').getContext('2d');
	var chart;

	$(document).ready(function() {
		init_chart();
	});

	function init_chart() {
		if (chart!=undefined) {
			chart.data.datasets = [];
			chart.data.labels = [];
			chart.update();
		} else {
			var config = {
				type: 'bar',
				data: null,
				options: {
					aspectRatio:2,
					responsive: true,
					tooltips: {
						mode: 'index',
						intersect: false,
				        callbacks: {
				            label: function(tooltipItem,data) {
				                return data.datasets[tooltipItem.datasetIndex].label + " : " + rp(tooltipItem.value) + "";
				            }
				        }
					},
					hover: {
						mode: 'nearest',
						intersect: true
					},
					scales: {
						x: {
							display: true,
							scaleLabel: {
								display: true,
								labelString: 'Kategori'
							}
						},
						y: {
							display: true,
							ticks: {
			                    callback: function(label, index, labels) {
			                        return rp(label);
			                    }
			                },
							scaleLabel: {
								display: true,
								labelString: 'Jumlah'
							}
						},
						yAxes: [
				            {
				                ticks: {
				                    callback: function(label, index, labels) {
				                        return rp(label);
				                    }
				                },
				                scaleLabel: {
				                    display: false,
				                    labelString: 'Jumlah'
				                }
				            }
				        ]
					}
				}
			};
			chart = new Chart(ctx, config);
		}
	}

	$("#btnback").click(function() {
		$(this).closest('.col-sm-2').css('margin-top','0px');
		$(this).hide();
		$('.list-group>a').removeClass('active');
		$("#chart_title").text("Laporan Chart");
		init_chart();
		$("#filter").hide();
		$("#filter>*").hide();
		$("#filter>#btnchart").hide();
		$("#menu").show();
	});

	$("#btnSelectAll,#btnSelectAll_thn").click(function() {
		if ($(this).text().trim()=="Select All") {
			$(this).closest("div").find("input[type=checkbox]").prop("checked",true);
			$(this).text("Un Select All");
		} else {
			$(this).closest("div").find("input[type=checkbox]").prop("checked",false);
			$(this).text("Select All");
		}
	});

	$("#cariAcp,#cariAcp_thn,#cariAcp_hr").keyup(function() {
		key = $(this).val();
		cek = $(this).closest('div.filter').find('.acp-container div.checkbox');
		$(this).closest('div.filter').find('.acp-container div.checkbox').hide();
		for (var i = 0; i < cek.length; i++) {
			if($(cek[i]).text().trim().toLowerCase().indexOf(key.trim().toLowerCase()) != -1){
				$(cek[i]).show();
			}
		}
	});

	$('.list-group>a').click(function() {
		$('.list-group>a').removeClass('active');
		$(this).addClass("active");
		$(this).closest('.col-sm-2').css('margin-top','-38px');
		$("#btnback").show();
		$("#menu").hide();
		$("#filter").show();
		$("#filter>#btnchart").show();
		link = $(this).attr('href');
		$("#filter>.filter_"+link.substr(1)).show();
	});

	$("#btnchart").click(function() {
		switch($('.list-group>a.active').attr('href')) {
			case '#omzet_merk':
			$("#chart_title").text("Chart Omzet Per Merk 1 Tahun");
			omzet_merk();
			break;
			case '#budget_tahunan':
			$("#chart_title").text("Chart Penggunaan Budget Tahunan (%)");
			budget_tahunan();
			break;
			case '#budget_bulanan':
			$("#chart_title").text("Chart Penggunaan Budget Bulanan (%)");
			budget_bulanan();
			break;
			case '#budget_harian':
			$("#chart_title").text("Chart Penggunaan Budget Harian (%)");
			budget_harian();
			break;
			case '#omzet_bulanan':
			$("#chart_title").text("Chart Omzet Bulanan");
			omzet_bulanan();
			break;
			case '#omzet_harian':
			$("#chart_title").text("Chart Omzet Harian");
			omzet_harian();
			break;
			default :
			$("#chart_title").text("Laporan Chart");
			break;
		}
	});

	function omzet_merk() {

	}

	function budget_tahunan() {
		dt = {};
		inp = $('.filter_budget_tahunan input, .filter_budget_tahunan select');
		for (var i = 0; i < inp.length; i++) {
			if ($(inp[i]).attr('type')=='checkbox') {
				if ($(inp[i]).is(':checked')) {
					dt[$(inp[i]).attr('name')] = $(inp[i]).val();
				}
			} else {
				dt[$(inp[i]).attr('name')] = $(inp[i]).val();
			}
		}
		console.log(dt);
		$.ajax({
			url: site+"chart/get_budget_tahunan",
			type: "post",
			data:dt
		})
		.done(function (data){
			dt = JSON.parse(data);
			chart.data = dt;
			chart.config.type = "bar";
			chart.options.legend.display=true;
			chart.update();
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}

	function budget_bulanan() {
		dt = {};
		inp = $('.filter_budget_bulanan input, .filter_budget_bulanan select');
		for (var i = 0; i < inp.length; i++) {
			if ($(inp[i]).attr('type')=='checkbox') {
				if ($(inp[i]).is(':checked')) {
					dt[$(inp[i]).attr('name')] = $(inp[i]).val();
				}
			} else {
				dt[$(inp[i]).attr('name')] = $(inp[i]).val();
			}
		}
		$.ajax({
			url: site+"chart/get_budget_bulanan",
			type: "post",
			data: dt,
			beforeSend: function() {
				$('#loading').show();
			}
		})
		.done(function (data){
			$('#loading').hide();
			dt = JSON.parse(data);
			chart.data = dt;
			chart.config.type = "bar";
			chart.options.legend.display=false;
			chart.options.multiTooltipTemplate = "<%=datasetLabel%> XXX : <%= value %>% achieved";
			chart.update();
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			$('#loading').hide();
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}

	function budget_harian() {
		dt = {};
		inp = $('.filter_budget_harian input, .filter_budget_harian select');
		for (var i = 0; i < inp.length; i++) {
			if ($(inp[i]).attr('type')=='checkbox') {
				if ($(inp[i]).is(':checked')) {
					dt[$(inp[i]).attr('name')] = $(inp[i]).val();
				}
			} else {
				dt[$(inp[i]).attr('name')] = $(inp[i]).val();
			}
		}
		$.ajax({
			url: site+"chart/get_budget_harian",
			type: "post",
			data: dt,
			beforeSend: function() {
				$('#loading').show();
			}
		})
		.done(function (data){
			$('#loading').hide();
			dt = JSON.parse(data);
			chart.data = dt;
			chart.config.type = "line";
			chart.options.legend.display=true;
			// chart.options.multiTooltipTemplate = "<%=datasetLabel%> XXX : <%= value %>% achieved";
			chart.update();
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			$('#loading').hide();
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}

	function omzet_bulanan() {
		dt = {};
		inp = $('.filter_omzet_bulanan input, .filter_omzet_bulanan select');
		for (var i = 0; i < inp.length; i++) {
			if ($(inp[i]).attr('type')=='checkbox') {
				if ($(inp[i]).is(':checked')) {
					dt[$(inp[i]).attr('name')] = $(inp[i]).val();
				}
			} else {
				dt[$(inp[i]).attr('name')] = $(inp[i]).val();
			}
		}
		$.ajax({
			url: site+"chart/get_omzet_bulanan",
			type: "post",
			data: dt,
			beforeSend: function() {
				$('#loading').show();
			}
		})
		.done(function (data){
			$('#loading').hide();
			dt = JSON.parse(data);
			chart.data = dt;
			chart.config.type = "line";
			chart.options.legend.display=true;
			chart.options.multiTooltipTemplate = "<%=datasetLabel%> XXX : <%= value %> achieved";
			chart.update();
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			$('#loading').hide();
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}

	function omzet_harian() {
		dt = {};
		inp = $('.filter_omzet_harian input, .filter_omzet_harian select');
		for (var i = 0; i < inp.length; i++) {
			if ($(inp[i]).attr('type')=='checkbox') {
				if ($(inp[i]).is(':checked')) {
					dt[$(inp[i]).attr('name')] = $(inp[i]).val();
				}
			} else {
				dt[$(inp[i]).attr('name')] = $(inp[i]).val();
			}
		}
		$.ajax({
			url: site+"chart/get_omzet_harian",
			type: "post",
			data: dt,
			beforeSend: function() {
				$('#loading').show();
			}
		})
		.done(function (data){
			$('#loading').hide();
			dt = JSON.parse(data);
			chart.data = dt;
			chart.config.type = "line";
			chart.options.legend.display=true;
			chart.options.multiTooltipTemplate = "<%=datasetLabel%> XXX : <%= value %> achieved";
			chart.update();
		})
		.fail(function (jqXHR, textStatus, errorThrown){
			$('#loading').hide();
			console.error("The following error occurred: "+textStatus, errorThrown);
			console.log(jqXHR.responseText);
		});
	}
</script>
