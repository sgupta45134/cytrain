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
//require_once('simplehtml_form.php');
//$returnurl = optional_param('returnurl', '', PARAM_LOCALURL);

$url = new moodle_url('/local/monthlyreport/report_stut.php');

$heading = get_string('manage', 'local_monthlyreport');
$PAGE->set_context(context_system::instance());
$PAGE->set_title($heading);
$PAGE->set_heading($heading);
$PAGE->set_url($url);
$PAGE->set_pagelayout('incourse');
$PAGE->navbar->add(get_string('manage', 'local_monthlyreport'));
//  $Users=$DB->get_records_sql('Select * from {user} ');
//$mform = new simplehtml_form();
echo $OUTPUT->header();
if(is_siteadmin()){
?> 
<div class="container">
  <div class="blo-dto">
  <h3 class="hhh3"> Registered user - State / UT Police </h3>
  <form action="report_stut_submit.php" method="post">
    <div class="row">
    <div class="col-3">
    <li class="dropdown-header">State / UT Police</li>
    <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="stateut" required>
            <option value="" selected="">Choose...</option>
			<option value="ALL">ALL</option>
            <option value="Andra Pradesh">Andra Pradesh</option>
            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
            <option value="Assam">Assam</option>
            <option value="Bihar">Bihar</option>
            <option value="Chhattisgarh">Chhattisgarh</option>
            <option value="Goa">Goa</option>
            <option value="Gujarat">Gujarat</option>
            <option value="Haryana">Haryana</option>
            <option value="Himachal Pradesh">Himachal Pradesh</option>
            <option value="Jharkhand">Jharkhand</option>
            <option value="Karnataka">Karnataka</option>
            <option value="Kerala">Kerala</option>
            <option value="Madya Pradesh">Madya Pradesh</option>
            <option value="Maharashtra">Maharashtra</option>
            <option value="Manipur">Manipur</option>
            <option value="Meghalaya">Meghalaya</option>
            <option value="Mizoram">Mizoram</option>
            <option value="Nagaland">Nagaland</option>
            <option value="Orissa">Orissa</option>
            <option value="Punjab">Punjab</option>
            <option value="Rajasthan">Rajasthan</option>
            <option value="Sikkim">Sikkim</option>
            <option value="Tamil Nadu">Tamil Nadu</option>
            <option value="Telagana">Telagana</option>
            <option value="Tripura">Tripura</option>
            <option value="Uttarakhand">Uttarakhand</option>
            <option value="Uttar Pradesh">Uttar Pradesh</option>
            <option value="West Bengal">West Bengal</option>
            <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
            <option value="Chandigarh">Chandigarh</option>
            <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
            <option value="Daman and Diu">Daman and Diu</option>
            <option value="Delhi">Delhi</option>
            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
            <option value="Ladakh">Ladakh</option>
            <option value="Lakshadeep">Lakshadeep</option>
            <option value="Pondicherry">Pondicherry</option>
        </select>
        </div>
            <div class="col-3">
              <label class="dropdown-header" >From:</label>
              <input type="date" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="dropdown-header">To:</label>
             <input type="date" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="dropdown-header"> </label>
            <input type="submit" value="Submit">
          </div>
    </div>
      </form>
</div>


<div class="blo-dto">
    <h3 class="hhh3">Registered user - CPO / CAPF </h3>
  <form action="report_cpo_submit.php" method="post">
    <div class="row">
    <div class="col-3">
    <li class="dropdown-header">CPO / CAPF</li>
    <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="stateut" required>
    <option value="" selected="">Choose...</option>
			<option value="ALL">ALL</option>
            <option value="Assam Rifles">Assam Rifles</option>
            <option value="Border Security Force">Border Security Force</option>
            <option value="Bureau of Civil Aviation Security">Bureau of Civil Aviation Security</option>
            <option value="Bureau of Police Research &amp; Development">Bureau of Police Research &amp; Development</option>
            <option value="Central Bureau of Investigation">Central Bureau of Investigation</option>
            <option value="Central Industrial Security Force">Central Industrial Security Force</option>
            <option value="Central Reserve Police Force">Central Reserve Police Force</option>
            <option value="Directorate of Coordination Police Wireless (DCPW) ">Directorate of Coordination Police Wireless (DCPW) </option>
            <option value="Intelligence Bureau">Intelligence Bureau</option>
            <option value="Indo-Tibetan Border Police Force">Indo-Tibetan Border Police Force</option>
            <option value="Narcotics Control Bureau">Narcotics Control Bureau</option>
            <option value="National Crime Records Bureau">National Crime Records Bureau</option>
            <option value="National Disaster Response Force">National Disaster Response Force</option>
            <option value="National Institute of Criminology and Forensic Science">National Institute of Criminology and Forensic Science</option>
            <option value="National Security Guards">National Security Guards</option>
            <option value="North Eastern Police Academy (NEPA)">North Eastern Police Academy (NEPA)</option>
            <option value="Railway Protection Force">Railway Protection Force</option>
            <option value="Sashastra Seema Bal (SSB)">Sashastra Seema Bal (SSB)</option>
            <option value="Special Protection Group">Special Protection Group</option>
            <option value="SVP National Police Academy">SVP National Police Academy</option>
            <option value="Others">Others</option>
        </select>
        </div>
            <div class="col-3">
              <label class="dropdown-header" >From:</label>
              <input type="date" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="dropdown-header">To:</label>
             <input type="date" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="dropdown-header"> </label>
            <input type="submit" value="Submit">
          </div>
    </div>
      </form>
  </div>


<div class="blo-dto">
  <h3 class="hhh3"> Certificate Issued - State/UT </h3>
  <form action="certificate_issued_stut.php" method="post">
    <div class="row">
    <div class="col-3">
    <li class="dropdown-header">State / UT Police</li>
    <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="stateut" required>
            <option value="" selected="">Choose...</option>
			<option value="ALL">ALL</option>
            <option value="Andra Pradesh">Andra Pradesh</option>
            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
            <option value="Assam">Assam</option>
            <option value="Bihar">Bihar</option>
            <option value="Chhattisgarh">Chhattisgarh</option>
            <option value="Goa">Goa</option>
            <option value="Gujarat">Gujarat</option>
            <option value="Haryana">Haryana</option>
            <option value="Himachal Pradesh">Himachal Pradesh</option>
            <option value="Jharkhand">Jharkhand</option>
            <option value="Karnataka">Karnataka</option>
            <option value="Kerala">Kerala</option>
            <option value="Madya Pradesh">Madya Pradesh</option>
            <option value="Maharashtra">Maharashtra</option>
            <option value="Manipur">Manipur</option>
            <option value="Meghalaya">Meghalaya</option>
            <option value="Mizoram">Mizoram</option>
            <option value="Nagaland">Nagaland</option>
            <option value="Orissa">Orissa</option>
            <option value="Punjab">Punjab</option>
            <option value="Rajasthan">Rajasthan</option>
            <option value="Sikkim">Sikkim</option>
            <option value="Tamil Nadu">Tamil Nadu</option>
            <option value="Telagana">Telagana</option>
            <option value="Tripura">Tripura</option>
            <option value="Uttarakhand">Uttarakhand</option>
            <option value="Uttar Pradesh">Uttar Pradesh</option>
            <option value="West Bengal">West Bengal</option>
            <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
            <option value="Chandigarh">Chandigarh</option>
            <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
            <option value="Daman and Diu">Daman and Diu</option>
            <option value="Delhi">Delhi</option>
            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
            <option value="Ladakh">Ladakh</option>
            <option value="Lakshadeep">Lakshadeep</option>
            <option value="Pondicherry">Pondicherry</option>
        </select>
        </div>
            <div class="col-3">
              <label class="dropdown-header" >From:</label>
              <input type="date" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="dropdown-header">To:</label>
             <input type="date" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="dropdown-header"> </label>
            <input type="submit" value="Submit">
          </div>
    </div>
      </form>
      </div>


      <div class="blo-dto">
      <h3 class="hhh3"> Certificate Issued - CPO/CAPF</h3>
  <form action="certificate_issued_cpo.php" method="post">
    <div class="row">
    <div class="col-3">
    <li class="dropdown-header">CPO / CAPF</li>
    <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="stateut" required>
    <option value="" selected="">Choose...</option>
			<option value="ALL">ALL</option>
            <option value="Assam Rifles">Assam Rifles</option>
            <option value="Border Security Force">Border Security Force</option>
            <option value="Bureau of Civil Aviation Security">Bureau of Civil Aviation Security</option>
            <option value="Bureau of Police Research &amp; Development">Bureau of Police Research &amp; Development</option>
            <option value="Central Bureau of Investigation">Central Bureau of Investigation</option>
            <option value="Central Industrial Security Force">Central Industrial Security Force</option>
            <option value="Central Reserve Police Force">Central Reserve Police Force</option>
            <option value="Directorate of Coordination Police Wireless (DCPW) ">Directorate of Coordination Police Wireless (DCPW) </option>
            <option value="Intelligence Bureau">Intelligence Bureau</option>
            <option value="Indo-Tibetan Border Police Force">Indo-Tibetan Border Police Force</option>
            <option value="Narcotics Control Bureau">Narcotics Control Bureau</option>
            <option value="National Crime Records Bureau">National Crime Records Bureau</option>
            <option value="National Disaster Response Force">National Disaster Response Force</option>
            <option value="National Institute of Criminology and Forensic Science">National Institute of Criminology and Forensic Science</option>
            <option value="National Security Guards">National Security Guards</option>
            <option value="North Eastern Police Academy (NEPA)">North Eastern Police Academy (NEPA)</option>
            <option value="Railway Protection Force">Railway Protection Force</option>
            <option value="Sashastra Seema Bal (SSB)">Sashastra Seema Bal (SSB)</option>
            <option value="Special Protection Group">Special Protection Group</option>
            <option value="SVP National Police Academy">SVP National Police Academy</option>
            <option value="Others">Others</option>
        </select>
        </div>
            <div class="col-3">
              <label class="dropdown-header" >From:</label>
              <input type="date" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="dropdown-header">To:</label>
             <input type="date" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="dropdown-header"> </label>
            <input type="submit" value="Submit">
          </div>
    </div>
      </form>
      </div>
	  
	  
	  <div class="blo-dto">
      <h3 class="hhh6"> Other Users Certificate Issued</h3>
  <form action="otherusers_cert.php" method="post">
    <div class="row">
    <div class="col-3">
    <label class="lhead">Other Users Certificate Issued</label>
    <select class="form-select form-select-lg mb-3 select-lg1" aria-label=".form-select-lg example" name="stateut" required>
    <option value="" selected="">Choose...</option>
            <option value="Assam Rifles">Other Users</option>
        </select>
        </div>
            <div class="col-3">
              <label class="lhead" >From:</label>
              <input type="date" class="select-lg2" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="lhead">To:</label>
             <input type="date" class="select-lg2" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="lhead" style="margin-top: 40%;"> </label>
            <input type="submit" class="select-lg2" value="Submit">
          </div>
    </div>
      </form>
      </div>
	  
	  <div class="blo-dto">
      <h3 class="hhh6"> Other Users</h3>
  <form action="otherusers.php" method="post">
    <div class="row">
    <div class="col-3">
    <label class="lhead">Other Users</label>
    <select class="form-select form-select-lg mb-3 select-lg1" aria-label=".form-select-lg example" name="stateut" required>
    <option value="" selected="">Choose...</option>
            <option value="Assam Rifles">Other Users</option>
        </select>
        </div>
            <div class="col-3">
              <label class="lhead" >From:</label>
              <input type="date" class="select-lg2" id="dt_from" name="dt_from">
              </div>
            <div class="col-3">
             <label class="lhead">To:</label>
             <input type="date" class="select-lg2" id="dt_to" name="dt_to">
          </div>
          <div class="col-3">
          <label class="lhead" style="margin-top: 40%;"> </label>
            <input type="submit" class="select-lg2" value="Submit">
          </div>
    </div>
      </form>
      </div>



</div>
<!-------------------------------->

<?php
}
echo $OUTPUT->footer();
?>
<style>
  .blo-dto{
    padding: 10px;
    border: 2px black;
    border: 4px solid #009fb6;
  }
.hhh3{
    text-align: center;
    font-size: 31px;
    background-color: #bfd7ed;
    padding: 10px;
}

  </style>
