<?php 
$response = new stdClass();
$response->status   = "error";
$response->html     = '';

if(isset($_POST['message'], $_POST['userid'])){
    $message    = $site->esc($_POST['message']);
    $userid     = $site->esc($_POST['userid']);
    $tag        = isset($_POST['tag'])?intval($_POST['tag']):NULL;
    $parentid   = isset($_POST['parentid'])?intval($_POST['parentid']):null;

    if($message!='' && intval($userid)>0){
        $forumHtml  = '';
        $fileHtml   = '';
        $replyHtml  = '';
        $id = $db->insert('forum', array('userid'=>$userid, 'content'=>$message, 'tag'=>$tag, 'parentid'=>$parentid, 'created_at'=>$datetime));

        if($id){
            $getUsername = $db->get('chat_users', array('id'=>$userid), 'id, name');

            if($parentid!=null){
                $parentForum = $db->get('forum', array('id'=>$parentid), 'content, userid, created_at');
                if($parentForum!=false){
                    $parentUser  = $db->get('chat_users', array('id'=>$parentForum->userid), 'name');

                    $replyHtml.='<div class="forum-item-parent mb-3 p-3 border rounded bg-light">
                        <a href="practice/?tab=office-chat#forumItem-'.$parentid.'">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-dark">'.$parentUser->name.' (Parent Post)</h6>
                                <h6 class="mb-0 text-muted">'.date('M d, Y h:i A', strtotime($parentForum->created_at)).'</h6>
                            </div>
                            <div class="mt-2">
                                <p class="mb-0">'.$parentForum->content.'</p>
                            </div>
                        </a>
                    </div>';
                }
                $db->update('forum', array('id'=>$parentid), array('reply'=>1));
            }

            $attachment = 0;
            if(isset($_FILES['msgFile'])){
                $files = $_FILES['msgFile'];
                $multiFile  = $site->format_multi_file($files);
                if(!empty($multiFile)){
                    $totalFileSize = 0;  // Initialize total file size
                    $maxFileSize = 50 * 1024 * 1024;  // 50 MB in bytes

                    foreach($multiFile as $file){
                        $totalFileSize += $file['size']; // Add the size of each file
                        if($totalFileSize > $maxFileSize){
                            $response->status = 'error';
                        }else{
                            $fileInfo = pathinfo($file['name']);
                            $newfile = $site->upload_file($file, 'forum-files', $fileInfo['filename'], array('pdf', 'docx', 'doc', 'png', 'jpg', 'xl', 'xlsx', 'txt', 'jpeg'),'0');
                            if($newfile){
                                $db->insert('forum_files', array('forumid'=>$id, 'file_name'=>$fileInfo['filename'], 'file_uploaded'=>$newfile));
                                $fileHtml.='<a href="uploads/forum-files/'.$newfile.'" target="_blank" data-bs-toggle="tooltip" data-bs-placement="top" title="'.$fileInfo['filename'].'" style="    margin-right: 5px;">
                                    <i class="bi bi-pin-fill me-1"></i>
                                    '.$site->more($fileInfo['filename'], 10).'
                                </a>';
                                $attachment = 1;
                            }
                        }
                    }
                    $db->update('forum', array('id'=>$id), array('attachment'=>$attachment));
                }
            }

            $getForumData = $db->get('[forum=f]', array('#join'=>'join forum_tags as t on t.id=f.tag', 'f.id'=>$id), 'f.id, f.content, f.flagged, f.parentid, f.created_at, t.title as tag');
            if($getForumData!=false){
                $forumHtml.='<div class="forum-item">';
                    if($getForumData->parentid!=null){
                        $forumHtml.= $replyHtml;
                    }
                    $forumHtml.='<div class="forum-item-header mb-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <button class="flag-btn '.($getForumData->flagged==1?"flagged":"").' me-3" id="forumFlag'.$getForumData->id.'" onclick="changeForumFlag('.$getForumData->id.')" data-bs-toggle="tooltip" data-bs-placement="top" title="'.($getForumData->flagged==1?"Unflag":"Flag").' this post">
                                <i class="bi bi-flag-fill" style="font-size: 1.5rem;"></i>
                            </button>
                            <!--- Flag Button : Start -->
                            <h6 class="mb-0">'.$getUsername->name.'</h6>
                        </div>
                        <h6 class="mb-0">'.date('M d, Y h:i A', strtotime($getForumData->created_at)).'</h6>
                    </div>
                    <div class="forum-item-content">
                        <p>'.$getForumData->content.'</p>
                    </div>
                    <div class="forum-item-files">
                        '.$fileHtml.'    
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="forum-item-actions mt-3" id="">
                            <button class="btn btn-sm reply-btn" onclick="showReplyForm('.$getForumData->id.')">
                                <i class="bi bi-reply me-1"></i> Reply
                            </button>
                        </div>
                        <h6 class="mb-0 text-muted">'.$getForumData->tag.'</h6>
                    </div>
                    <div id="addReplyDiv'.$getForumData->id.'" class="mt-5" style="display:none;">
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <div class="text forum-input-div mb-5">
                                    <form action="" method="post" id="forum-reply-form'.$getForumData->id.'" enctype="multipart/form-data">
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
                                                    <div class="col-md-12 mb-3">';
                                                        $getTags = $db->get('forum_tags', array('#all'=>1, '#srt'=>'srt asc'), 'id, title');
                                                        if(!empty($getTags->data)){
                                                            $forumHtml.='<select name="tag" class="form-control select2" style="width: 100%;" data-type="string" data-label="Category">
                                                                <option value="">Choose Category</option>';
                                                                foreach($getTags->data as $tag){
                                                                    $forumHtml.='<option value="'.$tag->id.'">'.$tag->title.'</option>';
                                                                }
                                                            $forumHtml.='</select>';
                                                        }
                                                    $forumHtml.='</div>
                                                    <div class="col-md-12">
                                                        <div class="text-center">
                                                            <input type="hidden" name="userid" value="'.$userid.'">
                                                            <input type="hidden" name="parentid" value="'.$getForumData->id.'">
                                                            <button type="submit" class="rounded-btn w-100 submitBtn" onclick="submitForumReply('.$getForumData->id.')">Submit</button>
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
                </div>';
            }

            $response->status = 'success';
            $response->html = $forumHtml;
        }

    }
}
$site->json($response);
?>