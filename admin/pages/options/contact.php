<div class="row">
    <div class="col-lg-12">
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Site Options - Contact</h3>
                </div>
            </div>
            <form class="form" method="POST" action="" enctype="multipart/form-data" id="options">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 pe-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4 mt-5">
                                        <label class="form-label">Address - 1</label>
                                        <textarea class="form-control" name="option[address1]" rows="5"><?php echo isset($optarray['address1'])?$optarray['address1']:''?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4 mt-5">
                                        <label class="form-label">Address - 2</label>
                                        <textarea class="form-control" name="option[address2]" rows="5"><?php echo isset($optarray['address2'])?$optarray['address2']:''?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-5"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-5">
                                        <label class="form-label">Phone (DISC)</label>
                                        <input class="form-control"  type="text" name="option[discphone]" value="<?php echo isset($optarray['discphone'])?$optarray['discphone']:''?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-5">
                                        <label class="form-label">Phone (SPINE)</label>
                                        <input class="form-control"  type="text" name="option[spinephone]" value="<?php echo isset($optarray['spinephone'])?$optarray['spinephone']:''?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-5"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Email</label>
                                        <input class="form-control"  type="text" name="option[email]" value="<?php echo isset($optarray['email'])?$optarray['email']:''?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Whatsapp</label>
                                        <input class="form-control"  type="text" name="option[whatsapp]" value="<?php echo isset($optarray['whatsapp'])?$optarray['whatsapp']:''?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-5"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Fax</label>
                                        <input class="form-control"  type="text" name="option[fax]" value="<?php echo isset($optarray['fax'])?$optarray['fax']:''?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Text Message</label>
                                        <input class="form-control"  type="text" name="option[msgphone]" value="<?php echo isset($optarray['msgphone'])?$optarray['msgphone']:''?>">
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-5"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4 mt-5">
                                        <label class="form-label">Location</label>
                                        <textarea class="form-control" name="option[location]" rows="3"><?php echo isset($optarray['location'])?$optarray['location']:''?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button name="subOption" class="btn btn-sm btn-primary mr-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>