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

				<h2 style="text-transform: uppercase;"><b>Pencapaian Periode Ini</b></h2>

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

					<td class="center"><b>Divisi</b></td>

				</tr>

				<?php foreach ($data['div'] as $r) { ?>

					<tr><td><?= $r['KtgNm'] ?></td></tr>

				<?php } ?>

			</thead>

			<tbody>

			</tbody>

		</table>

	</div>



	<div class="container-right">

		<div class="table-responsive">

			<table class="tabel" id="tabel_excel">

				<thead>

					<tr class="garis-atas garis-bawah">

						<?php foreach ($data['tgls'] as $r) {

							$bg = $r==date('Ymd')?"bg-red":"";

							?>

							<td class="right <?= $bg ?>"><b><?= tgl($r) ?></b></td>

						<?php } ?>

					</tr>

					<?php foreach ($data['div'] as $r) { ?>

						<tr>

							<?php foreach ($data['tgls'] as $s) { ?>

								<td class="right" id="<?=$r['KtgANo']?>-<?=$s?>">0</td>

							<?php } ?>

						</tr>

					<?php } ?>

				</thead>

				<tbody>



				</tbody>

			</table>

		</div>

	</div>





</body>



<script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>

<!-- <script src="<?php echo site_url('assets/plugins/chartjs/samples/utils.js') ?>"></script> -->

<script type="text/javascript">

	var locale = "en-US";

	var site   = "<?php echo site_url(); ?>";

	var ymd    = '<?=end($data['tgls'])?>'

	var ym     = ymd.substring(0, 6)

	var d      = parseInt(ymd.substring(6, 8))



	$(function() {

		$('.table-responsive').scrollLeft($('#tabel_excel').width())



		loadPencapaian()

	})



	function rp(nom) {

		nm = isNaN(parseFloat(nom))?0:parseFloat(nom);

		if (nm==0) {

			return "0";

		} else {

			nm = nm.toLocaleString(locale, {minimumFractionDigits: 2});

			ex = nm.split(".");

			if (ex[1]=="00") {

				return ex[0];

			} else {

				return nm;

			}

		}

	}



	const loadPencapaian = async () => {

		// console.log

		if(d>0) {

			dd = (''+d).length==1 ? '0'+d : d

			let res = await $.ajax({

				url : site+"home/get_penc/"+ym+dd,

				type: "get"

			})

			res = JSON.parse(res)

			for (i=0; i<res.length; i++) {

				$('#'+res[i]['id']).html(res[i]['value'])

				// text += cars[i] + "<br>";

			}

			d = d-1

			loadPencapaian()

			// alert()

		}

	}



</script>

</html>