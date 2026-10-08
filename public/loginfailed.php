<?php
require_once('config.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('NewUser');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('User NewUser');
$PAGE->set_heading('User NewUser');
global $CFG,$DB;
// Default dates (today)
$today   = date('Y-m-d');
$st_date = $_REQUEST['st_date'] ?? $today;
$end_date = $_REQUEST['end_date'] ?? $today;

// Convert to timestamps (full day)
$start_date = strtotime($st_date . ' 00:00:00');
$end_date   = strtotime($end_date . ' 23:59:59');
if(is_siteadmin()){ ?>
<style>
.date-filter-form {
    width: 100%;
    display: flex;
    justify-content: center;
    margin: 20px 0;
}

.date-filter-container {
    display: flex;
    align-items: flex-end;
    gap: 15px;
    padding: 10px 20px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #f9f9f9;
}

.date-field {
    display: flex;
    flex-direction: column;
    font-size: 14px;
}

.date-field label {
    margin-bottom: 4px;
    font-weight: 600;
}

.date-field input[type="date"] {
    padding: 6px 8px;
}

.date-field button {
    padding: 7px 15px;
    cursor: pointer;
}
</style>

<form method="get" class="date-filter-form">
    <div class="date-filter-container">
        <div class="date-field">
            <label>Start Date:</label>
            <input type="date" name="st_date" value="<?php echo $st_date; ?>">
        </div>

        <div class="date-field">
            <label>End Date:</label>
            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
        </div>

        <div class="date-field">
            <button type="submit">Filter</button>
        </div>
    </div>
</form><?php

$Users=$DB->get_records_sql('SELECT * FROM {logstore_standard_log} as log 
							 where log.action ="failed" and log.target="user_login" and  log.timecreated > '.$start_date.' and log.timecreated < '.$end_date.' ORDER BY log.timecreated ASC' );


$out .='<table id="example" class="display nowrap" style="width:100%">';
$out .='<thead>
            <tr>
                <th>Sr no</th>
				<th>Username</th>
				<th>Name</th>
                <th>Email</th>
                <th>action</th>
                <th>target</th>
                <th>relateduserid</th>
				<th>ip</th>
				<th>Username</th>
				<th>Time</th>
				


		
            </tr>
        </thead><tbody>';
                $i=1;
        foreach($Users as $users){
    	$use=unserialize($users->other);
		$outsta='';$j=1;
		foreach($use as $uidd){
				if($j==1){
				$outsta .=$uidd;
                               $j++;
				}
				}

			if(!empty($users->userid)){
			$user=$DB->get_record('user',array('id'=>$users->userid));
			 $out .='<tr>
                        <td>'.$i++.'</td>
						<td>'.$user->username .'</td>
						<td>'.$user->firstname .' '.$user->lastname.'</td>
						<td>'.$user->email  .'</td>';
			}else{
				
				 $out .='<tr>
                        <td>'.$i++.'</td>
						<td>-</td>
						<td>-</td>
						<td>-</td>';
			}
             
                $out .='
                        <td>'.$users->action.'</td>
						<td>'.$users->target .'</td>
						<td>'.$users->relateduserid .'</td>
						<td>'.$users->ip .'</td>
						<td>'.$outsta .'</td>
						<td>'.date('Y-m-d h:i:sa',$users->timecreated).'</td>';
							
						$out .='</tr>';

       				 }
$out .='</tbody></table>';
echo $out;
}
?>
<script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ]
    } );
} );
</script>