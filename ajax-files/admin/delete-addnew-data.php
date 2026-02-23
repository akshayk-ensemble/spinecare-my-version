<?php
$rtn = 0;
if(isset($_POST['id'], $_POST['type']) && $logged_user){
	$id 	= intval($_POST['id']);
	$type 	= $site->esc($_POST['type']);

	if($id!='' && $type!=''){

		// HOME MARQUEE SECTION
		if($type == 'marquee'){
			$getMarquee = $db->get('home_marquee', array('id'=>$id));
			if($getMarquee){
				$db->delete('home_marquee', array('id'=>$id));
				$rtn = 1;
			}
		// ABOUT MEET THE DOCTOR SECTION
		}else if($type == 'meet-doctor'){
			$getSpecialties = $db->get('about_doctor_specialities', array('id'=>$id));
			if($getSpecialties){
				$db->delete('about_doctor_specialities', array('id'=>$id));
				$rtn = 1;
			}
		// ABOUT OUR PARTNER SECTION
		}else if($type == 'our-partner'){
			$getPartners = $db->get('about_our_partners', array('id'=>$id));
			if($getPartners){
				$db->delete('about_our_partners', array('id'=>$id));
				$rtn = 1;
			}
		// PATIENT FORMS SECTION
		}else if($type == 'patient-form'){
			$getForms = $db->get('patient_appointment_forms', array('id'=>$id), 'file');
			if($getForms){
				$site->remove_file('uploads/patient-form/'.$getForms->file);
				$db->delete('patient_appointment_forms', array('id'=>$id));
				$rtn = 1;
			}
		}else if($type == 'insurance'){
			$getInsurance = $db->get('insurance_we_accept', array('id'=>$id));
			if($getInsurance){
				$db->delete('insurance_we_accept', array('id'=>$id));
				$rtn = 1;
			}
		}

	}
	
}
echo $rtn;
?>