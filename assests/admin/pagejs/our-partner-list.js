$(document).ready(function() {
    $('#addMorePart').click(function(){
        addPartField();
    });
    $('.DelePart').click(removePartField);
});

function addPartField(){
    c = document.createElement('tr');

    a = '<td>'+
            '<input type="text" class="form-control" name="title[]" value="" data-type="string" data-label="Title">'+
        '</td>'+
        '<td>'+
            '<input type="text" class="form-control" name="link[]" value="">'+
        '</td>'+
        '<td>'+
            '<input type="number" class="form-control" name="srt[]" value="">'+
        '</td>'+
        '<td class="text-center cursor-pointer">'+
            '<i class="la la-trash text-danger fs-1 mt-2 DelePart" data-remove=""></i>'+
            '<input type="hidden" name="id[]" value="new">'
        '</td>';

    c.innerHTML = a;
    $(c).find('.DelePart').click(removePartField);
    $('#mainPart').append(c); 
}

function removePartField(){
    if(confirm("are you sure")){
        var obj = this;
        var id = obj.d('remove');
        if(id!=''){
            $.post( '../ajax/admin/delete-addnew-data/', {id: id, type: 'our-partner'})
                .done(function(data){
                obj.parentNode.parentNode.remove();
            });
        }else{
            obj.parentNode.parentNode.remove();
        }  
    }
}