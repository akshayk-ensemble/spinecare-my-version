<?php 
$assetUrl = $site->domain.'assests/admin/';
if(isset($_POST['uname'],$_POST['pword'])){
    $uname=$site->esc($_POST['uname']);
    $pword=$site->esc($_POST['pword']);
    $pword=sha1($pword);
    $q = $db->get("admin", array("username"=>$uname, "password"=>$pword));
    if($q!=false){
        if($q->active!=1) {
            $site->msg("Your account is Blocked/Inactive, Please contact administrator");
        }else {
            $acceurl =  preg_replace("/^(.+?)".AdminURL."\/(.*)$/", "$2", $_SERVER["REQUEST_URI"]);
            $rd = isset($_GET["rd"])?esc($_GET["rd"]):"";
            $_SESSION['log']=array("uname"=>$uname,"pword"=>$pword);
            //Redirection for web-admin
            if($acceurl == $_SERVER["REQUEST_URI"]){
                $site->redirect($rd==""?$site->adminurl:$rd);
            }else{
                $site->redirect($rd==""?$site->adminurl.$acceurl:$rd);
            }
        }
    }else {
        $site->msg("Login Failed!.");
    }
    $site->redirect();
}
?>
<!DOCTYPE html>
<html lang="en">
    <!--begin::Head-->
    <head>
        <base href="<?php echo $site->adminurl; ?>" />
        <title>Admin | Login</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="shortcut icon" href="../assests/images/favicon.png" />
        <!--begin::Fonts(mandatory for all pages)-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
        <!--end::Fonts-->
        <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
        <link href="<?php echo $assetUrl?>/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo $assetUrl?>/css/style.bundle.css" rel="stylesheet" type="text/css" />
    </head>
    <!--end::Head-->
    <!--begin::Body-->
    <body id="kt_body" class="app-blank">
        <!--begin::Root-->
        <div class="d-flex flex-column flex-root" id="kt_app_root">
            <!--begin::Authentication - Sign-in -->
            <div class="d-flex flex-column flex-lg-row flex-column-fluid">
                <!--begin::Body-->
                <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                    <!--begin::Form-->
                    <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                        <!--begin::Wrapper-->
                        <div class="w-lg-500px p-10">
                            <!--begin::Form-->
                            <form class="form w-100" method="POST" action="">
                                <!--begin::Heading-->
                                <div class="text-center mb-11">
                                    <!--begin::Title-->
                                    <h1 class="text-dark fw-bolder mb-3">Sign In</h1>
                                    <!--end::Title-->
                                </div>
                                <!--begin::Heading-->
                                <!--begin::Input group=-->
                                <div class="fv-row mb-8">
                                    <!--begin::Email-->
                                    <input type="text"  name="uname"  placeholder="Enter Username" autocomplete="off" data-type="string" class="form-control bg-transparent" />
                                    <!--end::Email-->
                                </div>
                                <!--end::Input group=-->
                                <div class="fv-row mb-3">
                                    <!--begin::Password-->
                                    <input type="password" placeholder="Enter Password" name="pword" data-type="string" autocomplete="off" class="form-control bg-transparent" />
                                    <!--end::Password-->
                                </div>
                                <!--end::Input group=-->
                                <!--begin::Submit button-->
                                <div class="d-grid mb-10">
                                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                        <!--begin::Indicator label-->
                                        <span class="indicator-label">Sign In</span>
                                        <!--end::Indicator label-->
                                        <!--begin::Indicator progress-->
                                        <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        <!--end::Indicator progress-->
                                    </button>
                                </div>
                                <!--end::Submit button-->
                            </form>
                            <!--end::Form-->
                        </div>
                        <!--end::Wrapper-->
                    </div>
                    <!--end::Form-->
                </div>
                <!--end::Body-->
                <!--begin::Aside-->
                <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-2" style="background-image: url(<?php echo $assetUrl?>/media/misc/auth-bg.png)">
                    <!--begin::Content-->
                    <div class="d-flex flex-column flex-center py-4 py-lg-8 px-5 px-md-15 w-100">
                        <!--begin::Logo-->
                        <a href="<?php echo $site->adminurl; ?>" class="mb-0 mb-lg-12">
                            <img alt="Logo" src="../assests/images/logo.png" class="h-100px h-lg-110px" style="border-radius:15px;"/>
                        </a>
                        <!--end::Logo-->
                        <!--begin::Image-->
                        <img class="d-none d-lg-block mx-auto " src="<?php echo $assetUrl?>/media/illustrations/dozzy-1/2.png" alt="" />
                        <!--end::Image-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Aside-->
            </div>
            <!--end::Authentication - Sign-in-->
        </div>
        <!--end::Root-->
        <!--begin::Javascript-->
        <script>var hostUrl = "<?php echo $assetUrl?>/";</script>
        <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <script src="<?php echo $assetUrl?>/plugins/global/plugins.bundle.js"></script>
        <script src="<?php echo $assetUrl?>/js/scripts.bundle.js"></script>
        <!--end::Global Javascript Bundle-->
        <?php $site->showmsg(); ?>
    </body>
    <!--end::Body-->
</html>