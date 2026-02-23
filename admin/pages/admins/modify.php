<?php 
## posting
$id = isset($_GET['v2'])?$_GET['v2']:'new';
$is_new = $id =='new';
$getAdmin = $db->get('admin', array('id'=>$id));
if($id!='new' && $getAdmin==false){
    $site->redirect($site->adminurl.'admins/');
}
if(isset($_POST["username"],$_POST["email"],$_POST["name"])){
    $name = $site->esc($_POST["name"]);
	$username = $site->str2url($site->esc($_POST["username"]));
	$email = $site->esc($_POST["email"]);
	$pass1 = isset($_POST["pass1"])?$site->esc($_POST["pass1"]):'';
	$pass2 = isset($_POST["pass2"])?$site->esc($_POST["pass2"]):'';
    $changepwd = isset($_POST["change-pass"])?1:0;
    $active = $site->esc($_POST["active"]);
    $checkPwd = ($changepwd || $is_new)? $pass1!="" && $pass1==$pass2:1;
	if($name!="" && $site->is_mail($email) && !is_numeric($username) && $checkPwd){
        $checkUser = $is_new?$db->get('admin', array('username'=>$username), 'id'):$db->get('admin', array('username'=>$username, '#cus'=>'id!='.$id), 'id');
		if($checkUser==false){
            $access = isset($_POST["privilage"])?implode('|', $_POST["privilage"]):'';
            $data = array('name'=>$name, 'username'=>$username, 'email'=>$email, 'active'=>$active, 'access'=>'|'.$access.'|');
            if($is_new){
                $data["password"] = sha1($pass1);
                $data["role"] = 'sub-admin';
                $id = $db->insert("admin", $data);
                $site->msg('Added admin successfully.', 'success');
            }else{
                $changepwd?$data["password"] = sha1($pass1):'';
                $db->update("admin", array('id'=>$id), $data); 
                $site->msg('Updated admin successfully.', 'success');
            }
            $site->redirect($site->adminurl.'admins/modify/'.$id.'/');
		}else{
			$site->msg('Username Already exist.', 'error');
		}
	}
    $site->msg('Username already exist', 'error');
	$site->redirect($site->adminurl.'admins/');
}
?>
<div class="row">
    <div class="col-lg-12">
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label"><?php echo $is_new?'Add':'Edit'?> Admin</h3>
                </div>
                <div class="mt-5">
                    <?php 
                    echo '<a href="admins/" class="text-right btn btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                    if(!$is_new){
                        echo '<a href="admins/modify/new/" class="text-right btn btn-primary font-weight-bold"> <i class="la la-plus"> </i> Add New</a>';
                    }
                    ?>
                </div>
            </div>
            <form class="form" method="POST" action="" id="defaultform" enctype="multipart/form-data">
                <div class="card-body">
                    <div class="form-group">
                        <label>Name:</label>
                        <input class="form-control" name="name" type="text" data-type="string"
                        value="<?php echo $getAdmin!=false?$getAdmin->name:''?>" placeholder="Full Name">
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Email:</label>
                         <input class="form-control" name="email" data-type="email" value="<?php echo $getAdmin!=false?$getAdmin->email:''?>" placeholder="Email">
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Username:</label>
                         <input class="form-control" name="username" data-type="string" value="<?php echo $getAdmin!=false?$getAdmin->username:''?>" placeholder="Username">
                    </div>
                    <?php 
                    if(!$is_new){
                        ?>
                        <div class="form-check form-check-custom form-check-solid me-9 mt-4">
                            <input class="form-check-input" type="checkbox" name="change-pass" id="changepassword" class="change-pass" /> 

                            <label class="form-check-label ms-3 text-dark" for="changepassword">change password</label>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="pass-ops <?php echo !$is_new?'d-none':''?>">
                        <div class="separator separator-dashed my-5"></div>
                        <div class="form-group">
                            <label>Password:</label>
                             <input class="form-control"  name="pass1" type="password" id="inputPassword" value="" placeholder="Password" >
                        </div>
                        <div class="separator separator-dashed my-5"></div>
                        <div class="form-group">
                            <label>Confirm Password:</label>
                             <input class="form-control"  name="pass2" type="password"  id="inputVarifyPassword" value="" placeholder="Confirm Password" data-type="func" data-func="checkpass" data-errormsg="Password mismatch">
                        </div>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label class="mb-5">Privileges</label>

                        <div class="d-flex text-dark h-100 flex-wrap" >
                            <?php 
                            $accessArray = $getAdmin!=false && $getAdmin->access!=''?explode('|', trim($getAdmin->access,'|')):array();
                            foreach($admin->get_access() as $key=>$privilage){
                                ?>
                                <div class="form-check form-check-custom form-check-solid me-9 mb-5">
                                    <input class="form-check-input" <?php echo in_array($key, $accessArray)?'checked':''?> type="checkbox" name="privilage[]" value="<?php echo $key; ?>" id="<?php echo $key; ?>" />
                                    <label class="form-check-label ms-3 text-dark" for="<?php echo $key; ?>"><?php echo ucwords(str_replace("-", " ", $privilage)); ?></label>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <!--<div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Role</label>
                         <select class="form-control" name="role" placeholder="Username">
                            <option value="sub-admin" <?php //echo $id!='new'?($getAdmin->role=='sub-admin'?'selected':''):''?>>Sub admin</option>
                             <option value="0" <?php //echo $id!='new'?($getAdmin->active=='agent'?'selected':''):''?>>Blocked</option> 
                         </select>
                    </div>-->
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Active</label>
                         <select class="form-control" name="active" placeholder="Username">
                            <option value="1" <?php echo $id!='new'?($getAdmin->active==1?'selected':''):''?>>Active</option>
                            <option value="0" <?php echo $id!='new'?($getAdmin->active==0?'selected':''):''?>>Blocked</option>
                         </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button name="subOption" class="btn btn-primary mr-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php 
$account->addfooterjs('admins', array($assetUrl.'pagejs/admins.js'));
?>