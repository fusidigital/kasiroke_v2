<div class="box box-default" style="margin-top: 15px; padding: 0px 20px;">
	<div class="box-header row" style="margin-top: -7px;">
		<div class="col-md-6" style="">
			<h3 style="font-size: 22px"><?=$header?></h3>
		</div>
		<div class="col-md-6" style="text-align: right">
			<h3>
				<button disabled class="btn btn-default" id="bt-open-<?=$akses?>" onclick="buka('<?=$akses?>')">Memuat..</button>
				<button class="btn btn-default" id="bt-close-<?=$akses?>" style="display: none;" onclick="tutup('<?=$akses?>')">TUTUP</button>
			</h3>
		</div>
	</div>
	<div class="box-body" style="padding: 20px;" id="body-<?=$akses?>"></div>
</div>

<script>
	$(function() {
		isi_data('<?=$akses?>', '<?=$header?>')
	})
</script>