$(document).ready(function() {
    $('#addMore').click(function(){
        addField();
    });
    $('.Dele').click(removeField);
});

function addField(){
    c = document.createElement('tr');

    a = '<td>'+
            '<input type="text" class="form-control" name="title[]" value="" data-type="string" data-label="Title">'+
        '</td>'+
        '<td>'+
            '<input type="number" class="form-control" name="srt[]" value="" data-type="string" data-label="Order">'+
        '</td>'+
        '<td class="text-center cursor-pointer">'+
            '<i class="la la-trash text-danger fs-1 mt-2 Dele" data-remove=""></i>'+
            '<input type="hidden" name="id[]" value="new">'
        '</td>';

    c.innerHTML = a;
    $(c).find('.Dele').click(removeField);
    $('#main').append(c); 
}

function removeField(){
    if(confirm("are you sure")){
        var obj = this;
        var id = obj.d('remove');
        if(id!=''){
            $.post( '../ajax/admin/delete-addnew-data/', {id: id, type: 'marquee'})
                .done(function(data){
                obj.parentNode.parentNode.remove();
            });
        }else{
            obj.parentNode.parentNode.remove();
        }  
    }
}