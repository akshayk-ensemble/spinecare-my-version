$(document).ready(function() {
    $('#addMoreSpec').click(function(){
        addSpecField();
    });
    $('.Delespec').click(removeSpecField);
});

function addSpecField(){
    c = document.createElement('tr');

    a = '<td>'+
            '<input type="text" class="form-control" name="institle[]" value="" data-type="string" data-label="Title">'+
        '</td>'+
        '<td>'+
            '<input type="text" class="form-control" name="inspcp[]" value="">'+
        '</td>'+
        '<td class="text-center cursor-pointer">'+
            '<i class="la la-trash text-danger fs-1 mt-2 Delespec" data-remove=""></i>'+
            '<input type="hidden" name="id[]" value="new">'
        '</td>';

    c.innerHTML = a;
    $(c).find('.Delespec').click(removeSpecField);
    $('#mainSpec').append(c); 
}

function removeSpecField(){
    if(confirm("are you sure")){
        var obj = this;
        var id = obj.d('remove');
        if(id!=''){
            $.post( '../ajax/admin/delete-addnew-data/', {id: id, type: 'insurance'})
                .done(function(data){
                obj.parentNode.parentNode.remove();
            });
        }else{
            obj.parentNode.parentNode.remove();
        }  
    }
}