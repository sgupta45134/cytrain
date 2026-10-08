<?php
require_once('config.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('NewUser');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('User NewUser');
$PAGE->set_heading('User NewUser');
global $CFG,$DB;

// Default dates (today)
$today = date('Y-m-d');
$st_date = $_REQUEST['st_date'] ?? $today;
$end_date = $_REQUEST['end_date'] ?? $today;

// Convert to timestamps (full day)
$start_date = strtotime($st_date . ' 00:00:00');
$end_date   = strtotime($end_date . ' 23:59:59');
if(is_siteadmin()) { ?>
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
    font-weight: 600;
    margin-bottom: 4px;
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
            <label>Start Date</label>
            <input type="date" name="st_date" value="<?php echo $st_date; ?>">
        </div>

        <div class="date-field">
            <label>End Date</label>
            <input type="date" name="end_date" value="<?php echo $end_date; ?>">
        </div>

        <div class="date-field">
            <button type="submit">Filter</button>
        </div>
    </div>
</form>
<?php
$Users = $DB->get_records_sql(
    'SELECT *
     FROM {user}
     WHERE currentlogin BETWEEN ? AND ?',
    [$start_date, $end_date]
);
$out .='<table id="example" class="display nowrap" style="width:100%">';
$out .='<thead>
            <tr>
                <th>Sr no</th>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>Present Posting</th>
                <th>Mobile Number</th>
                <th>Enter ID Number</th>
                <th>District</th>
                <th>State/ UT</th>
                <th>Type of User</th>
				<th>Name of CPO / CAPF</th>
				<th>Date and time</th>
				<th>Last Login</th>

            </tr>
        </thead><tbody>';
                $i=1;
        foreach($Users as $users){
			//$user=$DB->get_record('user',array('id'=>$users->userid));
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$users->id);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$users->id);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$users->id);
                $users_profil4=$DB->get_record_sql('Select * from {user_info_data} where fieldid=4  and userid ='.$users->id);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$users->id);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$users->id);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$users->id);
                $users_profil9=$DB->get_record_sql('Select * from {user_info_data} where fieldid=9  and userid ='.$users->id);
				$users_profil8=$DB->get_record_sql('Select * from {user_info_data} where fieldid=8  and userid ='.$users->id);
                $out .='<tr>
                        <td>'.$i++.'</td>
						<td>'.$users->firstname .' '.$users->lastname.'</td>
						<td>'.$users->email  .'</td>';
                                if(!empty($users_profil1->data)){
                                        $out .='<td>'.$users_profil1->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil2->data)){
                                        $out .='<td>'.$users_profil2->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil3->data)){
                                        $out .='<td>'.$users_profil3->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil5->data)){
                                        $out .='<td>'.$users_profil5->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil6->data)){
                                        $out .='<td>'.$users_profil6->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil7->data)){
                                        $out .='<td>'.$users_profil7->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil9->data)){
                                        $out .='<td>'.$users_profil9->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
								if(!empty($users_profil8->data)){
                                        $out .='<td>'.$users_profil8->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
								$out .='<td>'.date('Y-m-d h:i:sa',$users->timemodified).'</td>';
					$out .='<td>'.date('Y-m-d h:i:sa',$users->currentlogin).'</td>';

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
