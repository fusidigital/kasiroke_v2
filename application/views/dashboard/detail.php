<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?php echo getconfig("nmpt"); ?> | QHOMEPRO</title>
	<!-- Tell the browser to be responsive to screen width -->
	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
	<link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png"/>
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/awe.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/print.css">
	<link rel="stylesheet" href="<?=site_url()?>assets/plugins/datatables/dataTables.bootstrap.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/pace/pace.css">
	<link href='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.css' rel='stylesheet' />
	<link href='<?php echo base_url();?>assets/dist/autocomplete/css/default.css' rel='stylesheet' />
	<script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/jQueryUI/jquery-ui.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/pace/pace.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/slimScroll/jquery.slimscroll.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/plugins/fastclick/fastclick.js"></script>

	<link rel="stylesheet" type="text/css" href="<?=base_url('assets/css/db_detail.css')?>" />
	<style>

	</style>
</head>

<body style="background: #ddd; padding: 10px;">
	<iframe src="<?=base_url()?>home/detail_data/<?=$akses?>" onload="resizeIframe(this)" id="mainframe"></iframe>
	<div class="fab" onclick="print_pg()" title="CETAK"><i class="fa fa-print"></i></div>

	<script>
		function resizeIframe(obj) { 
			obj.style.height = (obj.contentWindow.document.documentElement.scrollHeight+40) + 'px' 
		}
		function print_pg() {
			$('#mainframe').get(0).contentWindow.print()
		}
	</script>

</body>
</html>