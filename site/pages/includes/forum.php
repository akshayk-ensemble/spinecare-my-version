<?php
$page   = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$tab    = isset($_GET['tab'])?$site->esc($_GET['tab']):'';
$kw     = isset($_GET['kw'])?$site->esc($_GET['kw']):'';
$per    = isset($_GET['per'])?$site->esc($_GET['per']):'';
$dte    = isset($_GET['dte'])?$site->esc($_GET['dte']):'';
$flag   = isset($_GET['flag'])?$site->esc($_GET['flag']):'';
$attach = isset($_GET['attach'])?$site->esc($_GET['attach']):'';
$tg     = isset($_GET['tg'])?$site->esc($_GET['tg']):'';

if($dte!=''){
    $getdte  = explode(" -", $dte);
    $strtdte = date('Y-m-d', strtotime($getdte[0]));
    $enddte  = date("Y-m-d", strtotime($getdte[1]));
}

$getTags = $db->get('forum_tags', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');
?>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<!-- Include Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<div class="forum-main-div">
    <div class="container">
        <div class="row d-flex align-items-center mt-5">

            <!--- Forum Add Section : Start -->
            <div class="col-lg-12 col-12">
                <div class="text forum-input-div mb-5">
                    <form action="" method="post" id="forum-input-form" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-8 col-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <textarea name="message" rows="8" class="form-control" placeholder="Type your message here..." data-type="string" data-label="Message"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="row">
                                    <small class="mb-1" style="color:#FF7537;">Hold Ctrl (Windows) or Command (Mac) to select multiple files.</small>
                                    <div class="col-md-12 mb-3">
                                        <input type="file" name="msgFile[]" class="form-control" onchange="uploadSize(this)" multiple>
                                        <small>*Maximum file size 50 MB.</small>
                                        <div id="fileError" class="mt-2" style="display:none; color:red;">Maximum file size exceeded. Please select files totaling less than 50 MB.</div>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <?php
                                        if(!empty($getTags->data)){
                                            ?>
                                            <select name="tag" class="form-control select2" style="width: 100%;" data-type="string" data-label="Category">
                                                <option value="">Choose Category</option>
                                                <?php
                                                foreach($getTags->data as $tag){
                                                    ?>
                                                    <option value="<?php echo $tag->id?>"><?php echo $tag->title?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="text-center">
                                            <input type="hidden" name="userid" value="<?php echo $sessionUserid?>">
                                            <button type="submit" class="rounded-btn w-100 loginBtn">Submit</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!--- Forum Add Section : End -->

            <!--- Filter Section : Start -->
            <div class="col-md-12 mb-5">
                <form class="align-items-center" method="GET" action="">
                    <div class="d-inline-block filter-field me-2 mb-3" style="width: 200px;">
                        <div class="input-group">
                            <input type="text" class="form-control" name="kw" id="kw" value="<?php echo $kw!=''?$kw:''?>" placeholder="Search..." />
                        </div>
                    </div>
                    <div class="d-inline-block filter-field me-2 mb-3" style="width: 200px;">
                        <div class="input-group">
                            <input type="text" id="daterangepicker" class="form-control" name="dte" value="<?php echo $dte!=''?$dte:''?>" placeholder="Date Range" autocomplete="off"/>
                        </div>
                    </div>
                    <div class="d-inline-block filter-field me-2 mb-3" style="width: 180px;">
                        <select name="per" class="form-select select2">
                            <option value="">Person</option>
                            <?php
                            $chatUsers = $db->get('chat_users', array('#all'=>1, '#srt'=>'name asc'), 'id, name');
                            foreach($chatUsers->data as $usr){
                                ?>
                                <option value="<?php echo $usr->id?>" <?php echo $per!=''&&$per==$usr->id?'selected':''?>><?php echo $usr->name?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="d-inline-block filter-field me-2 mb-3" style="width: 180px;">
                        <select name="tg" class="form-select select2">
                            <option value="">Category</option>
                            <?php
                            $tagAdded = $db->get('forum_tags', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');
                            foreach($tagAdded->data as $tga){
                                ?>
                                <option value="<?php echo $tga->id?>" <?php echo $tg!=''&&$tg==$tga->id?'selected':''?>><?php echo $tga->title?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="d-inline-block me-2 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="flagCheck" name="flag" value="1" <?php echo $flag==1?'checked':''?>>
                            <label class="form-check-label" for="flagCheck">
                                Flagged
                            </label>
                        </div>
                    </div>
                    <div class="d-inline-block me-2 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="attachCheck" name="attach" value="1" <?php echo $attach==1?'checked':''?>>
                            <label class="form-check-label" for="attachCheck">
                                Has Attachment
                            </label>
                        </div>
                    </div>
                    <div class="d-inline-block filter-field me-2 mb-3">
                        <input type="hidden" name="tab" value="office-chat">
                        <button type="submit" class="rounded-btn me-3" style="padding: 5px 15px;">Find</button>
                        <a href="practice/?tab=office-chat">Clear All</a>
                    </div>
                </form>
            </div>
            <!--- Filter Section : End -->

            <!--- Forum Listing Section : Start --->
            <?php
            if($sessionUserid!=''){
                $urlStr = '';
                $limit = 30;
                $forumData = array('#join'=>'join forum_tags as t on t.id=f.tag', '#all'=>1, '#srt'=>'f.created_at desc', '#cus'=>'1 ', '#limit'=>$limit, '#page'=>$page);
                if($kw!=''){
                    $forumData['#cus'].= " and (`f`.`content` LIKE '%".($kw)."%')";
                    $forumFiles = $db->get('forum_files', array('#cus'=> "(file_name LIKE '%".($kw)."%')", '#all'=>1, '#fetch'=>'column'), 'forumid')->data;
                    if(!empty($forumFiles)){
                        $forumData['#cus'].= ' or f.id in ('.implode(',', $forumFiles).')'; 
                    }else{
                        $forumData['#cus'].= ' or 0 '; 
                    }
                    $urlStr.='&kw='.$kw;
                }
                if($per!=''){
                    $forumData['f.userid'] = $per;
                    $urlStr.='&per='.$per;
                }
                if($dte!=''){
                    if($strtdte!='' && $enddte!=''){
                        $forumData['#cus'].= ' and `f`.`created_at` >= "'.date('Y-m-d 00:00:00', strtotime($strtdte)).'" and  `f`.`created_at` <= "'.date('Y-m-d 23:59:59', strtotime($enddte)).'"';
                    }
                    $urlStr.='&dte='.$dte;
                }
                if($flag!=''){
                    $forumData['f.flagged'] = $flag;
                    $urlStr.='&flag='.$flag;
                }
                if($attach!=''){
                    $forumData['f.attachment'] = $attach;
                    $urlStr.='&attach='.$attach;
                }
                if($tg!=''){
                    $forumData['f.tag'] = $tg;
                    $urlStr.='&tg='.$tg;
                }
                $getForums = $db->get('[forum=f]', $forumData, 'f.id, f.content, f.created_at, f.userid, f.flagged, f.attachment, f.reply, f.parentid, t.title as tag');
                if(!empty($getForums->data)){
                    // Fetch files for this Forum
                    $fileQuery = 'SELECT `file_name`, `file_uploaded` FROM `forum_files` WHERE `forumid` = :forumid';
                    $fileStmt = $pdo->prepare($fileQuery);
                    // Fetch users for this Forum
                    $userQuery = 'SELECT `name` FROM `chat_users` WHERE `id` = :userid';
                    $userStmt = $pdo->prepare($userQuery);
                    // Fetch parent for this Forum
                    $parentQuery = 'SELECT `content`, `userid`, `created_at` FROM `forum` WHERE `id` = :parentid';
                    $parentStmt = $pdo->prepare($parentQuery);
                    ?>
                    <div class="col-lg-12 col-12 text-img-box" style="padding-bottom: 20px;">
                        <div class="forum-container">
                            <!-- Forum Posts Section -->
                            <div class="row">
                                <div class="col-md-12" id="forumItemDiv">
                                    <?php
                                    foreach($getForums->data as $i=>$forum){
                                        // Display files for this Forum
                                        $fileStmt->execute([':forumid' => $forum->id]);
                                        $uploadedFiles = $fileStmt->fetchAll(PDO::FETCH_OBJ);
                                        // Display users for this Forum
                                        $userStmt->execute([':userid' => $forum->userid]);
                                        $forumUser = $userStmt->fetch(PDO::FETCH_OBJ);
                                        ?>
                                        <div class="forum-item" id="forumItem-<?php echo $forum->id?>">
                                            <!--- Forum Parent Section (Replied To) : Start -->
                                            <?php 
                                            if($forum->parentid!=null){
                                                // Display parent for this Forum
                                                $parentStmt->execute([':parentid'=>$forum->parentid]);
                                                $forumParent = $parentStmt->fetch(PDO::FETCH_OBJ);
                                                // Display Parent User for this Forum
                                                $userStmt->execute([':userid' => $forumParent->userid]);
                                                $parentUser = $userStmt->fetch(PDO::FETCH_OBJ);
                                                ?>
                                                <div class="forum-item-parent mb-3 p-3 border rounded bg-light">
                                                    <a href="practice/?tab=office-chat#forumItem-<?php echo $forum->parentid?>">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0 text-dark"><?php echo $parentUser->name?> (Parent Post)</h6>
                                                            <h6 class="mb-0 text-muted"><?php echo date('M d, Y h:i A', strtotime($forumParent->created_at))?></h6>
                                                        </div>
                                                        <div class="mt-2">
                                                            <p class="mb-0"><?php echo $forumParent->content?></p>
                                                        </div>
                                                    </a>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <!--- Forum Parent Section (Replied To) : End -->
                                            <!--- Forum Header Section : Start -->
                                            <div class="forum-item-header mb-3 d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <!--- Flag Button : Start -->
                                                    <button class="flag-btn <?php echo $forum->flagged==1?'flagged':''?> me-3" id="forumFlag<?php echo $forum->id?>" onclick="changeForumFlag(<?php echo $forum->id?>)" data-bs-toggle="tooltip" data-bs-placement="top" title="Mark as <?php echo $forum->flagged==1?'Unflagged':'Flagged'?>">
                                                        <i class="bi bi-flag-fill" style="font-size: 1.5rem;"></i>
                                                    </button>
                                                    <!--- Flag Button : End -->
                                                    <h6 class="mb-0"><?php echo $forumUser->name?></h6>
                                                </div>
                                                <h6 class="mb-0"><?php echo date('M d, Y h:i A', strtotime($forum->created_at))?></h6>
                                            </div>
                                            <!--- Forum Header Section : End -->
                                            <!--- Forum Content Section : Start -->
                                            <div class="forum-item-content">
                                                <p><?php echo $forum->content; ?></p>
                                            </div>
                                            <!--- Forum Content Section : End -->
                                            <!--- Forum Attachment Section : Start -->
                                            <?php 
                                            if(!empty($uploadedFiles)){ 
                                                ?>
                                                <div class="forum-item-files mt-2">
                                                    <?php 
                                                    foreach($uploadedFiles as $upfle){ 
                                                        ?>
                                                        <a href="uploads/forum-files/<?php echo $upfle->file_uploaded; ?>" target="_blank" class="btn btn-sm btn-orange" data-bs-toggle="tooltip" data-bs-placement="top" title="<?php echo $upfle->file_name; ?>">
                                                            <i class="bi bi-pin-fill me-1"></i>
                                                            <?php echo $site->more($upfle->file_name, 10); ?>
                                                        </a>
                                                        <?php 
                                                    } 
                                                    ?>
                                                </div>
                                                <?php 
                                            } 
                                            ?>
                                            <!--- Forum Attachment Section : End -->
                                            <!--- Forum Reply Section : Start -->
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="forum-item-actions mt-3" id="forumReplyBtn<?php echo $forum->id?>">
                                                    <?php
                                                    if($forum->reply==0){
                                                        ?>
                                                        <button class="btn btn-sm reply-btn" onclick="showReplyForm(<?php echo $forum->id?>)">
                                                            <i class="bi bi-reply me-1"></i> Reply
                                                        </button>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                                <h6 class="mb-0 text-muted"><?php echo $forum->tag?></h6>
                                            </div>
                                            <div id="addReplyDiv<?php echo $forum->id?>" class="mt-5" style="display:none;">
                                                <div class="row">
                                                    <div class="col-lg-12 col-12">
                                                        <div class="text forum-input-div mb-5">
                                                            <form action="" method="post" id="forum-reply-form<?php echo $forum->id?>" enctype="multipart/form-data">
                                                                <div class="row">
                                                                    <div class="col-lg-8 col-12">
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <textarea name="message" rows="8" class="form-control" placeholder="Type your message here..." data-type="string" data-label="Message"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-4 col-12">
                                                                        <div class="row">
                                                                            <small class="mb-1" style="color:#FF7537;">Hold Ctrl (Windows) or Command (Mac) to select multiple files.</small>
                                                                            <div class="col-md-12 mb-3">
                                                                                <input type="file" name="msgFile[]" class="form-control" onchange="uploadSize(this)" multiple>
                                                                                <small>*Maximum file size 50 MB.</small>
                                                                                <div id="fileError" class="mt-2" style="display:none; color:red;">Maximum file size exceeded. Please select files totaling less than 50 MB.</div>
                                                                            </div>
                                                                            <div class="col-md-12 mb-3">
                                                                                <?php
                                                                                if(!empty($getTags->data)){
                                                                                    ?>
                                                                                    <select name="tag" class="form-control select2" style="width: 100%;" data-type="string" data-label="Category">
                                                                                        <option value="">Choose Tag</option>
                                                                                        <?php
                                                                                        foreach($getTags->data as $tag){
                                                                                            ?>
                                                                                            <option value="<?php echo $tag->id?>"><?php echo $tag->title?></option>
                                                                                            <?php
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                    <?php
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <div class="text-center">
                                                                                    <input type="hidden" name="userid" value="<?php echo $sessionUserid?>">
                                                                                    <input type="hidden" name="parentid" value="<?php echo $forum->id?>">
                                                                                    <button type="submit" class="rounded-btn w-100 submitBtn" onclick="submitForumReply(<?php echo $forum->id?>)">Submit</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--- Forum Reply Section : End -->
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }else{
                    ?>
                    <div class="blog-box text-center">Nothing to show....</div>
                    <?php
                }
                ?>
                <!-- Pagination Section : Start -->
                <div class="col-lg-12 d-flex align-items-center justify-content-center mt-5">
                    <div class="pagination">
                        <?php 
                        $site->pagination(array('total'=>$getForums->pages, 'current'=>$page, 'link'=>'practice/?pgn=%s&tab=office-chat#forumItemDiv', 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'page-link', 'liclass'=>'page-item'));
                        ?>
                    </div>
                </div>
                <!-- Pagination Section : End -->
                <?php
            }
            ?>
            <!--- Forum Listing Section : End --->

        </div>
    </div>
</div>