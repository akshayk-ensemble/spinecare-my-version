<?php 
if(isset($_POST['submit'])){
    //Specialities Section
    if(isset($_POST['item'], $_POST['amount'], $_POST['id'])){
        $item   = $_POST['item'];
        $amount     = $_POST['amount'];
        $ids        = $_POST['id'];
    
        foreach($ids as $i=>$dta){
            if($item[$i]!='' && $amount[$i]!=''){
                $sdata = array('title'=>$item[$i], 'amount'=>$amount[$i]);
                if($dta=='new'){
                   $db->insert('selfpay_items', $sdata);
                }else{
                    $db->update('selfpay_items', array('id'=>$dta), $sdata);
                }
            }
        }
    }
    
    $site->redirect($site->adminurl.'patient/self-pay/modify/'.$id.'/');
}
?>
<form method="POST" action="" id="defaultform" enctype="multipart/form-data">
    <div class="card shadow-sm">
        <div class="card-header"> 
            <div class="card-title">Self Pay Options</div>
            <div class="card-toolbar">
                <?php 
                echo '<a href="patient/self-pay/" class="text-right btn btn-sm btn-success font-weight-bold me-2"> <i class="fas fa-backward"></i> Back</a>';
                ?>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table id="mainSpec" class="table">
                            <tr>
                                <th class="w-75"><strong class="required">Title</strong></th>
                                <th><strong class="required">Amount</strong></th>
                                <th></th>
                            </tr>
                            <?php
                            $items = $db->get('selfpay_items', array('#all'=>1));
                            if(!empty($items->data)){
                                foreach($items->data as $acpt){
                                    ?>
                                    <tr>
                                        <td>
                                            <input type="text" class="form-control" name="item[]" value="<?php echo $acpt->title?>" data-type="string" data-label="Title">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="amount[]" value="<?php echo $acpt->amount?>">
                                        </td>
                                        <td class="text-center cursor-pointer">
                                            <i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove="<?php echo $acpt->id?>"></i>
                                            <input type="hidden" name="id[]" value="<?php echo $acpt->id?>">
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                <tr>
                                    <td class="w-75">
                                        <input type="text" class="form-control" name="item[]" value="" data-type="string" data-label="Title">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="amount[]" value="">
                                    </td>
                                    <td class="text-center cursor-pointer">
                                        <i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove=""></i>
                                        <input type="hidden" name="id[]" value="new">
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </table>
                        <span  type="button" class="badge badge-info" id="addMoreSpec">Add New + </span>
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
$account->addfooterjs('patient', array($assetUrl.'pagejs/selfpay.js'));
?> 