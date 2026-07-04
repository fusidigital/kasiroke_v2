<html style="padding:10px;">
<head>
	<style>
		.tr-data:hover {
			text-decoration: line-through;
			cursor: pointer;
		}
	</style>
</head>
<body>
	<table class="tabel" id="tabel_excel">
		<thead>
			<tr>
				<td colspan="10">
					<div class="kiri">
						<h2 class="span1 font16"><b>PO DENGAN CBD</b></h2>
					</div>
					<div class="right">
						<h2 class="red span1 font18"><?= getconfig('nmpt') ?></h2>
						<h4 class="red span1">YOGYAKARTA</h4>
					</div>
				</td>
			</tr>
			<tr class="garis-atas garis-bawah">
				<td class="center"><b>#</b></td>
				<td class="center"><b>No. PO</b></td>
				<td><b>Supplier</b></td>
				<td class="right"><b>Total PO</b></td>
			</tr>
		</thead>
		<tbody>
			<?php foreach($data as $k => $v) { ?>
				<tr class="tr-data" onclick="po_cbd_check('<?=$v->POANo?>', '<?=cek_akses('cbdc')?>')">
					<td class="center">
						<input type="checkbox" class="cb-data" data-po="<?=$v->POANo?>" />
					</td>
					<td class="center"><?=$v->POANo?></td>
					<td><?=$v->SpNm?></td>
					<td class="right"><?=rp($v->total)?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>

	<script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>
	<script>
		var site = "<?php echo site_url();?>"
		$(function() {
			$('.cb-data').click(function(e) {
				e.stopPropagation()
				po_cbd_check($(this).attr('data-po'), '<?=cek_akses('cbdc')?>')
			})
		})

		async function po_cbd_check(v, a) {
			if(a!='1') {
				alert('Peringatan! Anda tidak punya akses')
				$('.cb-data').prop("checked", false)
			} else {
				var x = await ajaxx('po_cbd_check', {id:v})
				location.reload()
			}
		}

		async function ajaxx(url, data={}) {
			try {
				let result = await $.ajax({
					url: site+"home/"+url,
					type: "post",
					data: data
				})
				return result
			} catch(error) { console.error(error) }
		}
	</script>
</body>
</html>