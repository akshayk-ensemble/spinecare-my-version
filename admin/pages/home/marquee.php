<?php 

if(isset($_POST['title'], $_POST['srt'], $_POST['id'])){
    $title  = $_POST['title'];
    $srt    = $_POST['srt'];
    $ids    = $_POST['id'];

    foreach($ids as $i=>$dta){
        if($title[$i]!=''){
            $data = array('title'=>$title[$i], 'srt'=>$srt[$i]);
            if($dta=='new'){
               $db->insert('home_marquee', $data);
            }else{
                $db->update('home_marquee', array('id'=>$dta), $data);
            }
        }
    }
    $site->msg('Marquee Content successfully updated.', 'success');
    $site->redirect($site->adminurl.'home/marquee/');
}

?>

<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header">
            <div class="card-title">Change Marquee</div>
            <!--<div class="card-toolbar">
                <a class="btn btn-sm btn-success" href="home/marquee/">  <i class="fas fa-backward"></i> Back</a>
            </div>-->
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table id="main" class="table">
                            <tr>
                                <th class="w-75"><strong>Title</strong></th>
                                <th><strong>Order</strong></th>
                                <th></th>
                            </tr>
                            <?php
                            $getContents = $db->get('home_marquee', array('#all'=>1, '#srt'=>'srt asc'));
                            if(!empty($getContents->data)){
                                foreach($getContents->data as $cont){
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control" name="title[]" value="<?php echo $cont->title?>" data-type="string" data-label="Title">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" name="srt[]" value="<?php echo $cont->srt?>" data-type="string" data-label="Order">
                                        </td>
                                        <td class="text-center cursor-pointer">
                                            <i class="la la-trash text-danger fs-1 mt-2 Dele" data-remove="<?php echo $cont->id?>"></i>
                                            <input type="hidden" name="id[]" value="<?php echo $cont->id?>">
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                <tr>
                                    <td class="w-75">
                                        <input type="text" class="form-control" name="title[]" value="" data-type="string" data-label="Title">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control" name="srt[]" value="" data-type="string" data-label="Order">
                                    </td>
                                    <td class="text-center cursor-pointer">
                                        <i class="la la-trash text-danger fs-1 mt-2 Dele" data-remove=""></i>
                                        <input type="hidden" name="id[]" value="new">
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                        <span  type="button" class="badge badge-info" id="addMore">Add New + </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary mr-2" name="submit">Submit</button>
        </div>
    </div>
</form>
<?php 
$account->addfooterjs('home', array($assetUrl.'pagejs/home-marquee.js'));
?>  