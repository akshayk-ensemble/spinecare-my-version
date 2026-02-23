<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Site Options - <?php echo ucfirst($v1) ?></h3>
                </div>
            </div>
            <form class="form" method="POST" action="" id="options" enctype="multipart/form-data">
                <div class="card-body">
                    <div class="form-group">
                        <label>Site title:</label>
                        <input class="form-control"  type="text" name="option[title]" value="<?php echo isset($optarray['title'])?$optarray['title']:''?>">
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Analytics Code:</label>
                        <textarea class="form-control" name="option[analytics]"><?php echo isset($optarray['analytics'])?$optarray['analytics']:''?></textarea>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Robot txt file:</label>
                        <input name="robots" type="file" class="form-control">
                        <span class="form-text text-muted">* Only text files allowed</span>
                        <?php 
                        if(isset($optarray['robots']) && $optarray['robots']!=''){
                            ?>
                            <a href="<?php echo $site->domain.$optarray['robots']?>" class="btn btn-light-primary font-weight-bold btn-sm" target="_blank">View file</a>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Site map:</label>
                        <input name="sitemap" type="file" class="form-control">
                        <span class="form-text text-muted">* Only Xml files allowed</span>
                        <?php 
                        if(isset($optarray['sitemap']) && $optarray['sitemap']!=''){
                            ?>
                            <a href="<?php echo $site->domain.$optarray['sitemap']?>" class="btn btn-light-primary font-weight-bold btn-sm" target="_blank">View file</a>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="mb-5">
                        <h5 class="form-label mb-4">Password Login</h5>
                        <div class="form-group mb-2">
                            <label>Username</label>
                            <input class="form-control"  type="text" name="option[username]" value="<?php echo isset($optarray['username'])?$optarray['username']:''?>">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input class="form-control"  type="text" name="option[password]" value="<?php echo isset($optarray['password'])?$optarray['password']:''?>">
                        </div>
                    </div>
                    <!--<div class="mb-5">
                        <label class="form-label mb-4">Maintentance Mode</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="maint" id="maintCheckBox" <?php echo isset($optarray['maintenance']) && $optarray['maintenance']==1?'checked':''?> value="1">
                            <label class="form-check-label" for="maintCheckBox">
                                Activate Maintenance Mode
                            </label>
                        </div>
                        <input type="hidden" id="maintTextBox" name="option[maintenance]" value="<?php echo isset($optarray['maintenance'])?$optarray['maintenance']:''?>">
                    </div>-->
                </div>
                <div class="card-footer">
                    <button name="subOption" class="btn btn-primary mr-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php 
$account->addfooterjs('options', array($assetUrl.'pagejs/option-general.js'));
?>