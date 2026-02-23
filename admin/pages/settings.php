<?php 
if(isset($_POST['confirmpwd'],$_POST['pwd'], $_POST['curpwd'])){
	$confirmpwd = $site->esc($_POST['confirmpwd']);
	$password = $site->esc($_POST['pwd']);
	$curpwd = $site->esc($_POST['curpwd']);
	$site->msg('Password is not same.');
	if($confirmpwd==$password && $curpwd!=''){
		$getadmin = $db->get('admin', array('id'=>$logged_user->id, 'password'=>sha1($curpwd)));
		if($getadmin){
			$pwd = sha1($password);
			$db->update('admin',array('id'=>$logged_user->id), array('password'=>$pwd));
			$_SESSION['log']['pword']=$pwd;
			$site->msg('Password succesfully changed.', 'success');
			$site->redirect();
		}
		$site->msg('Invalid Current password.');
	}
	$site->redirect();
}
if(isset($_POST['curunme'],$_POST['unme'], $_POST['confirmunme'])){
	$confirmunme = $site->esc($_POST['confirmunme']);
	$unme = $site->esc($_POST['unme']);
	$curunme = $site->esc($_POST['curunme']);
	$site->msg('Username is not same.');
	if($confirmunme==$unme && $curunme!=''){
		$getadmin = $db->get('admin', array('id'=>$logged_user->id, 'username'=>$curunme));
		if($getadmin){
			$getexists = $db->get('admin', array('#cus'=>"`id`!=$logged_user->id", 'username'=>$unme));
			if($getexists==false) {
				$db->update('admin',array('id'=>$logged_user->id), array('username'=>$unme));
				$_SESSION['log']['uname']=$unme;
				$site->msg('Username succesfully changed.', 'success');
			}
			else {
				$site->msg('Username not available', 'error');
			}
			$site->redirect();
		}
		$site->msg('Invalid Current username.');
	}
	$site->redirect();
}
?>
<div class="row">
	<div class="col-lg-6">
		<div class="card card-custom">
			<div class="card-header">
				<div class="card-title">
					<h3 class="card-label">Change Password</h3>
				</div>
			</div>
			<form class="form" method="POST" action="" id="pwdSettings">
			 	<div class="card-body">
			  		<div class="form-group">
			   			<label>Current password:</label>
			   			<input class="form-control" placeholder="Enter Current password" type="password" name="curpwd" data-label="Current password" data-type="string">
			  		</div>
			  		<div class="separator separator-dashed my-5"></div>
			  		<div class="form-group">
			   			<label>New Password:</label>
			   			<input  placeholder="Enter New password" id="password" name="pwd" data-label="Password" class="form-control" type="password" data-type="string">
			  		</div>
			  		<div class="separator separator-dashed my-5"></div>
			  		<div class="form-group">
			   			<label>Confirm Password:</label>
			   			<input placeholder="Confirm Password" data-label="Confirm Password" name="confirmpwd" class="form-control" type="password" data-type="func" data-func="checkCfmPass">
			  		</div>
			 	</div>
			 	<div class="card-footer">
			  		<button type="submit" class="btn btn-primary mr-2">Submit</button>
			 	</div>
			</form>
		</div>
	</div>
	<div class="col-lg-6">
		<div class="card card-custom">
			<div class="card-header">
				<div class="card-title">
					<h3 class="card-label">Change Username</h3>
				</div>
			</div>
			<form class="form" method="POST" action="" id="unmeSettings">
			 	<div class="card-body">
			  		<div class="form-group">
			   			<label>Current username:</label>
			   			<input  placeholder="Enter Current username" name="curunme" data-label="Current username" class="form-control" type="text" data-type="string">
			  		</div>
			  		<div class="separator separator-dashed my-5"></div>
			  		<div class="form-group">
			   			<label>New Username:</label>
			   			<input  placeholder=" New Username" id="uname" name="unme" data-label="Username" class="form-control" type="text" data-type="string">
			  		</div>
			  		<div class="separator separator-dashed my-5"></div>
			  		<div class="form-group">
			   			<label>Confirm Username:</label>
			   			<input placeholder="Confirm Username" data-label="Confirm Username" name="confirmunme" class="form-control" type="text" data-type="func" data-func="checkCfmUnme">
			  		</div>
			 	</div>
			 	<div class="card-footer">
			  		<button type="submit" class="btn btn-primary mr-2">Submit</button>
			 	</div>
			</form>
		</div>
	</div>
</div>
<?php 
$account->addfooterjs('settings', array($assetUrl.'pagejs/settings.js'));
?>