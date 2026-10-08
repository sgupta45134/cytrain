<?php
require_once('config.php');
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('NewUser');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('User NewUser');
$PAGE->set_heading('User NewUser');
global $CFG,$DB;
$start_date = strtotime($_REQUEST['st_date']);
$end_date = strtotime($_REQUEST['end_date']);

if(is_siteadmin()){
$Users=$DB->get_records_sql('SELECT csis.*,c.fullname as fullname,c.id as cid FROM {customcert_issues} as csis 
							JOIN {customcert} as cct on cct.id=csis.customcertid
							JOIN {course} as c on c.id=cct.course  
							where  csis.timecreated > '.$start_date.' and csis.timecreated < '.$end_date);


$out .='<table id="example" class="display nowrap" style="width:100%">';
$out .='<thead>
            <tr>
                <th>Sr no</th>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>Present Posting</th>
                <th>Date of Enroll</th>    
				<th>Date Of Certificate</th>
				<th>Difference In Days</th>           
                <th>District</th>
                <th>State/ UT</th>
                <th>Type of User</th>
				<th>Name of CPO / CAPF</th>
				<th>Name of course</th>
		
            </tr>
        </thead><tbody>';
                $i=1;
        foreach($Users as $users){
			   $user=$DB->get_record('user',array('id'=>$users->userid));
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$user->id);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$user->id);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$user->id);
                $users_profil4=$DB->get_record_sql('Select * from {user_info_data} where fieldid=4  and userid ='.$user->id);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$user->id);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$user->id);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$user->id);
                $users_profil9=$DB->get_record_sql('Select * from {user_info_data} where fieldid=9  and userid ='.$user->id);
				$users_profil8=$DB->get_record_sql('Select * from {user_info_data} where fieldid=8  and userid ='.$user->id);
				$user_enrol=$DB->get_record_sql('Select MIN(timecreated) as timecreated from {user_enrolments} where  userid ='.$user->id);
                $out .='<tr>
                        <td>'.$i++.'</td>
						<td>'.$user->firstname .' '.$user->lastname.'</td>
						<td>'.$user->email  .'</td>';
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
				//$out .='<td>'.date('Y-m-d h:i:sa',$user->timecreated).'</td>';
				$out .='<td>'.date('Y-m-d h:i:sa',$user_enrol->timecreated).'</td>';
				$out .='<td>'.date('Y-m-d h:i:sa',$users->timecreated).'</td>';
				$df_time = $users->timecreated-$user_enrol->timecreated;
				$out .='<td>'.round($df_time / (60 * 60 * 24)).'</td>';

                               // if(!empty($users_profil3->data)){
                                 //       $out .='<td>'.$users_profil3->data.'</td>';
                               // }else{
                                  //      $out .='<td>-</td>';
                                //}
                                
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
								$out .='<td>'.format_string($users->fullname).'</td>';
								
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
