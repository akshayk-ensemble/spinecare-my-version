<div class="row">
    <div class="col-lg-12">
        <div class="card card-custom">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">Scripts</h3>
                </div>
            </div>
            <form class="form" method="POST" action="" enctype="multipart/form-data" id="options">
                <div class="card-body">
                    <div class="mb-5">
                        <label class="form-label">Header Scripts/ Tags:</label>
                        <textarea class="form-control" name="option[headscript]" rows="10"><?php echo isset($optarray['headscript'])?$optarray['headscript']:''?></textarea>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="mb-5">
                        <label class="form-label">Body Scripts/ Tags:</label>
                        <textarea class="form-control" name="option[bodyscript]" rows="10"><?php echo isset($optarray['bodyscript'])?$optarray['bodyscript']:''?></textarea>
                    </div>
                    <div class="separator separator-dashed my-5"></div>
                    <div class="mb-5">
                        <label class="form-label">Footer Scripts/ Tags:</label>
                        <textarea class="form-control" name="option[footerscript]" rows="10"><?php echo isset($optarray['footerscript'])?$optarray['footerscript']:''?></textarea>
                    </div>
                </div>
                <div class="card-footer">
                    <button name="subOption" class="btn btn-sm btn-primary mr-2">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>