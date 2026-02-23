<?php 
class admin {
	private $db;
	private $menus = array();
	private $access = '|home|about|patient|practice|services|media|faq|testimonial|blog|newsletter|appointments|download|sms-opt-in|landing-page-enquiries|site-options|seo|';
	public $pages = array();
	public function __construct(){
		global $db;
		$this->db = $db;
	}
	public function get_logged(){
		global $site;
		$r = false;
		if(isset($_SESSION['log'])){
			$r = $this->db->get('admin', array('username'=>$site->esc($_SESSION['log']['uname']), 'password'=>$site->esc($_SESSION['log']['pword'])),
			'name, username, email, role, access, id');
		}
		return $r;
	}
	public function have_access($name, $obj){
		return $obj!=false && ($obj->role=='main-admin' || $obj->role=='agent' || preg_match('/'.preg_quote('|'.$name.'|').'/', $obj->access));
	}
	public function menu($id, $name, $link, $icon='fa-th', $heading=''){
		$this->menus[$id] = array('label'=>$name, 'link'=>$link, 'submenu'=>array(),  'icon'=>$icon, 'heading'=>$heading);
	}
	public function submenu($id, $name, $link){
		$this->menus[$id]['submenu'][] = array('label'=>$name, 'link'=>$link);
	}
	public function getAdminMenu() {
		return $this->menus;
	}
	public function add_access($privilage){
		$this->privilages .= '|$privilage|';
	}
	public function get_access(){
		$privilage = array_unique(array_filter(array_map('trim', explode('|', $this->access))));
		foreach($privilage as $key=>$privi){
			$privilage[$privi] = ucwords(str_replace(array('-', '_'), ' ', $privi));
			unset($privilage[$key]);
		}
		return $privilage;
	}
	public function addPage($name, $page){
		$this->pages[$name] = $page;
	}
}
$admin = new admin();
$logged_user = $admin->get_logged();

/* ----------CMS MENU START HERE-------------- */
if($admin->have_access('home', $logged_user)){
	$admin->menu('home', 'Home', 'home/',  'fa-home', 'CMS');
	$admin->submenu('home', 'Main Banner', 'home/banner/');
	$admin->submenu('home', 'Scrolling Content', 'home/marquee/');
	$admin->submenu('home', 'Sliding Banner', 'home/sub-banner/');
	$admin->submenu('home', 'About', 'home/about/');
	$admin->submenu('home', 'Patients', 'home/patient/');
	$admin->submenu('home', 'Physician/Medical Personnel', 'home/physician/');
	$admin->submenu('home', 'Practice', 'home/practice/');
	$admin->submenu('home', 'Philanthropy', 'home/philanthropy/');
	$admin->submenu('home', 'Popup Banner', 'home/popup/');
}
if($admin->have_access('about', $logged_user)){
	$admin->menu('about', 'About', 'about/',  'fa-globe');
	$admin->submenu('about', 'Our Physician', 'about/physician/');
	$admin->submenu('about', 'Collaborating Provider', 'about/staff/');
	$admin->submenu('about', 'Partners', 'about/partner/');
	//$admin->submenu('about', 'Staff', 'about/about-staff/');
}
if($admin->have_access('patient', $logged_user)){
	$admin->menu('patient', 'Patient', 'patient/', 'fa-file-medical');
	$admin->submenu('patient', 'Forms', 'patient/');
	$admin->submenu('patient', 'Insurance we Accept', 'patient/insurance/');
	$admin->submenu('patient', 'Self Pay Options', 'patient/self-pay/');
}
if($admin->have_access('practice', $logged_user)){
	$admin->menu('practice', 'Practice', 'practice/',  'fa-notes-medical');
	$admin->submenu('practice', 'Forms', 'practice/form/');
	$admin->submenu('practice', 'Category', 'practice/category/');
	$admin->submenu('practice', 'Forum Tags', 'practice/tag/');
}
if($admin->have_access('services', $logged_user)){
    $admin->menu('service', 'Services', 'service/', 'fa-mercury');
	$admin->submenu('service', 'Conditions we treat', 'service/condition/');
	$admin->submenu('service', 'Consultations', 'service/consultation/');
	$admin->submenu('service', 'Pain Procedures', 'service/pain/');
	$admin->submenu('service', 'Surgeries we do', 'service/surgery/');
	$admin->submenu('service', 'Rehabilitation & Recovery', 'service/recovery/');
}
if($admin->have_access('media', $logged_user)){
	$admin->menu('media', 'Media', 'media/', 'fa-image');
	$admin->submenu('media', 'Gallery', 'media/gallery/');
	$admin->submenu('media', 'Events', 'media/event/');
	$admin->submenu('media', 'Article', 'media/article/');
}
if($admin->have_access('faq', $logged_user)){
	$admin->menu('faq', 'FAQ', 'faq/patient/', 'fa-question');
	//$admin->submenu('faq', 'Patient FAQ', 'faq/patient/');
}
if($admin->have_access('testimonial', $logged_user)){
	$admin->menu('testimonial', 'Testimonial', 'testimonial/', 'fa-user-tag');
	$admin->submenu('testimonial', 'Patient Testimonial', 'testimonial/patient/');
	$admin->submenu('testimonial', 'Physician Testimonial', 'testimonial/physician/');
}
if($admin->have_access('blog', $logged_user)){
	$admin->menu('blog', 'Blog', 'blog/', 'fa-bullhorn');
	$admin->submenu('blog', 'Patient Blog', 'blog/patient/');
	$admin->submenu('blog', 'Physician Blog', 'blog/physician/');
	$admin->submenu('blog', 'Blog Category', 'blog/category/');
}
/* ----------CMS MENU END HERE-------------- */

/* --------- FORMS MENU START HERE ---------- */
if($admin->have_access('newsletter', $logged_user)){
	$admin->menu('subscription', 'Newsletter', 'subscription/', 'fa-users');
}
if($admin->have_access('appointments', $logged_user)){
	$admin->menu('appointment', 'Appointments', 'appointment/', 'fa-user-md');
}
if($admin->have_access('download', $logged_user)){
	$admin->menu('download', 'Downloads', 'download/', 'fa-file-download');
	$admin->submenu('download', 'Surgery Handbook', 'download/');
	$admin->submenu('download', 'Injection Handbook', 'download/injection/');
}
if($admin->have_access('sms-opt-in', $logged_user)){
	$admin->menu('sms-opt', 'SMS Opt-in', 'sms/', 'fa-envelope');
}
if($admin->have_access('landing-page-enquiries', $logged_user)){
	$admin->menu('landing', 'Landing Page Enquiries', 'lp-enquiry/', 'fa-envelope-open-text');
}
/* --------- FORMS MENU END HERE ---------- */

/* ----------OPTIONS MENU START HERE-------------- */
if($admin->have_access('site-options', $logged_user)){
	$admin->menu('options', 'Site Options', 'options/', 'fa-th', 'Options');
	$admin->submenu('options', 'General Options', 'options/general/');
	$admin->submenu('options', 'Contact Info', 'options/contact/');
	$admin->submenu('options', 'Social Media', 'options/social/');
	$admin->submenu('options', 'Scripts', 'options/script/');
}
if($admin->have_access('seo', $logged_user)){
	$admin->menu('pages', 'SEO', 'pages/', ' fa-file');
}
if($admin->have_access('admins', $logged_user)){
	$admin->menu('admins', 'Admins', 'admins/', ' fa-user');
}
/* ----------OPTIONS MENU END HERE-------------- */
?>