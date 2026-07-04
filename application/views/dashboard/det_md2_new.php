<html style="padding:10px;">

<head>

	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/font-awesome.min.css">

	<style>

		h2, #divisi {

			font-size: 16px;

			font-weight: bold;

			border: none;

			font-family: "Trebuchet MS", Helvetica, sans-serif;

			/*margin-top: -1px;*/

			margin-left: -3px;

		}

		h2 {

			text-transform: uppercase;

			float: left;

			margin: 0;

			margin-right: 4px;

		}

	</style>

</head>

<body>

	<table class="tabel" id="tabel_excel">

		<thead>

			<tr>

				<td colspan="2">

					<h2><b>UMUR PRODUK DIVISION</b></h2>

					<div>

						<select name="divisi" id="divisi" onchange="get_slowmo()" style="margin-top: -1px;">

							<?php foreach ($div as $k => $v) { ?>

								<option value="<?=$v['KtgANo']?>"><?=$v['KtgNm']?></option>

							<?php } ?>

						</select>

						<i class="fa fa-spinner fa-spin " id="loading" style="display: none"></i>

					</div>

				</td>

				<td colspan="2" style="text-align: right; vertical-align:top;">

					<h4 class="red span1 font18"><?= getconfig('nmpt') ?></h4>

					<h4 class="red span1">YOGYAKARTA</h4>

				</td>

			</tr>

			<tr>

				<td colspan="3"></td>

			</tr>

			<tr>

				<td colspan="3"></td>

			</tr>

			<tr class="garis-atas garis-bawah">

				<td class="center"><b>Nama Produk</b></td>

				<td class="center"><b>Umur Produk</b></td>

				<td class="center"><b>HPP</b></td>

				<td class="center" colspan="2"><b>Stok</b></td>

			</tr>

		</thead>

		<tbody id="tabledata">

		</tbody>

	</table>



	<script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>

	<script type="text/javascript">

		$(function() {

			// get_slowmo()

		})



		function get_slowmo() {

			var site = "<?= site_url(); ?>";

			$('#loading').show()

			$.ajax({

				url: site+'home/get_slowmo/',

				type: 'POST',

				dataType: 'html',

				data: {division: $('#divisi').val()},

			}).done(function(data) {

				$('#loading').hide();

				$('#tabledata').html(data);

			}).fail(function(e) {

				$('#loading').hide();

				console.error(e);

			});

		}

	</script>

</body>

</html>

