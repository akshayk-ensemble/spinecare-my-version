//More Images Section
$(document).ready(function() {
    var myDropzone = new Dropzone("#kt_dropzonejs_example_1", {
        url: "../ajax/admin/gallery-images/?id="+id, // Set the url for your upload script location
        paramName: "file", // The name that will be used to transfer the file
        maxFiles: 10,
        maxFilesize: 10, // MB
        addRemoveLinks: true,
        accept: function(file, done) {
            done();
        }
    });

    $('.delImg').click(function(){
        var obj = this;
        var id = $(this).data('id');
        $.post( "../ajax/admin/gallery-images/", { type: "delete", id: id })
          .done(function( data ) {
            if(data.image==true){
                obj.parentNode.remove();
            }
        });
    });
});