<div class="col-md-6">
	<div class="box box-default" style="margin-top: 15px; padding: 0px 20px;">
		<div class="box-header row" style="margin-top: -7px;">
			<div class="col-md-8" style="">
				<h3 style="font-size: 22px">Saldo Per-Periode Terakhir</h3>
			</div>
			<div class="col-md-4" style="text-align: right">
				<h3>
					<button disabled class="btn btn-default" id="bt-open-owner3" onclick="buka('owner3', false)">Memuat..</button>
					<button class="btn btn-default" id="bt-close-owner3" style="display: none;" onclick="tutup('owner3')">TUTUP</button>
				</h3>
			</div>
		</div>
		<div class="box-body" style="padding: 0 20px 20px; display: none;" id="body-owner3"></div>
	</div>
</div>

<div class="col-md-6" style="display: none;" id="div-owner3b">
	<div class="box box-default" style="margin-top: 15px; padding: 0px 20px;">
		<div class="box-header row" style="margin-top: -7px;">
			<div class="col-md-12" style="">
				<h3 style="font-size: 22px">Saldo Perkiraan Hutang Bank</h3>
			</div>
		</div>
		<div class="box-body axx" style="padding: 0 20px 20px;" id="body-owner3b"></div>
	</div>
</div>

<script>
	var count_saldo = 0
	$(function() {
		$('#body-owner3').html('<iframe id="aifrem-owner3" src="home/get_saldo_iframe" frameborder="0" scrolling="no" onload="saldo_done()" style="position: relative; width: 100%;"/>')	
		$('#body-owner3b').html('<iframe id="aifrem-owner3b" src="home/get_hutang_iframe" frameborder="0" scrolling="no" onload="saldo_done()" style="position: relative; width: 100%;"/>')	
	})

	function saldo_done() {
		count_saldo++
		if(count_saldo>1) {
			$('#bt-open-owner3').html('BUKA')
			$('#bt-open-owner3').removeAttr('disabled')
			$('#bt-open-owner3b').html('BUKA')
			$('#bt-open-owner3b').removeAttr('disabled')
		}
	}
</script>