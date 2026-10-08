<?php
require_once('../../config.php');
require_login();
//$PAGE->set_url();
$PAGE->set_pagetype('home');
$PAGE->set_pagelayout('report');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('User Report');
$PAGE->set_heading('User Report');
//$PAGE->requires->css('/local/intelliboard/assets/css/style.css');

global $CFG,$DB;
if(is_siteadmin()){
/*$Users=$DB->get_records_sql('Select * from {user} where timecreated > 1619807400 and timecreated < 1622399400');
$Users_nocon=$DB->get_records_sql('Select * from {user} where timecreated > 1619807400 and timecreated < 1622399400 and confirmed =0');

$Usersconfom=$DB->get_records_sql('Select * from {user} where timecreated > 1619807400 and timecreated < 1622399400 and confirmed=1');

$Users_spented=$DB->get_records_sql('Select * from {user} where timecreated > 1619807400 and timecreated < 1622399400 and suspended=0');
$Users_spentenot=$DB->get_records_sql('Select * from {user} where timecreated > 1619807400 and timecreated < 1622399400 and suspended=1');

echo "Sum=".count($Users);
echo "Users_nocon=".count($Users_nocon);

echo "Usersconfom=".count($Usersconfom);

echo "Users_spented=".count($Users_spented);

echo "Users_spentenot=".count($Users_spentenot);
*/
/*$Users=$DB->get_records_sql('SELECT csis.*,c.fullname as fullname FROM mdl_customcert_issues as csis
JOIN mdl_customcert as cct on cct.id=csis.customcertid
JOIN mdl_course as c on c.id=cct.course  
ORDER BY `csis`.`userid` ASC');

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
                <th>State /  UT</th>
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
$out .='<td>'.format_string($users->fullname).'</td>';

        $out .='</tr>';




        }
$out .='</tbody></table>';
echo $out;
*/

/*29-06-2021 state wise*/
$Users=$DB->get_records_sql('SELECT csis.*,c.fullname as fullname FROM mdl_customcert_issues as csis
JOIN mdl_customcert as cct on cct.id=csis.customcertid
JOIN mdl_course as c on c.id=cct.course  
ORDER BY `csis`.`userid` ASC');

$out .='<table id="example" class="display nowrap" style="width:100%">';
$out .='<thead>
            <tr>
                <th>Sr no</th>
				<th>auth</th>
				<th>Type of User</th>
				<th>Name of CPO / CAPF</th>
				<th>State /  UT</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Present Posting</th>
				<th>District City/town</th>
				<th>Name of course</th>
				<th>Email</th>
                <th>Mobile Number</th>
                <th>Enter ID Number</th>
               
				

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
			   //if($users_profil9->data =='State/UT Police'){
				  // if(empty($users_profil9->data) || $users_profil9->data =='State/UT Police' || $users_profil9->data =='Others' || $users_profil9->data =='Judiciary / Prosecution'){
										$out .='<tr><td>'.$i++.'</td>';
										$out .='<td>'.$user->auth.'</td>';
										if(!empty($users_profil9->data)){//Type of User
                                        $out .='<td>'.$users_profil9->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
								if(!empty($users_profil8->data)){//Name of CPO / CAPF
                                        $out .='<td>'.$users_profil8->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }					
								if(!empty($users_profil7->data)){
                                        $out .='<td>'.$users_profil7->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
										$out .='<td>'.$user->firstname .' '.$user->lastname.'</td>';
						
                                if(!empty($users_profil1->data)){ //Designation
                                        $out .='<td>'.$users_profil1->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil2->data)){ //Present Posting
                                        $out .='<td>'.$users_profil2->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
								
								if(!empty($users_profil6->data)){//Distric
                                        $out .='<td>'.$users_profil6->data.' ,'.$user->city.'</td>';
                                }else{
                                        $out .='<td>'.$user->city.'</td>';
                                }
										$out .='<td>'.format_string($users->fullname).'</td>';
									    $out .='<td>'.$user->email  .'</td>';
										
                                if(!empty($users_profil3->data)){ //Mobile Number
                                        $out .='<td>'.$users_profil3->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                                if(!empty($users_profil5->data)){//Enter ID Number
                                        $out .='<td>'.$users_profil5->data.'</td>';
                                }else{
                                        $out .='<td>-</td>';
                                }
                               
                               
                                
						$out .='</tr>';
			   //}
        }
$out .='</tbody></table>';
echo $out;
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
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
