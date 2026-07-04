<!doctype html>
<html>
    <head>
        <title>BJ Home</title>
        <link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css') ?>"/>
        <style>
            .word-table {
                border:1px solid black !important; 
                border-collapse: collapse !important;
                width: 100%;
            }
            .word-table tr th, .word-table tr td{
                border:1px solid black !important; 
                padding: 5px 10px;
            }
        </style>
    </head>
    <body>
        <h2>Stok List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>QtyAwal</th>
		<th>QtyUpdate</th>
		
            </tr><?php
            foreach ($stok_data as $stok)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $stok->QtyAwal ?></td>
		      <td><?php echo $stok->QtyUpdate ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>