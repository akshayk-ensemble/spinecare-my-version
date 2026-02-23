$(document).ready(function(){
	$("#downloadFormModal").formchecker({onValid:submitDownload});
});

//Download Form
function submitDownload(){
	obj = $("#downloadFormModal");
	$(obj).find('.submitBtn').prop('disabled', true);
	$('.download-loader').show();
	$.post( "ajax/site/get-download-details/", $(obj).serialize())
	  .done(function(data) {
		if(data.status=='success'){
			$(obj)[0].reset();
			window.location.href = "thank-you/?type="+data.type;
		}else{
			//$('.cntct-msg').html('<div class="text-danger">Something went wrong, Unable to sent Email.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}
		$('.download-loader').hide();
	});
	return false;
}

$('#download-pop').on('shown.bs.modal', function(event){
    type = event.relatedTarget.dataset.type;
    if(type!=''){
        $('#form-type').val(type);
    }
});