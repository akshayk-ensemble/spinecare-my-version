<?php
error_reporting(preg_match('/^(localhost)$/', $_SERVER['HTTP_HOST'])? E_ALL:0);
ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
## defining root variables
define('sitepath', dirname(dirname(__FILE__)));
## including config
require_once('config.php');
## connection to db
$pdo = new PDO('mysql:host='.DBHOST.';dbname='.DBNAME, DBUSER, DBPASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'));
include "db.php";
## checking session
$session_path = sitepath."/application/session_data_files";
!is_dir($session_path)?mkdir($session_path):0;
session_save_path($session_path);
session_start();
## starting ob
ob_start();
## creating object
$site = new site();
## converting urls
$site->convert_url();
date_default_timezone_set(TimeZone);
$date = date("Y-m-d");
$datetime = date("Y-m-d H:i:s");
class site {	
	public $domain    = "";
	public $basedir   = "";
	public $adminurl  = "";
	public $local     = false;
	public $is_admin  = false;
	public function __construct(){
		$this->basedir  = sitepath.(!preg_match("/\/$/", $this->basedir)?"/":"");
		$diroot         = str_replace(str_replace("\\", "/", $_SERVER["DOCUMENT_ROOT"]), "", str_replace("\\", "/", $this->basedir));
		$this->domain   = "http".(isset($_SERVER["HTTPS"])?"s":"")."://".$_SERVER["HTTP_HOST"];
		$this->domain   .= (!preg_match("/\/$/", $this->domain) && !preg_match("/^\//", $diroot)?"/":"").$diroot;
		$this->domain   .= !preg_match("/\/$/", $this->domain)?"/":"";
		$this->local    =  preg_match("/localhost/", $_SERVER['HTTP_HOST']);
		$this->is_admin =  strstr($_SERVER["REQUEST_URI"],AdminURL)||strstr($_SERVER["REQUEST_URI"],'ajax');
		$this->adminurl =  $this->domain.AdminURL.'/'; 
		$this->admindir =  AdminFolder.'/pages/'; 
	}
	public function convert_url(){
		if(isset($_GET["para"])){
			$para = $this->esc($_GET["para"]);
			$para = preg_replace('/\/$/', '', $para);
			$para = preg_replace('/\.html$/', '', $para);
			$para = explode("/",$para);
			$ind  = -1;
			foreach($para as $var){
				if(!isset($_GET["page"])){ $_GET["page"] = $var; }else{ $_GET["v$ind"] = $var;}
				$ind++;
			}
			array_shift($para);
			unset($_GET["para"]);
		}
		$request = $_SERVER["REQUEST_URI"];
		$request = explode("?",$request);
		if(count($request)>1){
			$request = $request[1];
			$request = explode("&", $request);
			foreach($request as $var_items){
				$var_items = explode("=", $var_items);
				$var_items[1]=count($var_items)<2?"true":$var_items[1];
				if($var_items[0]!=""){
					$_GET[$var_items[0]] = urldecode($var_items[1]);
				}
			}
		}
	}
	public function esc($string, $filters=""){
		$string = is_string($string) || is_numeric($string)?$string:"";
		$string = trim(stripslashes($string));
		preg_match("/strip_non_utf8/i", $filters)?$string = preg_replace('/[^\x00-\x7f\xA9\xAE\xA3\xA5]|(\&\#[0-9]{1,}\;)/', '', $string):0;
		preg_match("/strip_tags/i", $filters)?$string = strip_tags($string):0;
		preg_match("/html_encode/i", $filters)?$string = htmlentities($string, ENT_IGNORE):0;
		preg_match("/html_encode/i", $filters)?$string = str_replace("'", "&#39;", $string):0;
		preg_match("/phone/i", $filters)?$string = preg_replace('/[^0-9]/', '', $string):0;
		return $string;
	}
	public function is_mail($a){
		return filter_var($a, FILTER_VALIDATE_EMAIL);
	}
	public function extn($fname){
	    $fname=explode('.',$fname);
	    return strtolower($fname[count($fname)-1]);
	}
	public function str2url($name){
		$file_name = strtolower($name);
		$file_name = preg_replace('/[^0-9a-zA-Z]/',"-",$file_name);
		$file_name = preg_replace('/--+/',"-",$file_name);
		$file_name = preg_replace('/\-$|^\-/',"",$file_name);
		return $file_name;
	}
	public function show_html($a){
		$rslt=html_entity_decode($a);
		$rslt=str_replace("&#39;","'",$rslt);
		return $rslt;
	}
	public function only_text($text){
		return trim(preg_replace("/\r|\n/", " ", preg_replace("/\&[a-zA-Z0-9]{1,}\;|\\\"/", "", strip_tags($text))));
	}
	public function more($str = "", $len = 100){
		$str = html_entity_decode($str);
		$str = strip_tags($str);
		$str = strlen($str)>$len?substr($str,0,$len)."..":$str ;
		return $str;
	}
	public function money($num){
		$num = $num+0;
		return preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $num);
	}
	public function msg($msg="An error occurred. Cannot perform this action",$status="error", $button=true){
		$_SESSION['msg']=array($msg,$status,$button);
	}
	public function showsitemsg(){
		if(isset($_SESSION['msg'])){
			$arr = $_SESSION['msg'];
			switch($arr[1]){
				case "success":
					$type = 'alert-success';
					break;
				case "info":
					$type = 'alert-warning';
					break;	
				default:
					$icon = 'fa-info-circle';
					$type = 'alert-danger';
					break;
			}
			echo '<div class="alert '.$type.' align-items-center ">
                '.$arr[0].'
            </div>';
			unset($_SESSION['msg']);
		}
	}
	public function showmsg(){
		if(isset($_SESSION['msg'])){
			$arr = $_SESSION['msg'];
			switch($arr[1]){
				case "success":
					$type = 'success';
					break;
				case "warning":
					$type = 'warning';
					break;	
				default:
					$type = 'error';
					break;
			}
			?>
			<script type="text/javascript">
				Swal.fire({
	                text: "<?php echo $arr[0]?>",
	                icon: "<?php echo $type?>",
	                buttonsStyling: false,
	                confirmButtonText: "Ok, got it!",
	                customClass: {
	                    confirmButton: "btn btn-primary"
	                }
	            });
			</script>
            <?php
			unset($_SESSION['msg']);
		}
	}
	public function randomstr($len=6, $chars="uln"){
		$pattern = "";
		$pattern .= preg_match("/n/", $chars)?"1234567890":"";
		$pattern .= preg_match("/l/", $chars)?"abcdefghijklmnopqrstuvwxyz":"";
		$pattern .= preg_match("/u/", $chars)?"ABCDEFGHIJKLMNOPQRSTUVWXYZ":"";
		$pattern .= preg_match("/s/", $chars)?"@#$&*-_+":"";
		$str = "";
		if(strlen($pattern)>0){
			while(strlen($str)<$len){
				$str .= $pattern[rand(0,strlen($pattern)-1)];
			}
		}
		return $str;
	}
	public function write_file($filename,$content){
		$exist_content = "";
		if(file_exists($filename)){
			$exist_content = file_get_contents($filename);
		}
		$fp = fopen($filename, 'w');
		fwrite($fp, '<div style="overflow:hidden; font-family:arial; font-size:12px; padding-bottom:10px; margin-bottom:10px; border-bottom:1px dashed #ccc;">
		<div style="width:20%; float:left;">['.date("Y-m-d h:i:s A").']</div>
		<div style="width:79%; float:right;">'.$content.'</div></div>'.$exist_content);
		fclose($fp);
	}
	public function upload_file($fileupload, $folder="", $name="", $allowed=array(), $overwrite=1){
		$filename = $fileupload["name"];
		$rtn = 0;
		if($filename!=''){
			$ext    = $this->extn($filename);
			$folder = $folder!=''?('uploads/'.preg_replace('/^\[|\]$/', '', $folder).'/'):'';
			$upload = empty($allowed) || in_array($ext, $allowed)?1:0;
			if($upload){
				$filename   = ($name==''?$this->randomstr(10, 'ul').date('ymdhis'):$this->str2url($name));
				$file       = $filename.'.'.$ext;
				if(!$overwrite){
					$file_index = 0;
					while(file_exists($folder.$file)){
						$file_index++;
						$file = $filename."-".$file_index.".".$ext;
					}
				}
				if(move_uploaded_file($fileupload["tmp_name"], $folder.$file)){
					$rtn = $file;
				}
			}

		}
		return $rtn;
	}
	public function cropper($args=array()){
		global $site, $assetUrl;
		include(AdminFolder.'/functions/cropper.php');
	}
	public function uploadCropper($file, $width=300, $height="auto"){
		$ret="";
		if(isset($file)){
			$folder = 'uploads/cropper/';
			if(!is_dir($folder)){
				mkdir($folder);
			}
			$name = 'cropper.jpg';
			$path = $folder.$name;
			if($file['tmp_name']!=""){
				if(move_uploaded_file($file["tmp_name"], $path)){
					$proc = $this->resize_image($path, $width, $height);
					if($proc){
						$ret = $name;
					}
				}
			}
		}
		return $ret;
	}
	public function move_file($to, $name="random"){
		global $site;
		$ret="";
		$folder = 'uploads/'.preg_replace('/^\[|\]$/', '', $to).'/';
		if(!is_dir($folder)){
			mkdir($folder);
		}
		$name = $name=="random"?$this->randomstr(40).date('ymdhis'):$name;
		$path = "$folder$name.jpg";
		$name = "$name.jpg";
		$imgFile  = $site->basedir.'uploads/cropper/cropper.jpg';
		if(file_exists($imgFile)){
			if(rename('uploads/cropper/cropper.jpg', $path)){
				$ret =$name;
			}
		}
		return $ret;
	}
	public function create_thump($file, $folder, $name="random", $sizes = array()){
		$actualimg = $this->upload_img($file, $folder, $name, '1200');
		if(!empty($sizes) && $actualimg!=''){
			$folder = 'uploads/'.preg_replace('/^\[|\]$/', '', $folder).'/';
			foreach($sizes as $val){
				$newfile = $this->make_file_variation($folder.$actualimg, $val['width'].'x'.$val['height']);
				$proc = $this->resize_image($newfile, $val['width'], $val['height'], true);
			}

			return $actualimg;
		}
	}
	public function upload_img($file, $folder, $name="random", $width=300, $height="auto", $thump=false, $top=false, $scale=false){
		$ret="";
		if(isset($file)){
			$ext = $this->extn($file['name']);
			$folder = 'uploads/'.preg_replace('/^\[|\]$/', '', $folder).'/';
			if(!is_dir($folder)){
				mkdir($folder);
			}
			$name = $name=="random"?$this->randomstr(40).date('ymdhis'):$name;
			$path = "$folder$name.$ext";
			$name = "$name.$ext";
			if($file['tmp_name']!=""){
				if(copy($file['tmp_name'], $path)){
					$proc = $this->resize_image($path, $width, $height, $thump, $top, $scale);
					if($proc){
						$ret = $name;
					}else{
						$this->remove_file($path);
					}
				}
			}
		}
		return $ret;
	}
	public function resize_image($image, $width=300, $height="auto", $thump=false, $top=false, $scale=false){
		$rtn = false;
		if(file_exists($image) && !is_dir($image)){
			$ext = $this->extn($image);
			$cnc_func = "";
			$out_fnc = "";
			if(exif_imagetype($image) === IMAGETYPE_JPEG){
				$cnc_func = "imagecreatefromjpeg";
				$out_fnc = "imagejpeg";
			}else if(exif_imagetype($image) === IMAGETYPE_PNG){
				$cnc_func = "imagecreatefrompng";
				$out_fnc = "imagepng";
			}else if(exif_imagetype($image) === IMAGETYPE_GIF){
				$cnc_func = "imagecreatefromgif";
				$out_fnc = "imagegif";
			}else if(exif_imagetype($image) === IMAGETYPE_WEBP){
				$cnc_func = "imagecreatefromwebp";
				$out_fnc = "imagewebp";
			}
			if($cnc_func!=""){
				$source = call_user_func($cnc_func, $image);
				$source_width = imagesx($source);
				$source_height = imagesy($source);
				$destination_x = 0;
				$destination_y = 0;
				$destination_width = $source_width;
				$destination_height = $source_height;
				$range = $this->limit_range($source_width, $source_height, $width, $height, ($thump?($scale?"inner":"outer"):"normal"));
				$destination_width = $range->width;
				$destination_height = $range->height;
				if($thump){
					$destination_x = round((($destination_width-$width)/2))*-1;
					$destination_y = $top?0:round((($destination_height-$height)/2))*-1;
				}
				$canvas_width = $thump?$width:$destination_width;
				$canvas_height = $thump?$height:$destination_height;
				$newImg = imagecreatetruecolor($canvas_width, $canvas_height);
				## get source solor
				$fetchColor = imagecolorat($source, 0, 0);
				$rgb = imagecolorsforindex($source, $fetchColor);
				if($ext=="png"){
					imagealphablending($newImg, false);
					imagesavealpha($newImg,true);
					$transparent = imagecolorallocatealpha($newImg, $rgb["red"], $rgb["green"], $rgb["blue"], $rgb["alpha"]);
					imagefilledrectangle($newImg, 0, 0, $canvas_width, $canvas_height, $transparent);
				}else{
					$white_im = imagecreate($canvas_width, $canvas_height);
					imagecolorallocate($white_im, $rgb["red"], $rgb["green"], $rgb["blue"]);
					imagecopyresampled($newImg, $white_im, 0, 0, 0, 0, $canvas_width, $canvas_height, $source_width, $source_height);
				}
				imagecopyresampled($newImg, $source, $destination_x, $destination_y, 0, 0, $destination_width, $destination_height, $source_width, $source_height);
				call_user_func($out_fnc, $newImg, $image);
				$rtn = true;
			}
		}
		return $rtn;
	}
	public function limit_range($org_width, $org_height, $tgt_width, $tgt_height="auto", $mode="normal"){
		$response = new stdClass();
		$response->width = $org_width;
		$response->height = $org_height;
		$autoheight = $tgt_height=="auto";
		if($org_width>$tgt_width || (!$autoheight && $org_height>$tgt_height)){
			if($mode=="outer"){
				$base = $org_height<$org_width?$org_width/$tgt_width:$org_height/$tgt_height;
				$response->width = round($org_width/$base);
				$response->height = round($org_height/$base);
				if($response->width<$tgt_width){
					$base = $response->width/$tgt_height;
					$response->width = round($response->width/$base);
					$response->height = round($response->height/$base);
				}
				if($response->height<$tgt_height){
					$base = $response->height/$tgt_height;
					$response->width = round($response->width/$base);
					$response->height = round($response->height/$base);
				}
			}else{
				$base = max(($org_width/$tgt_width), (!$autoheight?$org_height/$tgt_height:0));
				$response->width = max(1, round($org_width/$base));
				$response->height = max(1, round($org_height/$base));
			}
		}
		return $response;
	}
	public function watermark($image, $watermark, $percent){
		$stamp = imagecreatefrompng($watermark);
		$im = imagecreatefromjpeg($image);
		
		$sw = imagesx($im);
		$sh = imagesy($im);
		
		$ww = imagesx($stamp);
		$wh = imagesy($stamp);
		
		$dp = min($sw,$sh);
		
		$rsw = 100;
		$rsh = 100;
		
		if($sw>$sh){
			$dvd = ceil(($sh*$percent)/100);
			$amt = $wh/$dvd;
		}else{
			$dvd = ceil(($sw*$percent)/100);
			$amt = $ww/$dvd;
		}
		$rsw = ceil($ww/$amt);
		$rsh = ceil($wh/$amt);
		
		$px = ($sw - $rsw) / 2;
		$py = ($sh - $rsh) / 2;
		
		
		$newImg = imagecreatetruecolor($ww,$wh);
		imagealphablending($newImg, false);
		imagesavealpha($newImg,true);
		$transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
		imagefilledrectangle($newImg, 0, 0, $ww, $wh, $transparent);
		imagecopyresampled($newImg, $stamp, 0, 0, 0, 0, $rsw, $rsh, $ww, $wh);
		
		imagecopy($im, $newImg, $px, $py, 0, 0, $ww, $wh);
		
		$ext = $this->extn($image);
		switch($ext){
			case "jpg":
					imagejpeg($im, $image);
					break;
			case "jpeg":
					imagejpeg($im, $image);
					break;
			case "png":
					imagepng($im, $image);
					break;
			case "gif":
					imagegif($im, $image);
					break;
			case "bmp":
					imagewbmp($im, $image);
					break;
		}
	}
	public function format_multi_file($file){
		$file_list = array();
		if(isset($file["name"]) && is_array($file["name"])){
			foreach($file["name"] as $key=>$name){
				if($name!=""){
					$file_list[$key] = array(
						"name"=>$name, "tmp_name"=>$file["tmp_name"][$key], "type"=>$file["type"][$key], "size"=>$file["size"][$key], "error"=>$file["error"][$key]
					);
				}
			}
		}
		return $file_list;
	}
	public function remove_file($file){
		$file!="" && is_file($file)?unlink($file):0;
	}
	public function get_file_variation($file, $index){
		return preg_replace('/(.*)\.(.*)/i', "$1-$index.$2", $file);
	}
	public function make_file_variation($file, $index){
		$new_file = "";
		if(is_file($file)){
			$file_name = $this->get_file_variation($file, $index);
			if(copy($file, $file_name)){
				$new_file = $file_name;
			}
		}
		return $new_file;
	}
	public function redirect($link = ""){
		ob_clean();
		$link = $link==""?(isset($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:$this->domain):$link;
		!preg_match("/^http/", $link)?$link=$this->domain.$link:0;
		header("location:$link");
		exit;
	}
	public function mail_headers(){
		global $db;
		$options = $db->options(array("title"));
		$title = isset($options->title) && $options->title!=''?$options->title:'Website';
		$currentDomain = preg_replace('/www\./i', '', $_SERVER['SERVER_NAME']);
		$header  = "content-type:text/html\r\n";
		$header .= "from:".$title."<never-reply@".$currentDomain.">";
		return $header;
	}
	public function send_mail($to, $subject, $content, $attach=false){
		$template = $this->basedir."application/email/email.html";
		$template = is_file($template)?@file_get_contents($template):"";
		$template = $template==false?"":$template;
		$template = str_replace(array("[site-link]", "[year]", "[subject]", "[content]"), array($this->domain, date("Y"), $subject, $content), $template);
		$headers = $this->mail_headers();
		
		if($this->local){
			$this->write_file($this->basedir."mail.html", "<table cellpadding=\"7\" style=\"font-size:12px;\"><tr valign=\"top\"><td><strong>To</strong></td><td>$to".
			"</td></tr><tr valign=\"top\"><td><strong>Headers</strong></td><td>".nl2br(htmlentities($headers))."</td></tr></table>".$template);
		}else{
			return mail($to,$subject,$template,$headers);
		}
	}
	public function json($obj){
		ob_clean();
		header("content-type:application/json");
		echo json_encode($obj);
		exit;
	}
	public function pagination($args){

		$total = isset($args["total"])?intval($args["total"]):0;
		$current = isset($args["current"])?intval($args["current"]):0;
		$length = isset($args["length"])?intval($args["length"]):2;
		$link = isset($args["link"])?$args["link"]:"?pgn=%s";
		$start_link = preg_replace("/(\?|\&)$/", "", preg_replace("/([0-9a-zA-Z]){1,}\=\%s(\&*)/", "", $link));
		$liclass = isset($args["liclass"])?$args["liclass"]:'';
		$aclass = isset($args["aclass"])?$args["aclass"]:'';
		$args = isset($args["args"])?$args["args"]:false;
		if($total>1){
			$args = is_array($args)?$args:array();
			$arg_str = "";
			foreach($args as $arKey=>$arVal){
				$arg_str .= " $arKey=\"$arVal\"";
			}
			echo "<ul$arg_str>";
			$start = $current - $length;
			$end = $current + $length;
			if($start<0){
				$end += 0 - $start;
				$start = 0;
			}
			if($end>$total-1){
				$end = $total-1;
			}
			if(($end-$start)<($length*2)){
				$start -= ($length*2) - ($end-$start);
				$start = $start<0?0:$start;
			}

			echo $start>0?'<li class="'.$liclass.'"><a class="page-link '.$aclass.'" href="'.$start_link.'">First</a></li>':'';
			echo $current>0?'<li class="'.$liclass.'"><a class="page-link '.$aclass.'" href="'.($current==1?$start_link:str_replace('%s', $current-1, $link)).'">Prev</a></li>':'';
			echo $start>0 || $current>0?'<li class="separator '.$liclass.'"> <a class="page-link '.$aclass.'" href="javascript:;" >..</a></li>':'';
			for($i=$start; $i<=$end; $i++){
				echo '<li class="'.$liclass.($i==$current?' active':'').'"><a class="page-link '.$aclass.'" href="'.($i==0?$start_link:str_replace('%s', $i, $link)).'">'.($i+1).'</a></li>';
			}
			echo  $current<$total-1 || $end<($total-1)?'<li  class="separator '.$liclass.'"><a class="page-link '.$aclass.'" href="javascript:;">..</a></li>':'';
			echo $current<$total-1?'<li class="'.$liclass.'"><a class="page-link '.$aclass.'" href="'.str_replace('%s', $current+1, $link).'">Next</a></li>':'';
			echo $end<($total-1)?'<li class="'.$liclass.'"><a class="page-link '.$aclass.'" href="'.str_replace('%s', $total-1, $link).'">Last</a></li>':'';
			echo "</ul>";
		}
	}	
}
if($site->is_admin){
	include "admin.php";
}
require_once("route.php");
require_once("siteFun.php");
?>