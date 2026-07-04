<html style="padding:10px;">

<head>

	<style type="text/css">

		.table-responsive {

			width: 100%;

			margin-bottom: 15px;

			overflow-y: hidden;

			-ms-overflow-style: -ms-autohiding-scrollbar;

		}

		.table-responsive {

			min-height: .01%;

			overflow-x: auto;

		}

		.table-responsive>.table-bordered {

			border: 0;

			margin-bottom: 0;

		}

		.container-left {

			float: left;

			width: 200px;

			box-shadow: 2px 0px 7px -7px black;

		}

		.container-right {

			float: left;

			width: calc(100% - 200px);

		}

	</style>

</head>

<body>

	<table class="tabel" style="border: none;">

		<tr>

			<td colspan="1">

				<h2 style="text-transform: uppercase;"><b>Omzet Per Department Hari Ini (Dalam Ribuan)</b></h2>

			</td>

			<td colspan="1" style="text-align: right; vertical-align:top;">

				<h4 class="red span1 font18"><?= getconfig('nmpt') ?></h4>

				<h4 class="red span1">YOGYAKARTA</h4>

			</td>

		</tr>

	</table>

	<div class="container-left">

		<table class="tabel">

			<thead>

				<tr class="garis-atas garis-bawah">

					<td class="center"><b>Department</b></td>

				</tr>

			</thead>

			<tbody>

				<?php foreach ($data['omzet'] as $k => $v) { ?>

					<tr>

						<td nowrap><b><?=$v['KtgNm']?></b></td>

					</tr>

				<?php } ?>

			</tbody>

		</table>

	</div>

	<div class="container-right">

		<div class="table-responsive">

			<table class="tabel" id="tabel_excel">

				<thead>

					<tr class="garis-atas garis-bawah">

						<?php foreach ($data['tgl'] as $row): 

							$bg = $row->tgl==date('Ymd')?"bg-red":"";

							?>

							<td class="right <?= $bg ?>"><b><?= tgl($row->tgl) ?></b></td>

						<?php endforeach ?>

					</tr>

				</thead>

				<tbody>

					<?php foreach ($data['omzet'] as $k => $v) { ?>

						<tr>

							<?php foreach ($data['tgl'] as $row): 

								$bg = $row->tgl==date('Ymd')?"bg-red":"";?>

								<td class="right <?= $bg ?>"><?= rupiah($v[$row->tgl]/1000) ?></td>

							<?php endforeach ?>

						</tr>

					<?php } ?>

				</tbody>

			</table>

		</div>

	</div>



<!-- 	<h2 style="text-align:center; margin-bottom: 0; margin-top: 20px">

		Grafik Omzet Perhari Bulan <?= date('M Y') ?>

	</h2>

	<div id="chart_container" class=".img-responsive" style="padding: 10px; background: #fff; min-height: 550px;">

		<div id="loading" style="display:none;

		position: absolute;

		width: 100%;

		background: #99999961;

		left: 0;

		text-align: center;

		padding-top: 120px;

		padding-bottom: 120px;">

		<img src="<?php echo base_url().'assets/imageupload/img/loading.gif' ?>"/>

	</div>

	<canvas id="chart"></canvas>

</div>

-->

</body>



<script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>

<script src="<?php echo site_url('assets/plugins/chartjs/dist/Chart.min.js') ?>"></script>

<script src="<?php echo site_url('assets/plugins/chartjs/samples/utils.js') ?>"></script>

<script type="text/javascript">



	// var locale = "en-US";

	// var site = "<?php echo site_url(); ?>";

	// var ctx = document.getElementById('chart').getContext('2d');

	// var chart;



	$(function() {

		$('.table-responsive').scrollLeft($('#tabel_excel').width());

	});	



	// function rp(nom) {

	// 	nm = isNaN(parseFloat(nom))?0:parseFloat(nom);

	// 	if (nm==0) {

	// 		return "0";

	// 	} else {

	// 		nm = nm.toLocaleString(locale, {minimumFractionDigits: 2});

	// 		ex = nm.split(".");

	// 		if (ex[1]=="00") {

	// 			return ex[0];

	// 		} else {

	// 			return nm;

	// 		}

	// 	}

	// }



	// $(function() {

	// 	init_chart();

	// });



	// function init_chart() {

	// 	if (chart!=undefined) {

	// 		chart.data.datasets = [];

	// 		chart.data.labels = [];

	// 		chart.update();

	// 	} else {

	// 		var config = {

	// 			type: 'bar',

	// 			data: null,

	// 			options: {

	// 				aspectRatio:2,

	// 				responsive: true,

	// 				tooltips: {

	// 					mode: 'index',

	// 					intersect: false,

	// 					callbacks: {

	// 						label: function(tooltipItem,data) {

	// 							return data.datasets[tooltipItem.datasetIndex].label + " : " + rp(tooltipItem.value) + "";

	// 						}

	// 					}

	// 				},

	// 				hover: {

	// 					mode: 'nearest',

	// 					intersect: true

	// 				},

	// 				scales: {

	// 					x: {

	// 						display: true,

	// 						scaleLabel: {

	// 							display: true,

	// 							labelString: 'Kategori'

	// 						}

	// 					},

	// 					y: {

	// 						display: true,

	// 						ticks: {

	// 							callback: function(label, index, labels) {

	// 								return rp(label);

	// 							}

	// 						},

	// 						scaleLabel: {

	// 							display: true,

	// 							labelString: 'Jumlah'

	// 						}

	// 					},

	// 					yAxes: [

	// 					{

	// 						ticks: {

	// 							callback: function(label, index, labels) {

	// 								return rp(label);

	// 							}

	// 						},

	// 						scaleLabel: {

	// 							display: false,

	// 							labelString: 'Jumlah'

	// 						}

	// 					}

	// 					]

	// 				}

	// 			}

	// 		};

	// 		chart = new Chart(ctx, config);

	// 	}

	// 	omzet_harian();

	// }



	// function omzet_harian() {

	// 	$.ajax({

	// 		url: site+"home/get_omzet_harian_perdept",

	// 		type: "post",

	// 		beforeSend: function() {

	// 			$('#loading').show();

	// 		}

	// 	}).done(function (data){

	// 		$('#loading').hide();

	// 		dt = JSON.parse(data);

	// 		chart.data = dt;

	// 		chart.config.type = "line";

	// 		chart.options.legend.display=true;

	// 		chart.options.multiTooltipTemplate = "<%=datasetLabel%> XXX : <%= value %> achieved";

	// 		chart.update();

	// 	}).fail(function (jqXHR, textStatus, errorThrown){

	// 		$('#loading').hide();

	// 		console.error("The following error occurred: "+textStatus, errorThrown);

	// 		console.log(jqXHR.responseText);

	// 	});

	// }

</script>

</html>