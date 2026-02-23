<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Site Options - Social</h3>
                </div>
            </div>
            <form class="form" method="POST" action="" enctype="multipart/form-data" id="options">
                <div class="card-body">
                    <div class="form-group">
                        <label>Facebook:</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="btn btn-icon btn-facebook" type="button"> 
                                <i class="fab fa-facebook"></i>
                            </button>
                            </div>
                            <input name="option[fb]" class="form-control" placeholder="Facebook page url" type="text" value="<?php echo isset($optarray['fb'])?$optarray['fb']:''?>">
                        </div>
                    </div>
                   
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Instagram:</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="btn btn-icon btn-instagram" type="button"> 
                                    <i class="fab fa-instagram"></i>
                                </button>
                            </div>
                            <input name="option[instagram]" class="form-control" placeholder="Instagram url" type="text" value="<?php echo isset($optarray['instagram'])?$optarray['instagram']:''?>">
                        </div>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Twitter:</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="btn btn-icon btn-twitter" type="button"> 
                                    <i class="fab fa-twitter"></i>
                                </button>
                            </div>
                            <input name="option[twitter]" class="form-control" placeholder="Twitter url" type="text" value="<?php echo isset($optarray['twitter'])?$optarray['twitter']:''?>">
                        </div>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="form-group">
                        <label>Linkedin:</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="btn btn-icon btn-linkedin" type="button"> 
                                    <i class="fab fa-linkedin"></i>
                                </button>
                            </div>
                            <input name="option[linkedin]" class="form-control" placeholder="Linkedin url" type="text" value="<?php echo isset($optarray['linkedin'])?$optarray['linkedin']:''?>">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button name="subOption" class="btn btn-primary mr-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>