<?php
$response = new stdClass();
$response->status = "error";
$response->data = '';
if(isset($_POST['page'], $_POST['type'])){
    $page = intval($_POST['page']);
    $type = $site->esc($_POST['type']);

    if($page>=0 && $type!=''){

        $cond = array('#join'=>'join media as m on m.pageid=p.id', 'p.type'=>'media', '#all'=>1, '#srt'=>'m.created_at desc', '#limit'=>10, '#page'=>$page);
        if($type!='all'){
            $cond['m.type'] = $type; 
        }
        $getMedia = $db->get('[pages=p]', $cond, 'p.id, p.heading, p.slug, m.image, m.description, m.type');
        if(!empty($getMedia->data)){
            $imageQry = 'SELECT `image` FROM `media_gallery_images` WHERE `pageid` = :pageid LIMIT 4';
            $imageStmt = $pdo->prepare($imageQry);
            foreach($getMedia->data as $media){
                if($media->type == 'gallery'){
                    $imageStmt->execute([':pageid' => $media->id]);
                    $images = $imageStmt->fetchAll(PDO::FETCH_OBJ);

                    $response->data.='<div class="column gallery show">
                        <div class="media-content-div px-4 py-4">
                            <div class="row">
                                <h3>'.$media->heading.'</h3>
                                <div class="mb-3">'.$site->more($media->description, 180).'</div>';
                                if(!empty($images)){
                                    foreach($images as $i=>$img){
                                        $response->data.='<div class="col-lg-3 col-md-6 col-sm-12">';
                                            if($i==3){
                                                $response->data.='<a href="'.$media->slug.'/">
                                                    <div class="view-more">
                                                        <img src="uploads/gallery-images/'.$img->image.'" class="img-fluid">
                                                        <h5>View More</h5>
                                                    </div>
                                                </a>';
                                            }else{
                                                $response->data.='<div>
                                                    <a href="'.$media->slug.'/">
                                                        <img src="uploads/gallery-images/'.$img->image.'" class="img-fluid">
                                                    </a>
                                                </div>';
                                            }
                                        $response->data.='</div>';
                                    }
                                }
                            $response->data.='</div>
                        </div>
                    </div>';
                }else{
                    $response->data.='<div class="column '.$media->type.'s show">
                        <div class="media-content-div px-4 py-4">
                            <div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div>
                                            <img src="uploads/media/'.$site->get_file_variation($media->image, '400x267').'" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <h3>'.$media->heading.'</h3>
                                        <div>'.$site->more($media->description, 100).'</div>
                                        <a href="'.$media->slug.'/" class="rounded-btn py-1 px-3 mt-3">View More</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
            }
            $response->pageno = $getMedia->pages;
        }

    }
}
$site->json($response);
?>