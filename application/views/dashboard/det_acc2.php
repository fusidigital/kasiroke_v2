<html style="padding:10px;">
<head>
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/font-awesome.min.css">
</head>
<body>
	<table class="tabel" id="tabel_excel">
		<thead>
			<tr>
				<td colspan="2">
					<h2 style="text-transform: uppercase;
    float: left;
    margin: 0;
    margin-right: 4px;"><b>Penggunaan Budget</b></h2>
					<div>
						<select name="periode" id="periode" style="font-size: 21px;
    font-weight: bold;
    border: none;
    font-family: "Trebuchet MS", Helvetica, sans-serif;
    margin-top: -1px;" onchange="get_budget()">
							<option value="thn">Tahunan</option>
							<option value="bln">Bulanan</option>
							<option value="hari">Harian</option>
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
				<td colspan="4"></td>
			</tr>
			<tr>
				<td colspan="4"></td>
			</tr>
			<tr class="garis-atas garis-bawah">
				<td class="center"><b>Nama Budget</b></td>
				<td class="right"><b>Penggunaan</b></td>
				<td class="right"><b>Budget</b></td>
				<td class="right"><b>%</b></td>
			</tr>
		</thead>
		<tbody id="tabledata">
			<?php foreach ($data as $k => $v) { ?>
				<tr>
					<td><?=$v['a']?></td>
					<td class="right" nowrap=""><?=$v['used']?></td>
					<td class="right" nowrap=""><?=$v['bdg']?></td>
					<td class="right" nowrap=""><?=$v['c']?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>

  <script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>
	<script type="text/javascript">
		function get_budget() {
			var site = "<?= site_url(); ?>";
			$('#loading').show();
			$.ajax({
				url: site+'home/get_budget',
				type: 'POST',
				dataType: 'html',
				data: {periode: $('#periode').val()},
			})
			.done(function(data) {
				$('#loading').hide();
				$('#tabledata').html(data);
			})
			.fail(function(e) {
				$('#loading').hide();
				console.error(e);
			});
		}
		
	</script>
</body>
</html>