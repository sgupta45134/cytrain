<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

require_once('../../config.php');
require_once($CFG->libdir . '/tablelib.php');
require_once($CFG->libdir . '/moodlelib.php');

global $DB;

require_login();
global $CFG,$DB;
if(is_siteadmin()){
require_once('simplehtml_form.php');
$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);

if (empty($returnurl)) {
    $returnurl = new moodle_url('/my');
}

$url = new moodle_url('/local/monthlyreport/report.php');

$heading = get_string('manage', 'local_monthlyreport');
$PAGE->set_context(context_system::instance());
$PAGE->set_title($heading);
$PAGE->set_heading($heading);
$PAGE->set_url($url);
$PAGE->set_pagelayout('incourse');
$PAGE->navbar->add(get_string('manage', 'local_monthlyreport'));
//  $Users=$DB->get_records_sql('Select * from {user} ');
$mform = new simplehtml_form();
echo $OUTPUT->header();
 if ($fromform = $mform->get_data()) {
			$Users=$DB->get_records_sql('Select * from {user} where timecreated > '.$fromform->inpfrom .' and timecreated < '.$fromform->inpto.'');
			//$Users=$DB->get_records_sql('Select * from {user} where timecreated > 1612117800 and timecreated < 1614450600');
			if(!empty($Users)){
	$andra_Pradesh=array();//Andra Pradesh
    $arunachal_Pradesh=array();//Arunachal Pradesh
    $assam=array();/*Assam */
    $bihar=array();/*Bihar */
    $chhattisgarh=array();/*Chhattisgarh */
    $goa=array();/*Goa */
    $gujarat=array();/*Gujarat */
    $haryana=array();/*Haryana */
    $himachal_Pradesh=array();/*Himachal Pradesh */
    $jharkhand=array();/*Jharkhand */
    $karnataka=array();/*Karnataka */
    $kerala=array();/*Kerala */
    $madya_Prades=array(); /*Madya Prades */
    $maharashtra=array();/*Maharashtra */
    $manipur=array();/*Manipur */
    $meghalaya=array();/*Meghalaya */
    $mizoram=array();/*Mizoram */
    $nagaland=array();/*Nagaland */
    $orissa=array();/*Orissa */
    $punjab=array();/*Punjab */
    $rajasthan=array();/*Rajasthan */
    $sikkim=array();/*Sikkim */
    $tamil_Nadu=array();/*Tamil Nadu */
    $telagana=array();/*Telagana */
    $tripura=array();/*Tripura */
    $uttarakhand=array();/*Uttarakhand */
    $uttar_Pradesh=array();/*Uttar Pradesh */
    $west_Bengal=array(); /*West Bengal */
    $andaman_Nicobar_Islands=array(); /*Andaman and Nicobar Islands */
    $chandigarh=array(); /*Chandigarh */
    $dadar_Nagar_Haveli=array();/*Dadar and Nagar Haveli */
    $daman_Diu=array();/*Daman and Diu */
    $delhi=array();/*Delhi */
    $jammu_Kashmir=array();/*Jammu and Kashmir */
    $ladakh=array();/*Ladakh */
    $lakshadeep=array();/*Lakshadeep */
    $pondicherry=array();/*Pondicherry */
	/*
		1=>Assam Rifles
		2=>Border Security Force
		3=>Bureau of Civil Aviation Security
		4=>Bureau of Police Research & Development
		5=>Central Bureau of Investigation
		6=>Central Industrial Security Force
		7=>Central Reserve Police Force
		8=>Directorate of Coordination Police Wireless (DCPW) 
		9=>Intelligence Bureau
		10=>Indo-Tibetan Border Police Force
		11=>Narcotics Control Bureau
		12=>National Crime Records Bureau
		13=>National Disaster Response Force
		14=>National Institute of Criminology and Forensic Science
		15=>National Security Guards
		16=>North Eastern Police Academy (NEPA)
		17=>Railway Protection Force
		18=>Sashastra Seema Bal (SSB)
		19=>Special Protection Group
		20=>SVP National Police Academy
		21=>Others
	*/
	$cpocapf_1=array();$cpocapf_2=array();$cpocapf_3=array();$cpocapf_4=array();$cpocapf_5=array();$cpocapf_6=array();$cpocapf_7=array();$cpocapf_8=array();
	$cpocapf_9=array();$cpocapf_10=array();$cpocapf_11=array();$cpocapf_12=array();$cpocapf_13=array();$cpocapf_14=array();$cpocapf_15=array();$cpocapf_16=array();
	$cpocapf_17=array();$cpocapf_118=array();$cpocapf_19=array();$cpocapf_20=array();$cpocapf_21=array();
	if(!empty($Users)){
        foreach($Users as $user){
			$timecreated=$user->timecreated;
			/**********/
			$users_profil9=$DB->get_record_sql('Select * from {user_info_data} where fieldid=9  and userid ='.$user->id);
			if($users_profil9->data=="CPO / CAPF"){// start of CPO / CAPF
				$users_profil8=$DB->get_record_sql('Select * from {user_info_data} where fieldid=8  and userid ='.$user->id);
				 if(!empty($users_profil8->data)){ 
					 if($users_profil8->data=="Assam Rifles"){
                    $cpocapf_1[]=$user->id;
					}else if($users_profil8->data=="Border Security Force"){
						$cpocapf_2[]=$user->id;
					}else if($users_profil8->data=="Bureau of Civil Aviation Security"){
						$cpocapf_3[]=$user->id;
					}else if($users_profil8->data=="Bureau of Police Research & Development"){
						$cpocapf_4[]=$user->id;
					}else if($users_profil8->data=="Central Bureau of Investigation"){
						$cpocapf_5[]=$user->id;
					}else if($users_profil8->data=="Central Industrial Security Force"){
						$cpocapf_6[]=$user->id;
					}else if($users_profil8->data=="Central Reserve Police Force"){
						$cpocapf_7[]=$user->id;
					}else if($users_profil8->data=="Directorate of Coordination Police Wireless (DCPW)"){
						$cpocapf_8[]=$user->id;
					}else if($users_profil8->data=="Intelligence Bureau"){
						$cpocapf_9[]=$user->id;
					}else if($users_profil8->data=="Indo-Tibetan Border Police Force"){
						$cpocapf_10[]=$user->id;
					}else if($users_profil8->data=="Narcotics Control Bureau"){
						$cpocapf_11[]=$user->id;
					}else if($users_profil8->data=="National Crime Records Bureau"){
						$cpocapf_12[]=$user->id;
					}else if($users_profil8->data=="National Disaster Response Force"){
						$cpocapf_13[]=$user->id;
					}else if($users_profil8->data=="National Institute of Criminology and Forensic Science"){
						$cpocapf_14[]=$user->id;
					}else if($users_profil8->data=="National Security Guards"){
						$cpocapf_15[]=$user->id;
					}else if($users_profil8->data=="North Eastern Police Academy (NEPA)"){
						$cpocapf_16[]=$user->id;
					}else if($users_profil8->data=="Railway Protection Force"){
						$cpocapf_17[]=$user->id;
					}else if($users_profil8->data=="Sashastra Seema Bal (SSB)"){
						$cpocapf_18[]=$user->id;
					}else if($users_profil8->data=="Special Protection Group"){
						$cpocapf_19[]=$user->id;
					}else if($users_profil8->data=="SVP National Police Academy"){
						$cpocapf_20[]=$user->id;
					}else if($users_profil8->data=="Others"){
						$cpocapf_21[]=$user->id;
					}
					 
				 } 
				 
			}//end of CPO / CAPF/************/
			
			else if($users_profil9->data=="State / UT Police"){ 
			
			//Starat of State / UT Police
			
            $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$user->id);
            if(!empty($users_profil7->data)){
                if($users_profil7->data=="Andra Pradesh"){
                    $andra_Pradesh[]=$user->id;
                }else if($users_profil7->data=="Arunachal Pradesh"){
                    $arunachal_Pradesh[]=$user->id;
                }else if($users_profil7->data=="Assam"){
                    $assam[]=$user->id;
                }else if($users_profil7->data=="Bihar"){
                    $bihar[]=$user->id;
                }else if($users_profil7->data=="Chhattisgarh"){
                    $chhattisgarh[]=$user->id;
                }else if($users_profil7->data=="Goa"){
                    $goa[]=$user->id;
                }else if($users_profil7->data=="Gujarat"){
                    $gujarat[]=$user->id;
                }else if($users_profil7->data=="Haryana"){
                    $haryana[]=$user->id;
                }else if($users_profil7->data=="Himachal Pradesh"){
                    $himachal_Pradesh[]=$user->id;
                }else if($users_profil7->data=="Jharkhand"){
                    $jharkhand[]=$user->id;
                }else if($users_profil7->data=="Karnataka"){
                    $karnataka[]=$user->id;
                }else if($users_profil7->data=="Kerala"){
                    $kerala[]=$user->id;
                }else if($users_profil7->data=="Madya Pradesh"){
                    $madya_Prades[]=$user->id;
				}else if($users_profil7->data=="Maharashtra"){
                    $maharashtra[]=$user->id;
                }else if($users_profil7->data=="Manipur"){
                    $manipur[]=$user->id;
                }else if($users_profil7->data=="Meghalaya"){
                    $meghalaya[]=$user->id;
                }else if($users_profil7->data=="Mizoram"){
                    $mizoram[]=$user->id;
                }else if($users_profil7->data=="Nagaland"){
                    $nagaland[]=$user->id;
                }else if($users_profil7->data=="Orissa"){
                    $orissa[]=$user->id;
                }else if($users_profil7->data=="Punjab"){
                    $punjab[]=$user->id;
                }else if($users_profil7->data=="Rajasthan"){
                    $rajasthan[]=$user->id;
                }else if($users_profil7->data=="Sikkim"){
                    $sikkim[]=$user->id;
                }else if($users_profil7->data=="Tamil Nadu"){
                    $tamil_Nadu[]=$user->id;
                }else if($users_profil7->data=="Telagana"){
                    $telagana[]=$user->id;
                }else if($users_profil7->data=="Tripura"){
                    $tripura[]=$user->id;
				}else if($users_profil7->data=="Uttar Pradesh"){
                    $uttar_Pradesh[]=$user->id;
                }else if($users_profil7->data=="Uttarakhand"){
                    $uttarakhand[]=$user->id;
                }else if($users_profil7->data=="West Bengal"){
                    $west_Bengal[]=$user->id;
                }else if($users_profil7->data=="Andaman and Nicobar Islands"){
                    $andaman_Nicobar_Islands[]=$user->id;
                }else if($users_profil7->data=="Chandigarh"){
                    $chandigarh[]=$user->id;
                }else if($users_profil7->data=="Dadar and Nagar Haveli"){
                    $dadar_Nagar_Haveli[]=$user->id;
                }else if($users_profil7->data=="Daman and Diu"){
                    $daman_Diu[]=$user->id;
                }else if($users_profil7->data=="Delhi"){
                    $delhi[]=$user->id;
                }else if($users_profil7->data=="Jammu and Kashmir"){
                    $jammu_Kashmir[]=$user->id;
                }else if($users_profil7->data=="Ladakh"){
                    $ladakh[]=$user->id;
                }else if($users_profil7->data=="Lakshadeep"){
                    $lakshadeep[]=$user->id;
                }else if($users_profil7->data=="Pondicherry"){
                    $pondicherry[]=$user->id;
                
                }

            }
			
			}
			//end of State / UT Police
        }
		
	}
   
   
   
   
        $directoryName ='csvfile/'.date('F',$timecreated).'_'.date('Y',$timecreated);
        if(!is_dir($directoryName)){
            mkdir($directoryName, 0777);
        }
		
		/*****************          CPO / CAPF            *****************/
		
		/* Assam Rifles*/
			if(!empty($cpocapf_1)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "assam_Rifles_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_1 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
				$users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* End Assam Rifles*/
		/* Border Security Force*/
			if(!empty($cpocapf_2)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "border_Security_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_2 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* End Border Security Force*/
		/* Bureau of Civil Aviation Security*/
			if(!empty($cpocapf_3)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "bureau_of_Civil_Aviation_Security_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_3 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* End Bureau of Civil Aviation Security*/
		/* Bureau of Police Research & Development*/
			if(!empty($cpocapf_4)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "bureau_of_Police_Research_Development_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_4 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* End Bureau of Police Research & Development*/
		/* Central Bureau of Investigation*/
			if(!empty($cpocapf_5)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "central_Bureau_Investigation_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_5 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Central Bureau of Investigation*/
		/* Central Industrial Security Force*/
			if(!empty($cpocapf_6)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "central_Industrial_Security_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_6 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Central Industrial Security Force*/
		/* Central Reserve Police Force*/
			if(!empty($cpocapf_7)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "central_Reserve_Police_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_7 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Central Reserve Police Force*/
		/* Directorate of Coordination Police Wireless*/
			if(!empty($cpocapf_8)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "directorate_Coordination_Police_Wireless_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_8 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Directorate of Coordination Police Wireless*/
		/* Intelligence Bureau*/
			if(!empty($cpocapf_9)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "intelligence_Bureau_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_9 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Intelligence Bureau*/
		/* Indo-Tibetan Border Police Force*/
			if(!empty($cpocapf_10)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "indo_Tibetan_Border_Police_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_10 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Indo-Tibetan Border Police Force*/
		/* Narcotics Control Bureau*/
			if(!empty($cpocapf_11)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "narcotics_Control_Bureau_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_11 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
		
		/* Narcotics Control Bureau*/
		/* National Crime Records Bureau*/
			if(!empty($cpocapf_12)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "national_Crime_Records_Bureau_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_12 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* National Crime Records Bureau*/
		/* National Disaster Response Force*/
			if(!empty($cpocapf_13)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "national_Disaster_Response_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_13 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* National Disaster Response Force*/
		/* National Institute of Criminology and Forensic Science*/
			if(!empty($cpocapf_14)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "national_Institut_Criminology_Forensic_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_14 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* National Institute of Criminology and Forensic Science*/
		/* National Security Guards*/
			if(!empty($cpocapf_15)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "national_Security_Guards_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_15 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* National Security Guards*/
		/* North Eastern Police Academy*/
			if(!empty($cpocapf_16)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "north_Eastern_Police_Academy_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_16 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* North Eastern Police Academy*/
		/* Railway Protection Force*/
			if(!empty($cpocapf_17)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "railway_Protection_Force_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_17 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* Railway Protection Force*/
		/* Sashastra Seema Bal*/
			if(!empty($cpocapf_18)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "sashastra_Seema_Bal_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_18 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* Sashastra Seema Bal*/
		/* Special Protection Group*/
			if(!empty($cpocapf_19)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "special_Protection_Group_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_19 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* Special Protection Group*/
		/* SVP National Police Academy*/
			if(!empty($cpocapf_20)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "SVP_National_Police_Academy_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_20 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* SVP National Police Academy*/
		/* Others*/
			if(!empty($cpocapf_21)){
            $stname = $directoryName.'/CPO_CAPF';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "others_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($cpocapf_21 as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
		/* Others*/
		
		/*****************       End   CPO / CAPF             *****************/
		
		
		/*****************          State / UT Police             *****************/
		
        /* Andra Pradesh*/
        if(!empty($andra_Pradesh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "andra_Pradesh_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($andra_Pradesh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Andra Pradesh*/
        /* Arunachal Pradesh*/
        if(!empty($arunachal_Pradesh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "arunachal_Pradesh_".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($arunachal_Pradesh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Arunachal Pradesh*/
        /* Assam*/
        if(!empty($assam)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "assam".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($assam as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Assam*/
         /* Bihar*/
         if(!empty($bihar)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "bihar".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($bihar as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Bihar*/
        /* Chhattisgarh*/
        if(!empty($chhattisgarh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "chhattisgarh".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($chhattisgarh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End goa*/
        if(!empty($goa)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "goa".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($goa as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Goa*/
        /* End Gujarat*/
        if(!empty($gujarat)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "gujarat".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($gujarat as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Gujarat*/
        /*  Haryana*/
        if(!empty($haryana)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "haryana".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($haryana as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Haryana*/
        /*  himachal_Pradesh*/
        if(!empty($himachal_Pradesh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "himachal_Pradesh".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($himachal_Pradesh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End himachal_Pradesh*/
        /*  jharkhand*/
        if(!empty($jharkhand)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "jharkhand".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($jharkhand as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End jharkhand*/
        /*  Karnataka*/
        if(!empty($karnataka)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "karnataka".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($karnataka as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Karnataka*/
        /*  kerala*/
        if(!empty($kerala)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "kerala".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($kerala as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End kerala*/
        /*  madya_Prades*/
        if(!empty($madya_Prades)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "madya_Prades".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($madya_Prades as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End madya_Prades*/
		/*  Maharashtra*/
        if(!empty($maharashtra)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "maharashtra".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($maharashtra as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Maharashtra*/
        /*  manipur*/
        if(!empty($manipur)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "manipur".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($manipur as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End manipur*/
        /*  meghalaya*/
        if(!empty($meghalaya)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "meghalaya".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($meghalaya as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End meghalaya*/
        /*  mizoram*/
        if(!empty($mizoram)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "mizoram".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($mizoram as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End mizoram*/
         /*  nagaland*/
         if(!empty($nagaland)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "nagaland".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($nagaland as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End nagaland*/
        /*  orissa*/
        if(!empty($orissa)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "orissa".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($orissa as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End orissa*/
        /*  punjab*/
        if(!empty($punjab)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "punjab".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($punjab as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End punjab*/
         /*  rajasthan*/
         if(!empty($rajasthan)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "rajasthan".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($rajasthan as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End rajasthan*/
        /*  sikkim*/
        if(!empty($sikkim)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "sikkim".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($sikkim as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End sikkim*/
         /*  tamil_Nadu*/
         if(!empty($tamil_Nadu)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "tamil_Nadu".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($tamil_Nadu as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End tamil_Nadu*/
         /*  telagana*/
         if(!empty($telagana)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "telagana".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($telagana as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End telagana*/
        /*  tripura*/
        if(!empty($tripura)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "tripura".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($tripura as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End tripura*/
		/*  Uttar Pradesh*/
        if(!empty($uttar_Pradesh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "uttar_Pradesh".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($uttar_Pradesh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End Uttar Pradesh*/
        /*  uttarakhand*/
        if(!empty($uttarakhand)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "uttarakhand".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($uttarakhand as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End uttarakhand*/
         /*  west_Bengal*/
         if(!empty($west_Bengal)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "west_Bengal".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($west_Bengal as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End west_Bengal*/
        /*  andaman_Nicobar_Islands*/
        if(!empty($andaman_Nicobar_Islands)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "andaman_Nicobar_Islands".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($andaman_Nicobar_Islands as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End andaman_Nicobar_Islands*/
        /*  chandigarh*/
        if(!empty($chandigarh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "chandigarh".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($chandigarh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End chandigarh*/
        /*  dadar_Nagar_Haveli*/
        if(!empty($dadar_Nagar_Haveli)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "dadar_Nagar_Haveli".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($dadar_Nagar_Haveli as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End dadar_Nagar_Haveli*/
        /*  daman_Diu*/
        if(!empty($daman_Diu)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "daman_Diu".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($daman_Diu as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End daman_Diu*/
         /*  delhi*/
         if(!empty($delhi)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "delhi".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($delhi as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End delhi*/
        /*  jammu_Kashmir*/
        if(!empty($jammu_Kashmir)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "jammu_Kashmir".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($jammu_Kashmir as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End jammu_Kashmir*/
        /*  ladakh*/
        if(!empty($ladakh)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "ladakh".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($ladakh as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End ladakh*/
        /*  lakshadeep*/
        if(!empty($lakshadeep)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "lakshadeep".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($lakshadeep as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }

        /* End lakshadeep*/
        /*  pondicherry*/
        if(!empty($pondicherry)){
            $stname = $directoryName.'/state_UT';
                if(!is_dir($stname)){
                    mkdir($stname, 0777);
                }
                $csv_filename = "pondicherry".date("Y-m-d_H-i",time()).".csv";
                $csvfilename=$stname.'/'. $csv_filename;
                $f = fopen($csvfilename, 'a');
                fputcsv($f, ["Firstname ", "Lastname ", "email","Mobile Number","city","ID Number","Present Posting","Designation","District","State / UT","Time Created"]);
            foreach($pondicherry as $uid){
                $users_info=$DB->get_record_sql('Select * from {user} where  id ='.$uid);
                $users_profil1=$DB->get_record_sql('Select * from {user_info_data} where fieldid=1  and userid ='.$uid);
                $users_profil3=$DB->get_record_sql('Select * from {user_info_data} where fieldid=3  and userid ='.$uid);
                $users_profil6=$DB->get_record_sql('Select * from {user_info_data} where fieldid=6  and userid ='.$uid);
                $users_profil7=$DB->get_record_sql('Select * from {user_info_data} where fieldid=7  and userid ='.$uid);
                $users_profil2=$DB->get_record_sql('Select * from {user_info_data} where fieldid=2  and userid ='.$uid);
                $users_profil5=$DB->get_record_sql('Select * from {user_info_data} where fieldid=5  and userid ='.$uid);
                fputcsv($f, [$users_info->firstname ,$users_info->lastname , $users_info->email,$users_profil3->data,$users_info->city,$users_profil5->data,$users_profil2->data,$users_profil1->data,$users_profil6->data,$users_profil7->data,date('Y-m-d',$users_info->timecreated)]);

            }
           
                fclose($f);
            }
			
			}
			/*********************/
			 $noreplyUser = new stdClass();
			 $noreplyUser->firstname = 'Moodle';
			 $noreplyUser->lastname = 'Administrator';
			 $noreplyUser->username = 'moodleadmin';
			 $noreplyUser->email = 'cytrain3@gmail.com';
			 $noreplyUser->maildisplay = 2;
			 $noreplyUser->alternatename = "";
			 $noreplyUser->firstnamephonetic = "";
			 $noreplyUser->lastnamephonetic = "";
			 $noreplyUser->middlename = "";
			 $subject="test";
			 $text="demo";
			 $html="hhhh";
			 $filenames="assam_Rifles_2021-02-22_17-13.csv";
			 $filepaths=new moodle_url("/local/monthlyreport/csvfile/January_2021/CPO_CAPF/assam_Rifles_2021-02-24_17-38.csv");
	 
	 //email_to_user($noreplyUser, $USER, 'Multiple attachments', '', '', $filenames, $filepaths);
			//$success = email_to_user($noreplyUser, $USER, $subject, $text, $html, '', '', true);
			 if (!$success) {
				 echo"hhhh";
			 } else {
				 echo"ddd";
			 }
			$url = new moodle_url('/local/monthlyreport/report_view.php');
			redirect($url);
} else {
	   /* $subject="test";
		$attachment = ($_SERVER['DOCUMENT_ROOT']."/local/monthlyreport/csvfile/January_2021/state_UT/bihar2021-02-24_13-04.csv");

	    $toUser=$DB->get_record_sql('Select * from {user} where id=5020');
	    $success =  email_to_user($toUser, 'nctc@ncrb.gov.in', $subject, $subject, $subject, $attachment, 'bihar2021-02-24_13-04.csv');
			 if ($success) {
				 echo"hhhh";
			 } else {
				 echo"ddd";
			 }  */    
  $mform->display();
}
/* 07-4-2021*/
		/*
		use PHPMailer\PHPMailer\PHPMailer;
		use PHPMailer\PHPMailer\Exception;
		$mail = new PHPMailer;
		$mail->IsSMTP(); 
		$mail->CharSet="UTF-8";
		$mail->Host = "relay.emailgov.in";
		$mail->SMTPDebug = 1; 
		$mail->Port = 465 ; //465 or 587

		 $mail->SMTPSecure = 'tls';  
		$mail->SMTPAuth = true; 
		$mail->IsHTML(true);

		//Authentication
		$mail->Username = "nctc@ncrb.gov.in";
		$mail->Password = "NctcNcrb@4321";

		//Set Params
		$mail->SetFrom("nctc@ncrb.gov.in");
		$mail->AddAddress("cytrain3@gmail.com");
		$mail->Subject = "Test";
		$mail->Body = "hello";
               $attachment = ($_SERVER['DOCUMENT_ROOT']."/local/monthlyreport/csvfile/January_2021/state_UT/bihar2021-02-24_13-04.csv");
		$mail->AddAttachment($attachment , 'bihar.csv');

		 if(!$mail->Send()) {
			echo "Mailer Error: " . $mail->ErrorInfo;
		 } else {
			echo "Message has been sent";
		 }
       
	   */
                  
                               
	
echo $OUTPUT->footer();
}
