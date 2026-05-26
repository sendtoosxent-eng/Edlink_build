
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Application Form | KINGSWAY NURSERY &amp;amp;  PRIMARY SCHOOL</title>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<style>
body { font-family:"Segoe UI",sans-serif; background:#f3f4f6; margin:0; }
.container { max-width:800px; margin:30px auto; background:white; border-radius:12px; padding:25px 30px; box-shadow:0 6px 20px rgba(0,0,0,0.1); }

h6 {
    color: #0078d7;
    text-align: center;
    margin-bottom: 15px;
    font-weight: 700;
    font-size: 18px;
}

@media screen and (max-width: 768px) {
    h6 {
        font-size: 16px;
        margin-bottom: 12px;
    }
}

@media screen and (max-width: 480px) {
    h6 {
        font-size: 14px;
        margin-bottom: 10px;
    }
}

label { font-weight:600; color:#555; margin-top:8px; display:block; }
.w3-input, select, textarea { padding:8px 10px; font-size:15px; border-radius:4px; border:1px solid #ccc; }
.w3-input:focus, select:focus, textarea:focus { border-color: #0078d7; box-shadow:0 0 5px rgba(0,120,215,0.3); }
.w3-button { padding:10px 14px; font-size:15px; border-radius:5px; width:50%; margin:auto; display:block; background:#0078d7; color:white; font-weight:600; border:none; }
.w3-button:hover { background:#2980b9; }
.error, .success { padding:10px; font-size:14px; margin-bottom:15px; border-radius:6px; }
.error { background:#f8d7da; color:#842029; border-left:5px solid #f5c2c7; }
.success { background:#d1e7dd; color:#0f5132; border-left:5px solid #badbcc; }
.required { color:red; font-weight:bold; }
.w3-input1 { padding:8px 10px; font-size:15px; border-radius:4px; border:1px solid #ccc; }
.note-text { font-size:13px; color:#666; margin-top:4px; margin-bottom:10px; }
@media print { .no-print { display:none !important; } }
</style>
</head>
<body>

<div class="container w3-card-4">
<div class="w3-container w3-center w3-padding-small" style="border-bottom:2px solid #ccc;">
    <img src='https://app-data.kingswayschools.ac.ug/media/logo/d0080f2952be95837efdf3852f343e71_logo.png' 
                 width='127' 
                 height='150' 
                 alt=''>    <h6>KINGSWAY NURSERY &amp;  PRIMARY SCHOOL</h6>
    <p class="w3-small w3-text-gray">Tel: +256705331533,+256772490120,+256772481750  | Email: info@kingswayschools.ac.ug</p>
	<p class="w3-text-gray w3-small">Application Form - Academic Year 2026</p>
    
</div>

<div class="w3-container w3-center w3-margin-top">
    <h3 class="w3-text-teal">Student Application Form</h3>
</div>



<form method="POST" enctype="multipart/form-data" autocomplete="off">
<h4><strong>Student Details</strong></h4>

<label>Surname <span class="required">*</span></label>
<input name="surname" type="text" required class="w3-input" maxlength="35" value="">

<label>Given Name(s) <span class="required">*</span></label>
<input name="given_name" type="text" required class="w3-input" maxlength="35" value="">

<label>Sex <span class="required">*</span></label>
<select class="w3-input" name="sex" required>
<option value="">--Select--</option>
<option value="M" >Male</option>
<option value="F" >Female</option>
</select>

<label>Date of Birth <span class="required">*</span></label>
<input type="date" name="dob" class="w3-input" required max="2026-05-22" value="">

<label>Class <span class="required">*</span></label>
<select class="w3-input" name="class" required>
<option value="">--Select Class--</option>
<option value="43" >
BABY</option>
<option value="44" >
MIDDLE</option>
<option value="45" >
TOP</option>
<option value="53" >
RECEPTION</option>
<option value="46" >
P.1</option>
<option value="47" >
P.2</option>
<option value="48" >
P.3</option>
<option value="49" >
P.4</option>
<option value="50" >
P.5</option>
<option value="51" >
P.6</option>
<option value="52" >
P.7</option>
</select>

<label>Section <span class="required">*</span></label>
<select class="w3-input" name="section" required>
<option value="">--Select Section--</option>
<option value="4" >
Day</option>
<option value="5" >
Boarding</option>
</select>

<label>Nationality <span class="required">*</span></label>
<select class="w3-input" name="nationality" required>
<option value="">--Select Nationality--</option>
<option value="Citizen" >Citizen</option><option value="Foreign" >Foreign</option></select>

<label>Religion <span class="required">*</span></label>
<select class="w3-input" name="religion" required>
<option value="">--Select Religion--</option>
<option value="Anglican" >Anglican</option><option value="Catholic" >Catholic</option><option value="Muslim" >Muslim</option><option value="Others" >Others</option></select>

<label>Student Address <span class="required">*</span></label>
<input name="student_address" type="text" class="w3-input" required maxlength="40" placeholder="Enter student address" value="">

<h4><strong>Parent Details</strong></h4>
<p class="note-text">Provide at least one parent detail below (Father or Mother).</p>

<div class="w3-row-padding" style="margin-bottom:10px;">
    <div class="w3-half">
        <label>Father's Name</label>
        <input name="father_name" type="text" class="w3-input" maxlength="40"
        placeholder="Enter father's full name"
        value="">
    </div>

    <div class="w3-half">
        <label>Father's Contact</label>
        <input name="father_contact" type="tel" class="w3-input" maxlength="15"
        placeholder="Enter phone number"
        pattern="\d{6,15}" title="6-15 digits only"
        value=""
        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
    </div>
</div>

<div class="w3-row-padding" style="margin-bottom:10px;">
    <div class="w3-half">
        <label>Father Identification Type</label>
        <select name="father_id_type" class="w3-input">
            <option value="">--Select--</option>
                            <option value="National ID" >
                    National ID                </option>
                            <option value="Passport" >
                    Passport                </option>
                    </select>
    </div>

    <div class="w3-half">
        <label>Father Identification Number</label>
        <input name="father_id_number" type="text" class="w3-input" maxlength="40"
        placeholder="Enter identification number"
        value="">
    </div>
</div>

<div class="w3-row-padding" style="margin-bottom:10px;">
    <div class="w3-half">
        <label>Mother's Name</label>
        <input name="mother_name" type="text" class="w3-input" maxlength="40"
        placeholder="Enter mother's full name"
        value="">
    </div>

    <div class="w3-half">
        <label>Mother's Contact</label>
        <input name="mother_contact" type="tel" class="w3-input" maxlength="15"
        placeholder="Enter phone number"
        pattern="\d{6,15}" title="6-15 digits only"
        value=""
        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
    </div>
</div>

<div class="w3-row-padding" style="margin-bottom:10px;">
    <div class="w3-half">
        <label>Mother Identification Type</label>
        <select name="mother_id_type" class="w3-input">
            <option value="">--Select--</option>
                            <option value="National ID" >
                    National ID                </option>
                            <option value="Passport" >
                    Passport                </option>
                    </select>
    </div>

    <div class="w3-half">
        <label>Mother Identification Number</label>
        <input name="mother_id_number" type="text" class="w3-input" maxlength="40"
        placeholder="Enter identification number"
        value="">
    </div>
</div>

<label>Physical Address <span class="required">*</span></label>
<input name="parent_address" type="text" class="w3-input" required maxlength="40"
placeholder="Enter home address"
value="">



<h4><strong>Academic Background</strong></h4>

<label>Learners Identification Number (LIN)</label>
<input name="student_lin" type="text" class="w3-input" maxlength="20" placeholder="Enter Learner's ID" value="">

<label>Former School</label>
<input name="previous_school" type="text" class="w3-input" maxlength="120" value="">

<label>Previous Report Card / Transcript (Optional, max 2MB)</label>
<input type="file" class="w3-input1" name="report_card" accept=".pdf,.jpg,.jpeg,.png">
	
<h4><strong>Application Filled By</strong></h4>
<p class="note-text">Provide the details of the person who filled in this application form.</p>

<div class="w3-row-padding" style="margin-bottom:10px;">
    <div class="w3-half">
        <label>Full Name <span class="required">*</span></label>
        <input name="filled_by_name" type="text" class="w3-input" maxlength="60"
        placeholder="Enter full name"
        required
        value="">
    </div>

    <div class="w3-half">
        <label>Contact <span class="required">*</span></label>
        <input name="filled_by_contact" type="tel" class="w3-input" maxlength="15"
        placeholder="Enter contact number"
        required
        pattern="\d{6,15}" title="6-15 digits only"
        value=""
        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
    </div>
</div>

<hr>

<label>How did you know about us? <span class="required">*</span></label>
<select class="w3-select w3-border" name="sch_info_src" required>
<option value="" disabled selected>Select one</option>
<option value="1" >
School Website</option>
<option value="2" >
Social Media (e.g.Facebook, TikTok,X)</option>
<option value="3" >
Advertisement (e.g., TV, Newspaper)</option>
<option value="4" >
Friend/Family Recommendation</option>
<option value="5" >
School/Community Events (e.g., Sports, Contests)</option>
<option value="6" >
Brand Ambassador</option>
<option value="7" >
Signpost/Billboard</option>
<option value="8" >
Physical Visit</option>
</select>

<div class="w3-margin-top" style="margin-top:15px;">
    <label style="display:flex; align-items:flex-start; gap:8px; cursor:pointer;">
        <input type="checkbox" name="accept_rules" required style="margin-top:3px;" >

        <span style="font-size:14px; color:#444; line-height:1.5;">
            I confirm that I have read and understood the
                        <a href="assets/rules.pdf" target="_blank"
               title="Click here to read the School Rules and Regulations"
               style="color:#b71c1c; text-decoration:none; font-weight:600;"
               onmouseover="this.style.textDecoration='underline'"
               onmouseout="this.style.textDecoration='none'">
               School Rules and Regulations
            </a>.
        </span>

        <span class="required">*</span>
    </label>
</div>

<input type="text" name="website" style="display:none">

<br>
<button class="w3-button" type="submit">Submit Application</button>
</form>

<div class="w3-center w3-margin-top no-print">
<button type="button" onclick="window.print()" class="w3-button w3-light-grey w3-round w3-small" title="Print Admission Form">🖨️ Print</button>
</div>
</div>

</body>
</html>
