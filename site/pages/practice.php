<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';

// USER LOGIN SECTION : START
if(isset($_POST['uname'], $_POST['pword'])){
    $uname = $site->esc($_POST['uname']);
    $pword=  $site->esc($_POST['pword']);
    if($uname!='' && $pword!=''){
        $checklogin = $db->options(array("username", "password"));
        if($checklogin->username==$uname && $checklogin->password==$pword){
            $_SESSION['userlog'] = 1;
        }else{
            $site->redirect('practice/?error=1'); 
        }
    }
    $site->redirect();
}
$error = isset($_GET['error'])?1:0;
// USER LOGIN SECTION : END

// CHAT LOGIN SECTION : START
$sessionUserid      = isset($_SESSION['user_id']) && $_SESSION['user_id']!=''?$_SESSION['user_id']:'';
$sessionUsername    = isset($_SESSION['username']) && $_SESSION['username']!=''?$_SESSION['username']:'';

if(isset($_POST['choosed_name'])){
    $choose = $site->esc($_POST['choosed_name']);
    $typed  = $site->esc($_POST['typed_name']);

    if($choose!=''){
        if($choose == 'other'){
            $id = $db->insert('chat_users', array('name'=>$typed, 'type'=>'chat-user', 'created_at'=>$datetime));
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $typed;
        }else{
            $chatUser = $db->get('chat_users', array('id'=>$choose), 'name');
            if($chatUser!=false){
                $_SESSION['user_id'] = $choose;
                $_SESSION['username'] = $chatUser->name;
            }
        }
    }
    $site->redirect('practice/?tab=office-chat');
}

// Clear modal flag after it's used
if(isset($_SESSION['userlog']) && $_SESSION['userlog'] == 1) {
    if($sessionUserid == '' && $sessionUsername == ''){
        $showModal = true; // Pass flag to frontend
    }else{
        $showModal = false; // Pass flag to frontend
    }
    
}else{
    $showModal = false;
}
// CHAT LOGIN SECTION : END

$tabCategories = $db->get('practice_form_categories', array('parentid'=>null, '#all'=>1, '#srt'=>'srt asc'), 'id, title, slug, icon');
?>
<link rel="stylesheet" href="<?php echo $assetUrl?>css/practice.css">

<section class="hero">
    <?php include("includes/header.php"); ?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Practice</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner service-div">
    <!-- Menu Tab : Start -->
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab" id="officeChatTab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/terms-icn-hover.svg" alt="">
                                    Chat
                                </div>
                            </span>
                        </div>

                        <?php
                        if(!empty($tabCategories->data)){
                            foreach($tabCategories->data as $i=>$tab){
                                ?>
                                <div class="tab <?php echo $i==0?'active':''?>">
                                    <span>
                                        <div class="nav-item">
                                            <img src="<?php echo $assetUrl?>images/icns/<?php echo $tab->icon?>-hover.svg" alt="">
                                            <?php echo $tab->title?>
                                        </div>
                                    </span>
                                </div>
                                <?php
                            }
                        }
                        ?>

                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Menu Tab : End -->
    <div class="container scroller" >
        <div class="row">
            <div class="">
                <div class="about-content">
                    <!-- Menu Card : Start -->
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">

                            <card id="officeChatCard">
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/terms-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/terms-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Chat</h2>
                                            <p>Chat platform fostering communication, collaboration, and teamwork among staff...</p>
                                            <span class="btn" id="office-chat">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>

                            <?php
                            if(!empty($tabCategories->data)){
                                foreach($tabCategories->data as $i=>$tab){
                                    ?>
                                    <card >
                                        <div>
                                            <span>
                                                <div class="box-inner">
                                                    <div class="box-icon">
                                                        <span class="normal">
                                                            <img src="<?php echo $assetUrl?>images/icns/<?php echo $tab->icon?>.svg" alt="" >
                                                        </span>
                                                        <span class="hover">
                                                            <img src="<?php echo $assetUrl?>images/icns/<?php echo $tab->icon?>-hover.svg" alt="" >
                                                        </span>
                                                    </div>
                                                    <h2><?php echo $tab->title?></h2>
                                                    <p>Specialized forms tailored for efficient spine care and patient management.</p>
                                                    <span class="btn" id="<?php echo $tab->slug?>">View More</span>
                                                </div>
                                            </span>
                                        </div>
                                    </card>
                                    <?php
                                }
                            }
                            ?>

                        </section>
                    </div>
                    <!-- Menu Card : End -->
                    <!-- Menu Content : Start -->
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">

                            <!--- Office Chat Section : Start -->
                            <section>
                                <?php include('includes/forum.php')?>
                            </section>
                            <!--- Terms Of Use Section : End -->

                            <?php
                            // Fetch main categories (parentid = NULL)
                            $tabCategories = $db->get('practice_form_categories', array('parentid' => null, '#all' => 1, '#srt' => 'srt asc'), 'id, title, slug');

                            // Function to check if a category or its descendants have files
                            function hasFiles($categoryId) {
                                global $db;

                                // Check if this category has files
                                $fileResult = $db->get('practice_forms', array('catid' => $categoryId), 'count(id) as file_count');
                                if ($fileResult->file_count > 0) {
                                    return true;
                                }
                                // Check if any child categories have files
                                $subCategories = $db->get('practice_form_categories', array('parentid' => $categoryId, '#all' => 1), 'id');
                                if (!empty($subCategories->data)) {
                                    foreach ($subCategories->data as $subCategory) {
                                        if (hasFiles($subCategory->id)) {
                                            return true;
                                        }
                                    }
                                }
                                return false;
                            }

                            function renderSubcategories($parentId, $level = 1) {
                                global $pdo, $db;
                            
                                // Fetch subcategories for the given parent category
                                $subCategories = $db->get('practice_form_categories', array('parentid' => $parentId, '#all' => 1, '#srt' => 'srt asc'), 'id, title, slug, parentid');
                            
                                if (!empty($subCategories->data)) {
                                    if ($level === 1) {
                                        echo '<ul class="main-tabs">'; // Main tabs container for level 1
                                    } else {
                                        echo '<ul class="nested">'; // Nested sub-tabs for other levels
                                    }
                                    foreach ($subCategories->data as $subCategory) {
                                        // Check if this category or its children have files
                                        if(hasFiles($subCategory->id)) {
                                            echo '<li>';
                                                // Render category title
                                                echo '<span class="caret' . ($level === 1 ? ' main-tab' : '') . '">' . htmlspecialchars($subCategory->title) . '</span>';
                                                // Fetch and display files for this category
                                                $fileQuery = 'SELECT `title`, `file` FROM `practice_forms` WHERE `catid` = :catid';
                                                $fileStmt = $pdo->prepare($fileQuery);
                                                $fileStmt->execute([':catid' => $subCategory->id]);
                                                $files = $fileStmt->fetchAll(PDO::FETCH_OBJ);
                                                // Container for files and subcategories
                                                echo '<div class="content" style="display: none;">';
                                                    if (!empty($files)) {
                                                        echo '<ul class="nested files">
                                                            <div class="download-wrp">';
                                                                foreach ($files as $file) {
                                                                    echo '<li>';
                                                                    echo '<a href="uploads/practice-form/' . htmlspecialchars($file->file) . '" target="_blank">';
                                                                    echo '<i class="bi bi-download me-1 text-white"></i>' . htmlspecialchars($file->title);
                                                                    echo '</a>';
                                                                    echo '</li>';
                                                                }
                                                        echo '</div>
                                                        </ul>';
                                                    }
                                                    // Recursively render deeper subcategories
                                                    renderSubcategories($subCategory->id, $level + 1);
                                                echo '</div>'; // End of content container
                                            echo '</li>';
                                        }
                                    }
                                    echo '</ul>';
                                }
                            }

                            // Render main categories
                            if (!empty($tabCategories->data)) {
                                foreach ($tabCategories->data as $i => $mainCategory) {
                                    ?>
                                    <section>
                                        <div class="main-category-box mt-5">
                                            <div class="container">
                                                <div class="row">
                                                    <h2 class="main-category-title"> <?php echo htmlspecialchars($mainCategory->title); ?> </h2>
                                                    <ul id="myUL<?php echo $i?>" class="tree-view">
                                                        <?php
                                                        // Render subcategories for this main category
                                                        renderSubcategories($mainCategory->id);
                                                        ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                    <?php
                                }
                            } else {
                                echo '<p>No files available.</p>';
                            }
                            ?>
                            
                        </div>
                    </div>
                    <!-- Menu Content : End -->
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true"  data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Login</h3>
                <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>
            <div class="modal-body">
                <div class="form-div px-3">
                    <form id="practicelogin" method="POST" action="">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-2">
                                    <label class="form-label">Username <span>*</span></label>
                                    <input type="text" class="form-control" placeholder="Username" name="uname" data-type="string" data-label="Username">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-2">
                                    <label class="form-label">Password <span>*</span></label>
                                    <input type="password" class="form-control" placeholder="Password" name="pword" data-type="string" data-label="Password">
                                </div>
                                <?php 
                                if($error){
                                    ?>
                                    <p class="text-danger text-center mb-2">Username or password is invalid</p>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="h-100 d-flex justify-content-center align-items-center">
                                <button class="submit-btn-sml mt-4 loginBtn" type="submit">Submit</button>
                                <div class="enquiry-loader" style="position:absolute;margin-top:25px;display:none;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="chatNameModal" tabindex="-1" aria-labelledby="chatNameLabel" aria-hidden="true"  data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Chat</h3>
                <!--<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>
            <div class="modal-body">
                <div class="form-div px-3">
                    <form id="practiceChatName" method="POST" action="">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label class="form-label">Username<span> *</span></label>
                                    <select class="form-select" id="choosedName" name="choosed_name" data-type="string" data-label="Username">
                                        <option value="">Choose</option>
                                        <?php
                                        $chatUsers = $db->get('chat_users', array('type'=>'chat-user', '#all'=>1, '#srt'=>'name asc'), 'id, name');
                                        foreach($chatUsers->data as $usr){
                                            ?>
                                            <option value="<?php echo $usr->id?>"><?php echo $usr->name?></option>
                                            <?php
                                        }
                                        ?>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div id="otherUserDiv" class="col-lg-12" style="display: none;">
                                <div class="mb-2">
                                    <label class="form-label">Type Your Username <span> *</span></label>
                                    <input type="text" class="form-control" placeholder="Username" name="typed_name" data-label="Username">
                                </div>
                                <?php 
                                if($error){
                                    ?>
                                    <p class="text-danger text-center mb-2">Username is invalid</p>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="h-100 d-flex justify-content-center align-items-center">
                                <button class="submit-btn-sml mt-4 loginBtn" type="submit">Submit</button>
                                <div class="enquiry-loader" style="position:absolute;margin-top:25px;display:none;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Loader Overlay -->
<div id="loaderOverlay" class="spinecare-loader-overlay">
    <div class="spinecare-spinner"></div>
</div>

<script>
    var seslogin = <?php echo isset($_SESSION['userlog'])?1:0?>;
    var showModal = <?php echo $showModal==true?1:0?>;
    var activeTab = '<?php echo $activeTab?>';
</script>


<?php 
$account->addfooterjs('practice', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js', $assetUrl.'/js/practice.js'));
?>