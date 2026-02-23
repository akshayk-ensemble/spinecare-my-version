<?php
$assetUrl = $site->domain.'assests/admin/';
($logged_user->role!='main-admin'&&$logged_user->role!='sub-admin')?$site->redirect($site->adminurl):'';
$subPage = isset($_GET['v1'])?$site->esc($_GET['v0']).'/'.$site->esc($_GET['v1']).'/':'';
?>
<!DOCTYPE html>
<html lang="en">
    <!--begin::Head-->
    <head><base href="<?php echo $site->adminurl; ?>" />
        <title>Admin - <?php echo ucwords($route->page)?></title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="shortcut icon" href="../assests/images/favicon.png" />
        <!--begin::Fonts(mandatory for all pages)-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
        <!--end::Fonts-->
        <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
        <link href="<?php echo $assetUrl?>/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo $assetUrl?>/css/style.bundle.css" rel="stylesheet" type="text/css" />
        <!--end::Global Stylesheets Bundle-->
        <script>var domain ='<?php echo $site->domain?>';</script>
    </head>
    <!--end::Head-->
    <!--begin::Body-->
    <body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
        <!--begin::Theme mode setup on page load-->
        <script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>
        <!--end::Theme mode setup on page load-->
        <!--begin::App-->
        <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
            <!--begin::Page-->
            <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
                <!--begin::Header-->
                <div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize" data-kt-sticky-offset="{default: '200px', lg: '0'}" data-kt-sticky-animation="false">
                    <!--begin::Header container-->
                    <div class="app-container container-fluid d-flex align-items-stretch justify-content-between" id="kt_app_header_container">
                        <!--begin::Sidebar mobile toggle-->
                        <div class="d-flex align-items-center d-lg-none ms-n3 me-1 me-md-2" title="Show sidebar menu">
                            <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_sidebar_mobile_toggle">
                                <i class="ki-duotone ki-abstract-14 fs-2 fs-md-1">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </div>
                        </div>
                        <!--end::Sidebar mobile toggle-->
                        <!--begin::Mobile logo-->
                        <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0">
                            <a href="<?php echo $site->adminurl; ?>" class="d-lg-none">
                                <img alt="Logo" src="../assests/images/logo.png"/>
                            </a>
                        </div>
                        <!--end::Mobile logo-->
                        <!--begin::Header wrapper-->
                        <div class="d-flex align-items-stretch justify-content-end flex-lg-grow-1" id="kt_app_header_wrapper">
                            
                            <!--begin::Navbar-->
                            <div class="app-navbar flex-shrink-0">
                               
                                <!--begin::User menu-->
                                <div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
                                    <div class="me-2 fw-bold">Hi, <?php echo ucwords($logged_user->name)?></div>
                                    <!--begin::Menu wrapper-->
                                    <div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                        <img src="../assests/images/avathar.jpg" class="rounded-3" alt="user" />
                                    </div>
                                    <!--begin::User account menu-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <div class="menu-content d-flex align-items-center px-3">
                                                <!--begin::Avatar-->
                                                <div class="symbol symbol-50px me-5">
                                                    <img alt="User" src="../assests/images/avathar.jpg" />
                                                </div>
                                                <!--end::Avatar-->
                                                <!--begin::Username-->
                                                <div class="d-flex flex-column">
                                                    <div class="fw-bold d-flex align-items-center fs-5"><?php echo ucwords($logged_user->name)?>
                                                   </div>
                                                    <span class="fw-semibold text-muted text-hover-primary fs-7"><?php echo ucwords($logged_user->role)?></span>
                                                </div>
                                                <!--end::Username-->
                                            </div>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu separator-->
                                        <div class="separator my-2"></div>
                                        <!--end::Menu separator-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-5">
                                            <a href="settings/" class="menu-link px-5">Settings</a>
                                        </div>
                                         <div class="menu-item px-5">
                                            <a href="logout/" class="menu-link px-5">Logout</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::User account menu-->
                                    <!--end::Menu wrapper-->
                                </div>
                                <!--end::User menu-->
                                <!--end::Header menu toggle-->
                            </div>
                            <!--end::Navbar-->
                        </div>
                        <!--end::Header wrapper-->
                    </div>
                    <!--end::Header container-->
                </div>
                <!--end::Header-->
                <!--begin::Wrapper-->
                <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                    <!--begin::Sidebar-->
                    <div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
                        <!--begin::Logo-->
                        <div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
                            <!--begin::Logo image-->
                            <a href="<?php echo $site->adminurl; ?>">
                                <img alt="Logo" src="../assests/images/logo.png" class="app-sidebar-logo-default" width="120"/>
                                <img alt="Logo" src="../assests/images/logo.png" class="app-sidebar-logo-minimize" width="120" />
                            </a>
                            
                            <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                                <i class="ki-duotone ki-black-left-line fs-3 rotate-180">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </div>
                            <!--end::Sidebar toggle-->
                        </div>
                        <!--end::Logo-->
                        <!--begin::sidebar menu-->
                        <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
                            <!--begin::Menu wrapper-->
                            <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
                                <!--begin::Scroll wrapper-->
                                <div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
                                    <!--begin::Menu-->
                                    <div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">

                                        <!--begin:Menu item-->
                                        <div class="menu-item <?php echo $route->page=='dashboard'?'show':''?>">
                                            <!--begin:Menu link-->
                                            <a class="menu-link <?php echo $route->page=='dashboard'?'active':''?>" href="">
                                                <span class="menu-icon">
                                                     <i class="fa fa-dashboard"></i>
                                                </span>
                                                <span class="menu-title">Dashboard</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
                                        <?php 
                                        foreach($admin->getAdminMenu() as $key => $menu){
                                            if($menu['heading']!=''){
                                                ?>
                                                <div class="menu-item pt-5">
                                                    <!--begin:Menu content-->
                                                    <div class="menu-content">
                                                        <span class="menu-heading fw-bold text-uppercase fs-7"><?php echo $menu['heading']?></span>
                                                    </div>
                                                    <!--end:Menu content-->
                                                </div>
                                                <?php
                                            }
                                            $submenu = $menu['submenu'];
                                            $hasSub = count($submenu)>0;
                                            $isActive = $site->str2url($key)==$route->page;
                                            if($hasSub){
                                                ?>
                                                <!--begin:Menu item-->
                                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion <?php echo $isActive?'show':''?>">
                                                    <!--begin:Menu link-->
                                                    <span class="menu-link">
                                                        <span class="menu-icon">
                                                            <i class="fa <?php echo $menu['icon']?>"></i> 
                                                        </span>
                                                        <span class="menu-title"><?php echo $menu['label']?></span>
                                                        <span class="menu-arrow"></span>
                                                    </span>
                                                    <!--end:Menu link-->
                                                    <!--begin:Menu sub-->
                                                    <div class="menu-sub menu-sub-accordion <?php echo $isActive?'show':''?>">
                                                        <?php 
                                                        foreach($submenu as $sub){  
                                                            ?>
                                                            <div class="menu-item">
                                                                <!--begin:Menu link-->
                                                                <a class="menu-link <?php echo $subPage==$sub['link']?'active':''?>" href="<?php echo $sub['link']?>">
                                                                    <span class="menu-bullet">
                                                                        <span class="bullet bullet-dot"></span>
                                                                    </span>
                                                                    <span class="menu-title"><?php echo $sub['label']?></span>
                                                                </a>
                                                                <!--end:Menu link-->
                                                            </div>
                                                            <?php 
                                                        }
                                                        ?>
                                                        <!--end:Menu item-->
                                                    </div>
                                                    <!--end:Menu sub-->
                                                </div>
                                                <?php
                                            }else{
                                                ?>
                                                <!--begin:Menu item-->
                                                <div class="menu-item <?php echo $isActive?'show':''?>">
                                                    <!--begin:Menu link-->
                                                    <a class="menu-link <?php echo $isActive?'active':''?>" href="<?php echo $menu["link"]?>">
                                                        <span class="menu-icon">
                                                            <i class="fa <?php echo $menu['icon']?>"></i>
                                                        </span>
                                                        <span class="menu-title"><?php echo $menu['label']?></span>
                                                    </a>
                                                    <!--end:Menu link-->
                                                </div>
                                                <!--end:Menu item-->
                                                <?php
                                            }
                                        }
                                        ?>
                                        
                                    </div>
                                    <!--end::Menu-->
                                </div>
                                <!--end::Scroll wrapper-->
                            </div>
                            <!--end::Menu wrapper-->
                        </div>
                        <!--end::sidebar menu-->
                    </div>
                    <!--end::Sidebar-->
                    <!--begin::Main-->
                    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                        <!--begin::Content wrapper-->
                        <div class="d-flex flex-column flex-column-fluid">
                            <!--begin::Content-->
                            <div id="kt_app_content" class="app-content flex-column-fluid">
                                <!--begin::Content container-->
                                <div id="kt_app_content_container" class="app-container container-xxl">
                                    <?php
                                    $file = $site->admindir.$site->str2url($route->file).'.php';
                                    $file = file_exists($file)?$file:'404.php';
                                    require_once( $file);
                                    ?>  
                                </div>
                                <!--end::Content container-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Content wrapper-->
                        <!--begin::Footer-->
                        <div id="kt_app_footer" class="app-footer">
                            <div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                                <!--begin::Copyright-->
                                <div class="text-dark order-2 order-md-1">
                                </div>
                                <!--end::Copyright-->
                            </div>
                            <!--end::Footer container-->
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end:::Main-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Page-->
        </div>
        <!--end::App-->
        <!--begin::Scrolltop-->
        <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
            <i class="ki-duotone ki-arrow-up">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </div>
        <!--end::Scrolltop-->
        <!--begin::Javascript-->
        <script>var hostUrl = "<?php echo $assetUrl?>/";</script>
        <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <script src="<?php echo $assetUrl?>/plugins/global/plugins.bundle.js"></script>
        <script src="<?php echo $assetUrl?>/js/scripts.bundle.js"></script>
        <!--end::Global Javascript Bundle-->
        <script src="../assests/js/default.js"></script>
        <script src="../assests/js/formchecker.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#defaultform').formchecker();
            });
        </script>
        <?php 
        $footScript = $account->getfooterjs($route->page);
        if(!empty($footScript)){
            foreach($footScript as $scr){
            ?>
            <script src="<?php echo $scr?>"></script>
            <?php
            }
        }
        $site->showmsg(); 
        ?>   
        <!--end::Javascript-->
    </body>
    <!--end::Body-->
</html>