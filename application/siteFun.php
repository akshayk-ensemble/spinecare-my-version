<?php 
class siteaccount {
	private $jsfiles = array();
	public function addnoti($user, $noti, $type, $link=''){
		global $db, $datetime;
		if($user!='' &&  $noti!='' && $type!=''){
			$id = $db->insert('notification', array('userId'=>$user, 'notification'=>$noti, 'type'=>$type, 'link'=>$link, 'addedon'=>$datetime));
		}
	}
	public function addfooterjs($page, $para){
	$this->jsfiles[$page] = isset($this->jsfiles[$page])?array_merge($this->jsfiles[$page], $para):$para;
	}
	public function getfooterjs($page) {
		return $this->jsfiles[$page] ?? array();
	}
	
	public function getGooglecaptchaResponse($captcha){
		$secretKey = RecaptchaSecret;
		$resp =false;
		if($secretKey!='' && $captcha!=''){
			$url =  'https://www.google.com/recaptcha/api/siteverify?secret='.urlencode($secretKey).'&response='. urlencode($captcha);
			$response = file_get_contents($url);
			$responseKeys = json_decode($response,true);
			if($responseKeys["success"]) {
				$resp =true;
			}else{
				$resp =false;
			}
		}
		return $resp;
	}

	//Brevo Mail sending for Enquiries
	public function brevoMailSend($mailname, $mailid, $subject, $content){
        global $site, $db;
        if($mailname!='' && $site->is_mail($mailid)){

            $template = $site->basedir."application/email/email.html";
            $template = is_file($template)?@file_get_contents($template):"";
            $template = $template==false?"":$template;
            $options = $db->options(array("title"));
            $template = str_replace(array("[site-title]", "[site-link]", "[year]", "[subject]", "[content]"), array($options->title, $site->domain, date("Y"), $subject, $content), $template);

            // API endpoint and key
            $endpoint = 'https://api.brevo.com/v3/smtp/email';
            $api_key = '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';

            // Request payload
            $datas = [
                'sender' => [
                    'email' => 'surgeonspine18@gmail.com',  // change with your email address
                    'name' => $options->title,
                ],
                'to' => [
                    [
                        'name' => $mailname,
                        'email' => $mailid
                    ]
                ],
                'subject' => $subject,
                'htmlContent' => $template
            ];

            // Set cURL options
            $optionmail = [
                CURLOPT_URL => $endpoint,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($datas),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'accept: application/json',
                    'api-key: ' . $api_key,
                    'content-type: application/json'
                ]
            ];

            // Initialize cURL session
            $curl = curl_init();

            // Set cURL options
            curl_setopt_array($curl, $optionmail);

            // Execute the request
            $responsemail = curl_exec($curl);

            // Check for errors
            if ($responsemail === false) {
				return false;
                // Handle the error accordingly
            } else {
                // Decode the JSON response
                $response_data = json_decode($responsemail, true);

                // Check if JSON decoding was successful
                if ($response_data === null) {
                    return false;
                } else {
                    // Check if response contains 'messageId' key
                    if (isset($response_data['messageId'])) {
						return true;
                    } elseif (isset($response_data['error'])) {
						return false;
                    } else {
						return false;
                    }
                }
            }
            // Close cURL session
            curl_close($curl);
        }else{
			return false;
		}
    }

    //Function for getting country codes
	public function getCountryCode(){
		$countryData = array(array("code" => "+1","shortcode" => "US","name" => "United States"), array("code" => "+1","shortcode" => "CA","name" => "Canada"), array("code" => "+91","shortcode" => "IN","name" => "India"), array("code" => "+44","shortcode" => "UK","name" => "United Kingdom"));
		return $countryData;
	}
    function getCountryDetails($shortcode, $data) {
        foreach ($data as $country) {
            if ($country["shortcode"] === $shortcode) {
                return $country; // Return the matched country data
            }
        }
        return null; // Return null if no match is found
    }
    function getUserIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // In case of multiple IPs, take the first one
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
}
$account = new siteaccount();
?>