<?php 
class route {
	public $page = '';
	public $file = '';
	public $type = '';
	public $title = '';
	public $description = '';
	public $keywords = '';
	public $canonical = '';
	public $image = '';
	public $other_tags = '';
	public $style ='';
	public $script ='';
	public function __construct(){
		global $db, $site, $logged_user;
		$this->page = isset($_GET["page"])?$site->str2url($_GET["page"]):'home';
		if($this->page==AdminURL){
			$v0 = isset($_GET['v0'])?$site->str2url($_GET['v0']): ($logged_user==false?'login':'dashboard');
			$v0 = ($logged_user && $logged_user->role!='main-admin' && $logged_user->role!='sub-admin')?(isset($_GET['v0'])?$site->str2url($_GET['v0']):'dashboard'):$v0;
			$this->title ='Admin';
			$this->type ='admin';
			$this->file = $logged_user==false?'login':$v0;
			$this->page = $v0;
		}elseif($this->page=='ajax'){
			$this->type ='ajax';
			$this->page = isset($_GET['v0'])?$site->str2url($_GET['v0']):'';
			$this->file = isset($_GET['v1'])?$site->str2url($_GET['v1']):'';
		}else{
			$this->type ='site';
			$getPage = $db->get('pages', array('slug'=>$this->page));
			if($getPage){
				$options = $db->options(array("title"));
				$this->file = $getPage->template;
				$this->type = $getPage->type;
				$this->title= $getPage->title !=''?$getPage->title:($options->title!=''?$options->title.' - ':'').$getPage->heading;
				$this->description = $getPage->metades;
				$this->keywords = $getPage->keywords;
				$this->canonical = $getPage->canonical;
				
				//og:image changing to particular blog image
				if($this->file == 'blog-detail'){
					$blogImage = $db->get('blog', array('pageid'=>$getPage->id), 'image');
					$this->image = 'uploads/blogs/'.$blogImage->image;
				}

				if(isset($_GET['v0'])){
					$v0 = $site->esc($_GET['v0']);
					if($v0!=''){
						$getSubpage = $db->get('pages', array('slug'=>$v0));
						if($getSubpage){
							$this->title= $getSubpage->title !=''?$getSubpage->title:$this->title;
							$this->description = $getSubpage->metades!=''?$getSubpage->metades:$this->description;
							$this->keywords    =  $getSubpage->keywords!=''?$getSubpage->keywords:$this->keywords;
							$this->canonical   = $getSubpage->canonical;
						}
					}
				}
				
				
			}else{
				$this->file = '404.php';
				$this->page = '404';
				$this->title ='404';
			}
		}
	}
}
$GLOBALS["route"] = new route();
?>