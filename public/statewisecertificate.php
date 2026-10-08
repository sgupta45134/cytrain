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
//echo 'SELECT * FROM {user} where timemodified > '.$start_date.' and timemodified < '.$end_date;exit;


if(is_siteadmin()){
$Users=$DB->get_records_sql('SELECT csis.*,c.fullname as fullname FROM mdl_customcert_issues as csis
		JOIN mdl_customcert as cct on cct.id=csis.customcertid
		JOIN mdl_course as c on c.id=cct.course  
		ORDER BY `csis`.`userid` ASC');
	//$Users=$DB->get_records_sql('SELECT * FROM {user} where deleted = 0  and id > 2');
	
	$out_user .="<h1>ALL Users List Certificate Issued</h1>";
$out_user .='<table id="example_all" class="display nowrap" style="width:100%">';
$out_user .='<thead>
            <tr>
                <th>Sr no</th>
                <th>Name</th>
                <th>Email</th>
				<th>Designation</th>
				<th>Present Posting</th>
                <th>District</th>
				<th>State /  UT</th>
				<th>Type of User</th>
                <th>Name of CPO / CAPF</th>
				<th>Timecreated</th>
				<th>Name of course</th>
            </tr>
        </thead><tbody>';
		/*
		Andra Pradesh
		Arunachal Pradesh
		Assam
		Bihar
		Chhattisgarh
		Goa
		Gujarat
		Haryana
		Himachal Pradesh
		Jharkhand
		Karnataka
		Kerala
		Madya Pradesh
		Maharashtra
		Manipur
		Meghalaya
		Mizoram
		Nagaland
		Orissa
		Punjab
		Rajasthan
		Sikkim
		Tamil Nadu
		Telagana
		Tripura
		Uttarakhand
		Uttar Pradesh
		West Bengal
		Andaman and Nicobar Islands
		Chandigarh
		Dadar and Nagar Haveli
		Daman and Diu
		Delhi
		Jammu and Kashmir
		Ladakh
		Lakshadeep
		Pondicherry
		*/
		
		      
                $stut=0;$cpo=0;$other=0;
				$andra_Pradesh=0;$arunachal_pradesh=0;$assam=0;$bihar=0;$chhattisgarh=0;$goa=0;$gujarat=0;$haryana=0;$himachal=0;
				$jharkhand=0;$karnataka=0;$kerala=0;$madya=0;$orissa=0;$nagaland=0;$maharashtra=0;$mizoram=0;$manipur=0;$meghalaya=0;
				$punjab=0;$rajasthan=0;$sikkim=0;$tamil=0;$telagana=0;$tripura=0;$uttarakhand=0;$uttar=0;$west=0;$andaman=0;$chandigarh=0;
				$dadar=0;$daman=0;$delhi=0;$jammu=0;$ladakh=0;$pondicherry=0;$balnk=0;$bkcpo=0;
				/*
	Assam Rifles
	Border Security Force
	Bureau of Civil Aviation Security
	Bureau of Police Research & Development
	Central Bureau of Investigation
	Central Industrial Security Force
	Central Reserve Police Force
	Directorate of Coordination Police Wireless (DCPW) 
	Intelligence Bureau
	Indo-Tibetan Border Police Force
	Narcotics Control Bureau
	National Crime Records Bureau
	National Disaster Response Force
	National Institute of Criminology and Forensic Science
	National Security Guards
	North Eastern Police Academy (NEPA)
	Railway Protection Force
	Sashastra Seema Bal (SSB)
	Special Protection Group
	SVP National Police Academy
	Others
	*/
	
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
				if($users_profil9->data=="State / UT Police"){
					//$stut++;
					if($users_profil7->data=="Andra Pradesh"){
					$andra_Pradesh=($andra_Pradesh+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Arunachal Pradesh"){
					$arunachal_pradesh=($arunachal_pradesh+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Assam"){
					$assam=($assam+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Bihar"){
					$bihar=($bihar+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Chhattisgarh"){
					$chhattisgarh=($chhattisgarh+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Goa"){
					$goa=($goa+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Gujarat"){
					$gujarat=($gujarat+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Haryana"){
					$haryana=($haryana+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Himachal Pradesh"){
					$himachal=($himachal+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Jharkhand"){
					$jharkhand=($jharkhand+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Karnataka"){
					$karnataka=($karnataka+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Kerala"){
					$kerala=($kerala+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Madya Pradesh"){
					$madya=($madya+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Maharashtra"){
					$maharashtra=($maharashtra+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Manipur"){
					$manipur=($manipur+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Meghalaya"){
					$meghalaya=($meghalaya+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Mizoram"){
					$mizoram=($mizoram+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Nagaland"){
					$nagaland=($nagaland+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Orissa"){
					$orissa=($orissa+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Punjab"){
					$punjab=($punjab+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Rajasthan"){
					$rajasthan=($rajasthan+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Sikkim"){
					$sikkim=($sikkim+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Tamil Nadu"){
					$tamil=($tamil+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Telagana"){
					$telagana=($telagana+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Tripura"){
					$tripura=($tripura+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Uttarakhand"){
					$uttarakhand=($uttarakhand+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Uttar Pradesh"){
					$uttar=($uttar+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="West Bengal"){
					$west=($west+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Andaman and Nicobar Islands"){
					$andaman=($andaman+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Chandigarh"){
					$chandigarh=($chandigarh+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Dadar and Nagar Haveli"){
					$dadar=($dadar+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Daman and Diu"){
					$daman=($daman+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Delhi"){
					$delhi=($delhi+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Jammu and Kashmir"){
					$jammu=($jammu+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Ladakh"){
					$ladakh=($ladakh+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Lakshadeep"){
					$lakshadeep=($lakshadeep+1);
					$stut=($stut+1);
				}
				if($users_profil7->data=="Pondicherry"){
					$pondicherry=($pondicherry+1);
					$stut=($stut+1);
				}
				if($users_profil7->data==""){
					$balnk=($balnk+1);
				}
				
				}else if($users_profil9->data=="CPO / CAPF"){
					//$cpo++;
					
					/*CPO / CAPF*/
					if($users_profil8->data=="Assam Rifles"){
						$Assam_Rifles=($Assam_Rifles+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Border Security Force"){
						$Border_Security=($Border_Security+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Bureau of Civil Aviation Security"){
						$Bureau_of_Civil=($Bureau_of_Civil+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Bureau of Police Research & Development"){
						$Bureau_of_Police=($Bureau_of_Police+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Central Bureau of Investigation"){
						$Central_Bureau=($Central_Bureau+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Central Industrial Security Force"){
						$Central_Industrial=($Central_Industrial+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Central Reserve Police Force"){
						$Central_Reserve=($Central_Reserve+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Directorate of Coordination Police Wireless (DCPW)"){
						$Directorate_of_Coordination=($Directorate_of_Coordination+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Intelligence Bureau"){
						$Intelligence_Bureau=($Intelligence_Bureau+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Indo-Tibetan Border Police Force"){
						$Indo_Tibetan=($Indo_Tibetan+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Narcotics Control Bureau"){
						$Narcotics_Control=($Narcotics_Control+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="National Crime Records Bureau"){
						$National_Crime=($National_Crime+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="National Disaster Response Force"){
						$National_Disaster=($National_Disaster+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="National Institute of Criminology and Forensic Science"){
						$National_Institute=($National_Institute+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="National Security Guards"){
						$National_Security=($National_Security+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="North Eastern Police Academy (NEPA)"){
						$North_Eastern=($North_Eastern+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Railway Protection Force"){
						$Railway_Protection=($Railway_Protection+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Sashastra Seema Bal (SSB)"){
						$Sashastra_Seema=($Sashastra_Seema+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="Special Protection Group"){
						$Special_Protection=($Special_Protection+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data=="SVP National Police Academy"){
						$SVP_National=($SVP_National+1);
						$cpo=($cpo+1);
					}
					if($users_profil8->data==""){
						$bkcpo=($bkcpo+1);
					}
					
				}else{
					$other++;
					if($users_profil8->data=="Others"){
						$Others=($Others+1);
					}
				}
				
				$out_user .='<tr>
				<td>'.$i++.'</td>
                <td>'.$user->firstname .' '.$user->lastname.'</td>
                <td>'.$user->email  .'</td>';
				if(!empty($users_profil1->data)){
					$out_user .='<td>'.$users_profil1->data.'</td>';
				}else{
					$out_user .='<td>-</td>';
				}
				if(!empty($users_profil2->data)){
					$out_user .='<td>'.$users_profil2->data.'</td>';
				}else{
					$out_user .='<td>-</td>';
				}
					if(!empty($users_profil6->data)){
					$out_user .='<td>'.$users_profil6->data.'</td>';
				}else{
					$out_user .='<td>-</td>';
				}
				if(!empty($users_profil7->data)){
					$out_user .='<td>'.$users_profil7->data.'</td>';
				}else{
					$out_user .='<td>-</td>';
				}
				if(!empty($users_profil9->data)){
					$out_user .='<td>'.$users_profil9->data.'</td>';
				}else{
					$out_user .='<td>-</td>';
				}
				if(!empty($users_profil8->data)){
                                        $out_user .='<td>'.$users_profil8->data.'</td>';
                                }else{
                                        $out_user .='<td>-</td>';
                                }
				$out_user .='<td>'.date('d-m-y',$user->timecreated ).'</td>';
				$out_user .='<td>'.format_string($users->fullname).'</td>';
				/*End*/

        }
		$out_user .='</tbody></table>';
		echo $out_user;
			$out .='<h1>Total User State Certificate Issued</h1>';
			$out .='<table id="example" class="display nowrap" style="width:100%">';
			$out .='<thead>
					<tr>
					<th>Sr no</th>
					<th>Name</th>
					<th>Total User Count</th>
					</tr>
				</thead><tbody>';
		
			$out .='<tr><td>1</td> 	<td>Andra Pradesh</td>    	<td>'.$andra_Pradesh.'</td></tr>';
			$out .='<tr><td>2</td> 	<td>Arunachal Pradesh</td>	<td>'.$arunachal_pradesh.'</td></tr>';
			$out .='<tr><td>3</td>	<td>Assam</td>				<td>'.$assam.'</td></tr>';
			$out .='<tr><td>4</td>	<td>Bihar</td>				<td>'.$bihar.'</td></tr>';
			$out .='<tr><td>5</td>	<td>Chhattisgarh</td>		<td>'.$chhattisgarh.'</td></tr>';
			$out .='<tr><td>6</td>	<td>Goa</td>				<td>'.$goa.'</td></tr>';
			$out .='<tr><td>7</td>	<td>Gujarat</td>			<td>'.$gujarat.'</td></tr>';
			$out .='<tr><td>8</td>	<td>Haryana</td>			<td>'.$haryana.'</td></tr>';
			$out .='<tr><td>9</td>	<td>Himachal Pradesh</td>	<td>'.$himachal.'</td></tr>';
			$out .='<tr><td>10</td>	<td>Jharkhand</td>			<td>'.$jharkhand.'</td></tr>';
			
			$out .='<tr><td>11</td> <td>Karnataka</td>    		<td>'.$karnataka.'</td></tr>';
			$out .='<tr><td>12</td> <td>Kerala</td>				<td>'.$kerala.'</td></tr>';
			$out .='<tr><td>13</td>	<td>Madya Pradesh</td>		<td>'.$madya.'</td></tr>';
			$out .='<tr><td>14</td>	<td>Maharashtra</td>		<td>'.$maharashtra.'</td></tr>';
			$out .='<tr><td>15</td>	<td>Manipur</td>			<td>'.$manipur.'</td></tr>';
			$out .='<tr><td>16</td>	<td>Meghalaya</td>			<td>'.$meghalaya.'</td></tr>';
			$out .='<tr><td>17</td>	<td>Mizoram</td>			<td>'.$mizoram.'</td></tr>';
			$out .='<tr><td>18</td>	<td>Nagaland</td>			<td>'.$nagaland.'</td></tr>';
			$out .='<tr><td>19</td>	<td>Orissa</td>				<td>'.$orissa.'</td></tr>';
			$out .='<tr><td>20</td>	<td>Punjab</td>				<td>'.$punjab.'</td></tr>';
			
			$out .='<tr><td>21</td> <td>Rajasthan</td>    		<td>'.$rajasthan.'</td></tr>';
			$out .='<tr><td>22</td> <td>Sikkim</td>				<td>'.$sikkim.'</td></tr>';
			$out .='<tr><td>23</td>	<td>Tamil Nadu</td>			<td>'.$tamil.'</td></tr>';
			$out .='<tr><td>24</td>	<td>Telagana</td>			<td>'.$telagana.'</td></tr>';
			$out .='<tr><td>25</td>	<td>Tripura</td>			<td>'.$tripura.'</td></tr>';
			$out .='<tr><td>26</td>	<td>Uttarakhand</td>		<td>'.$uttarakhand.'</td></tr>';
			$out .='<tr><td>27</td>	<td>Uttar Pradesh</td>		<td>'.$uttar.'</td></tr>';
			$out .='<tr><td>28</td>	<td>West Bengal</td>		<td>'.$west.'</td></tr>';
			$out .='<tr><td>29</td>	<td>Andaman and Nicobar Islands</td>	<td>'.$andaman.'</td></tr>';
			$out .='<tr><td>30</td>	<td>Chandigarh</td>						<td>'.$chandigarh.'</td></tr>';
			
			
			$out .='<tr><td>31</td> <td>Dadar and Nagar Haveli</td>    		<td>'.$dadar.'</td></tr>';
			$out .='<tr><td>32</td> <td>Daman and Diu</td>					<td>'.$daman.'</td></tr>';
			$out .='<tr><td>33</td>	<td>Delhi</td>							<td>'.$delhi.'</td></tr>';
			$out .='<tr><td>34</td>	<td>Jammu and Kashmir</td>				<td>'.$jammu.'</td></tr>';
			$out .='<tr><td>35</td>	<td>Ladakh</td>							<td>'.$ladakh.'</td></tr>';
			$out .='<tr><td>36</td>	<td>Lakshadeep</td>						<td>'.$lakshadeep.'</td></tr>';
			$out .='<tr><td>37</td>	<td>Pondicherry</td>					<td>'.$pondicherry.'</td></tr>';
			//$out .='<tr><td>38</td>	<td>Haryana</td>						<td>'.$haryana.'</td></tr>';
			$out .='<tr><td>39</td>	<td>State UT</td>						<td>'.$stut.'</td></tr>';
			$out .='<tr><td>40</td>	<td>CPO/CPF</td>						<td>'.$cpo.'</td></tr>';
			$out .='<tr><td>41</td>	<td>Other</td>							<td>'.$other.'</td></tr>';
			$out .='<tr><td>42</td>	<td>blank</td>							<td>'.$balnk.'</td></tr>';
			$out .='<tr><td>43</td>	<td>Total</td>							<td>'.($other+$cpo+$stut).'</td></tr>';			
			$out .='</tbody></table>';
echo $out;
$out_cpo .='<h1>Total User CPO/CPF Certificate Issued</h1>';
$out_cpo .='<table id="examplecpo" class="display nowrap" style="width:100%">';
$out_cpo .='<thead>
            <tr>
                <th>Sr no</th>
                <th>Name</th>
                <th>Total User Count</th>
            </tr>
        </thead><tbody>';
			$out_cpo .='<tr><td>1</td> 	<td>Assam Rifles</td>    									<td>'.$Assam_Rifles.'</td></tr>';
			$out_cpo .='<tr><td>2</td> 	<td>Border Security Force</td>								<td>'.$Border_Security.'</td></tr>';
			$out_cpo .='<tr><td>3</td>	<td>Bureau of Civil Aviation Security</td>			<td>'.$Bureau_of_Civil.'</td></tr>';
			$out_cpo .='<tr><td>4</td>	<td>Bureau of Police Research & Development</td>			<td>'.$Bureau_of_Police.'</td></tr>';
			$out_cpo .='<tr><td>5</td>	<td>Central Bureau of Investigation</td>					<td>'.$Central_Bureau .'</td></tr>';
			$out_cpo .='<tr><td>6</td>	<td>Central Industrial Security Force</td>					<td>'.$Central_Industrial.'</td></tr>';
			$out_cpo .='<tr><td>7</td>	<td>Central Reserve Police Force</td>						<td>'.$Central_Reserve.'</td></tr>';
			$out_cpo .='<tr><td>8</td>	<td>Directorate of Coordination Police Wireless (DCPW) </td><td>'.$Directorate_of_Coordination.'</td></tr>';
			$out_cpo .='<tr><td>9</td>	<td>Intelligence Bureau</td>								<td>'.$Intelligence_Bureau.'</td></tr>';
			$out_cpo .='<tr><td>10</td>	<td>Indo-Tibetan Border Police Force</td>					<td>'.$Indo_Tibetan.'</td></tr>';
			$out_cpo .='<tr><td>11</td>	<td>Narcotics Control Bureau</td>							<td>'.$Narcotics_Control.'</td></tr>';
			
			$out_cpo .='<tr><td>12</td> 	<td>National Crime Records Bureau</td>    					<td>'.$National_Crime.'</td></tr>';
			$out_cpo .='<tr><td>13</td> 	<td>National Disaster Response Force</td>					<td>'.$National_Disaster.'</td></tr>';
			$out_cpo .='<tr><td>14</td>	<td>National Institute of Criminology and Forensic Science</td><td>'.$National_Institute.'</td></tr>';
			$out_cpo .='<tr><td>15</td>	<td>National Security Guards</td>							<td>'.$National_Security.'</td></tr>';
			$out_cpo .='<tr><td>16</td>	<td>North Eastern Police Academy (NEPA)</td>				<td>'.$North_Eastern.'</td></tr>';
			$out_cpo .='<tr><td>17</td>	<td>Railway Protection Force</td>							<td>'.$Railway_Protection.'</td></tr>';
			$out_cpo .='<tr><td>18</td>	<td>Sashastra Seema Bal (SSB) </td>							<td>'.$Sashastra_Seema.'</td></tr>';
			$out_cpo .='<tr><td>19</td>	<td>Special Protection Group</td>							<td>'.$Special_Protection.'</td></tr>';
			$out_cpo .='<tr><td>20</td>	<td>SVP National Police Academy</td>						<td>'.$SVP_National.'</td></tr>';
			$out_cpo .='<tr><td>21</td>	<td>Others</td>												<td>'.$Others.'</td></tr>';
			$out_cpo .='<tr><td>22</td>	<td>Others</td>												<td>'.$bkcpo.'</td></tr>';
			$out_cpo .='<tr><td>23</td>	<td>Total</td>												<td>'.$cpo.'</td></tr>';
$out_cpo .='</tbody></table>';
echo $out_cpo;

$customcert=$DB->get_records_sql('SELECT * FROM {customcert}');
	if(!empty($customcert)){
		$out_cert .='<table id="example_cert" class="display nowrap" style="width:100%">';
		$out_cert .='<thead>
						<tr>
							<th>Sr no</th>
							<th>Name</th>
							<th>Total User Count</th>
							<th>Total User certificate Count</th>
						</tr>
					</thead><tbody>';
					$ce=1;
		foreach($customcert as $cert){
			$certtotal=$DB->count_records('customcert_issues', array('customcertid' => $cert->id));
			$coursename=$DB->get_record_sql('SELECT * FROM {course} where id='.$cert->course);
			$out_cert .='<tr><td>'.$ce++.'</td><td>'.$coursename->fullname.'</td><td>'.$certtotal.'</td><td>'.$certtotal.'</td></tr>';
		}
		$out_cert .='</tbody></table>';
	}

echo $out_cert;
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

$(document).ready(function() {
    $('#examplecpo').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ]
    } );
} );
$(document).ready(function() {
    $('#example_all').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ]
    } );
} );
$(document).ready(function() {
    $('#example_cert').DataTable( {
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
