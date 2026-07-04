<!doctype html>
<html>
    <head>
        <title>harviacode.com - codeigniter crud generator</title>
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
        <h2>Tbl_user List</h2>
        <table class="word-table" style="margin-bottom: 10px">
            <tr>
                <th>No</th>
		<th>User Username</th>
		<th>User Fullname</th>
		<th>User Password</th>
		<th>User Photo</th>
		<th>User Phone</th>
		<th>User Address</th>
		<th>User Email</th>
		<th>User Date Created</th>
		<th>User Last Updated</th>
		<th>User Log</th>
		
            </tr><?php
            foreach ($user_data as $user)
            {
                ?>
                <tr>
		      <td><?php echo ++$start ?></td>
		      <td><?php echo $user->user_username ?></td>
		      <td><?php echo $user->user_fullname ?></td>
		      <td><?php echo $user->user_password ?></td>
		      <td><?php echo $user->user_photo ?></td>
		      <td><?php echo $user->user_phone ?></td>
		      <td><?php echo $user->user_address ?></td>
		      <td><?php echo $user->user_email ?></td>
		      <td><?php echo $user->user_date_created ?></td>
		      <td><?php echo $user->user_last_updated ?></td>
		      <td><?php echo $user->user_log ?></td>	
                </tr>
                <?php
            }
            ?>
        </table>
    </body>
</html>