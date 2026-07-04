<style> 
	.tbl-ongkir {
		padding: 5px;
	}
	.th-ongkir, .th-ongkir th:hover {
		background-color: red;
		color: yellow;
	}
	.td-onhrg {
		text-align: right;
	}
	td {
		text-transform: uppercase;
	}
</style>

<div class="box box-default" style="margin-top: 15px; padding: 0px 20px;">
	<div class="box-header row" style="margin-top: -7px;text-transform: uppercase;">
		<div class="col-md-6" style="">
			<h3 style="font-size: 22px"><?=$header?></h3>
		</div>
		<div class="col-md-6" style="text-align: right;">
			<form class="form-inline" style="padding-top: 10px;">
				<div class="form-group">
					<label for="wil-filter">Filter:&nbsp;</label>
					<input type="search" class="form-control" id="wil-filter" placeholder="Ketikkan nama wilayah">
				</div>
			</form>
		</div>
	</div>
	<div class="box-body row" style="padding: 20px;" id="body-<?=$akses?>"></div>
</div>

<script>
	$(function() {
		isi_data_ongkir('<?=$akses?>', '<?=$header?>')

		$("#wil-filter").on("keyup", function() {
			var v = $(this).val().toLowerCase()
			$(".tbl-ongkir tbody tr").filter(function() {
				$(this).toggle($(this).text().toLowerCase().indexOf(v) > -1)
			})

		})
	})

	async function isi_data_ongkir(akses, title, n=0) {
		var x = await ajaxx('ongkir', {akses:akses})
		x     = JSON.parse(x)
		$.each(x, function(key, v) {
			$('#body-'+akses).append('\
				<div class="col-md-3 col-sm-4 tbl-ongkir">\
				<table class="table table-bordered">\
				<thead class="th-ongkir"><tr><th>'+key+'</th><th>TOTAL</th></tr></thead>\
				<tbody id="tbodyong-'+n+'"></tbody>\
				</table>\
				</div>\
				')

			for (var i = v.length - 1; i >= 0; i--) {
				$('#tbodyong-'+n).append('\
					<tr><td>'+v[i]['wil']+'</td><td class="td-onhrg">'+rp(v[i]['hrg'])+'</td></tr>\
					')
			}
			n++
		})
	}
</script>