<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Last Update</th>
                <th>User ID</th>
                <th>Nama User</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody><?php
        foreach ($log_data as $log)
        {
            ?>
            <tr ondblclick="show_detail('<?php echo $log->LogSeq ?>')">
             <td width="20px"><?php echo ++$start ?></td>
             <td><?php echo last_tgl($log->LogLsUpd) ?></td>
             <td><?php echo $log->UsrKd ?></td>
             <td><?php echo $log->UsrNm ?></td>
             <td><?php echo $log->LogKet ?></td>
         </tr>
         <?php
     }
     ?>
 </tbody>
</table>
</div>

<div class="col-md-8">
    <?php echo $pagination ?>
</div>
