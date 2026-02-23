$(document).ready(function() {
    $('#addMoreSpec').click(function(){
        addSpecField();
    });
    $('.Delespec').click(removeSpecField);
});

function addSpecField(){
    c = document.createElement('tr');

    a = '<td>'+
            '<input type="text" class="form-control" required name="item[]" value="" data-type="string" data-label="Title">'+
        '</td>'+
        '<td>'+
            '<input type="number" class="form-control" required data-type="number" name="amount[]" value="">'+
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
            $.post( '../ajax/admin/delete-details/', {id: id, table: 'selfpay_items'})
                .done(function(data){
                obj.parentNode.parentNode.remove();
            });
        }else{
            obj.parentNode.parentNode.remove();
        }  
    }
}