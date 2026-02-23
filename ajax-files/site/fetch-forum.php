<?php
$response = new stdClass();
$response->status   = "error";
$response->html     = '';

$getForums = $db->get('[forum=f]', array('#join'=>'join forum_tags as t on t.id=f.tag', '#all'=>1, '#srt'=>'created_at desc', 'isShow'=>0), 'f.id, f.content, f.created_at, f.userid, f.reply, f.parentid, t.title as tag');
if(!empty($getForums->data)){
    $forumHtml = '';
    // Fetch files for this Forum
    $fileQuery = 'SELECT `file_name`, `file_uploaded` FROM `forum_files` WHERE `forumid` = :forumid';
    $fileStmt = $pdo->prepare($fileQuery);
    // Fetch users for this Forum
    $userQuery = 'SELECT `name` FROM `chat_users` WHERE `id` = :userid';
    $userStmt = $pdo->prepare($userQuery);
    // Fetch parent for this Forum
    $parentQuery = 'SELECT `content`, `userid`, `created_at` FROM `forum` WHERE `id` = :parentid';
    $parentStmt = $pdo->prepare($parentQuery);

    foreach($getForums->data as $forum){
        // Fetch files and users
        $fileStmt->execute([':forumid' => $forum->id]);
        $uploadedFiles = $fileStmt->fetchAll(PDO::FETCH_OBJ);
        $userStmt->execute([':userid' => $forum->userid]);
        $forumUser = $userStmt->fetch(PDO::FETCH_OBJ);

        // Render Forum Item
        $forumHtml.= '<div class="forum-item">';
            if($forum->parentid!=null){
                // Display parent for this Forum
                $parentStmt->execute([':parentid'=>$forum->parentid]);
                $forumParent = $parentStmt->fetch(PDO::FETCH_OBJ);
                // Display Parent User for this Forum
                $userStmt->execute([':userid' => $forumParent->userid]);
                $parentUser = $userStmt->fetch(PDO::FETCH_OBJ);
                $forumHtml.='<div class="forum-item-parent mb-3 p-3 border rounded bg-light">
                    <a href="practice/?tab=office-chat#forumItem-'.$forum->parentid.'">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 text-dark">'.$parentUser->name.' (Parent Post)</h6>
                            <h6 class="mb-0 text-muted">'.date('M d, Y h:i A', strtotime($forumParent->created_at)).'</h6>
                        </div>
                        <div class="mt-2">
                            <p class="mb-0">'.$forumParent->content.'</p>
                        </div>
                    </a>
                </div>';
            }
        
            $forumHtml.='<div class="forum-item-header mb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <button class="flag-btn '.($forum->flagged==1?"flagged":"").' me-3" id="forumFlag'.$forum->id.'" onclick="changeForumFlag('.$forum->id.')" data-bs-toggle="tooltip" data-bs-placement="top" title="'.($forum->flagged==1?"Unflag":"Flag").' this post">
                        <i class="bi bi-flag-fill" style="font-size: 1.5rem;"></i>
                    </button>
                    <!--- Flag Button : Start -->
                    <h6 class="mb-0">'.$forumUser->name.'</h6>
                </div>
                <h6 class="mb-0">'.date('M d, Y h:i A', strtotime($forum->created_at)).'</h6>
            </div>
            <div class="forum-item-content">
                <p>'.$forum->content.'</p>
            </div>';
            if(!empty($uploadedFiles)){ 
                $forumHtml.= '<div class="forum-item-files">';
                    foreach ($uploadedFiles as $upfle){
                        $forumHtml.='<a href="uploads/forum-files/'.$upfle->file_uploaded.'" target="_blank"
                            data-bs-toggle="tooltip" data-bs-placement="top"
                            title="'.$upfle->file_name.'">
                            <i class="bi bi-pin-fill me-1"></i>
                            '.$site->more($upfle->file_name, 10).'
                        </a>';
                    }
                $forumHtml.= '</div>';
            }
            $forumHtml.='<div class="d-flex align-items-center justify-content-between">
                <div class="forum-item-actions mt-3" id="">';
                    if($forum->reply==0){
                        $forumHtml.='<button class="btn btn-sm reply-btn" onclick="showReplyForm('.$forum->id.')">
                                <i class="bi bi-reply me-1"></i> Reply
                            </button>';
                    }
                $forumHtml.='</div>
                <h6 class="mb-0 text-muted">'.$forum->tag.'</h6>
            </div>';
            $forumHtml.='<div id="addReplyDiv'.$forum->id.'" class="mt-5" style="display:none;">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="text forum-input-div mb-5">
                            <form action="" method="post" id="forum-reply-form'.$forum->id.'" enctype="multipart/form-data">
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
                                            </div>';
                                            $getTags = $db->get('forum_tags', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');
                                            if(!empty($getTags->data)){
                                                $forumHtml.='<select name="tag" class="form-control select2" style="width: 100%;">
                                                    <option value="">Choose Tag</option>';
                                                    foreach($getTags->data as $tag){
                                                        $forumHtml.='<option value="'.$tag->id.'">'.$tag->title.'</option>';
                                                    }
                                                $forumHtml.='</select>';
                                            }
                                            $forumHtml.='<div class="col-md-12">
                                                <div class="text-center">
                                                    <input type="hidden" name="userid" value="'.$forum->userid.'">
                                                    <input type="hidden" name="parentid" value="'.$forum->id.'">
                                                    <button type="submit" class="rounded-btn w-100 submitBtn" onclick="submitForumReply('.$forum->id.')">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>';
        $forumHtml.= '</div>';

        $db->update('forum', array('id'=>$forum->id), array('isShow'=>1));
    }
    $response->status = 'success';
    $response->html = $forumHtml;

}else{
    $response->status = 'error';
}

$site->json($response);
?>