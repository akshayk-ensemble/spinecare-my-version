// Practice Login Popup ---- Start
$(document).ready(function(){
    $('#practicelogin').formchecker();
    $('#practiceChatName').formchecker();
    $("#forum-input-form").formchecker({onValid:submitForumInput});
    if(!seslogin){
        $('#loginModal').modal('show');
    }
    // Refresh forums every 10 minute
    setInterval(refreshForums, 600000);

    $('#daterangepicker').daterangepicker({
        autoUpdateInput: false,  // Prevents auto-filling the input field with the selected date range
        autoApply: false,        // Dates are applied only when the user clicks "Apply"
        locale: {
            cancelLabel: 'Clear',
            applyLabel: 'Apply'
        }
    });
    
    // When a date range is selected, update the input field
    $('#daterangepicker').on('apply.daterangepicker', function(ev, picker) {
        // Set the input field with the selected date range
        $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
    });
    
    // When the cancel button is clicked, clear the input field (set to null)
    $('#daterangepicker').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val(''); // Set input field to null (empty)
    });

    $('.select2').select2();
});
// Practice Login Popup ---- End


// Chat User Popup ---- Start
$("#officeChatCard").click(function(){
    if(showModal == 1){
        var exampleModal = new bootstrap.Modal(document.getElementById('chatNameModal'));
        exampleModal.show();
    }
});
$("#officeChatTab").click(function(){
    if(showModal == 1){
        var exampleModal = new bootstrap.Modal(document.getElementById('chatNameModal'));
        exampleModal.show();
    }
});

// For the select dropdown
$('#choosedName').change(function() {
    let selectedValue = $(this).val();
    if(selectedValue == 'other'){
        $('#otherUserDiv').show('slow');
    }else{
        $('#otherUserDiv').hide('slow');
    }
});

// Form Input Section : Start
function submitForumInput() {
    var obj = $("#forum-input-form");
    var formData = new FormData(obj[0]);  // Create FormData object from the form
    // Disable the submit button and show the loader
    $(obj).find('.loginBtn').prop('disabled', true);
    document.getElementById('loaderOverlay').style.visibility = 'visible';

    $.ajax({
        url: "ajax/site/add-to-forum-table/",  // Your server-side URL
        type: "POST",
        data: formData,
        processData: false,  // Important: Prevent jQuery from processing the data
        contentType: false,  // Important: Let the browser set the content type
        success: function(data){
            if(data.status == 'success'){
                $(obj)[0].reset();  // Reset the form
                $('#forumItemDiv').prepend(data.html);
                $('[data-bs-toggle="tooltip"]').tooltip();
            }else{
                $(obj).find('.loginBtn').prop('disabled', false);
            }
            document.getElementById('loaderOverlay').style.visibility = 'hidden';  // Hide the loader
        }
    });

    return false;
}
// Form Input Section : End

// Flag Button Script : Start
function changeForumFlag(forumid){
	document.getElementById('loaderOverlay').style.visibility = 'visible';
	if(forumid!=''){
        let forumFlag = $('#forumFlag'+forumid);
		$.post( "ajax/site/flag-forum/", {id: forumid})
		.done(function( data){
            if(data.status == 'flagged'){
                forumFlag.addClass('flagged');
                forumFlag.attr('data-bs-original-title', 'Mark as Unflagged');
                // Reinitialize tooltips
                $('[data-bs-toggle="tooltip"]').tooltip();
            }else if (data.status == 'unflagged'){
                forumFlag.removeClass('flagged');
                forumFlag.attr('data-bs-original-title', 'Mark as Flagged');
                // Reinitialize tooltips
                $('[data-bs-toggle="tooltip"]').tooltip();
            }else{
                console.error('Unexpected status:', data.status);
            }
			document.getElementById('loaderOverlay').style.visibility = 'hidden';
		});
	}
}
// Flag Button Script : End

// Reply Form Section : Start
function showReplyForm(forumId) {
    // Toggle visibility
    $('#addReplyDiv'+forumId).slideToggle();
}

function submitForumReply(forumid){
    $('#forum-reply-form'+forumid).formchecker();

    var obj = $("#forum-reply-form"+forumid);
    var formData = new FormData(obj[0]);  // Create FormData object from the form
    // Disable the submit button and show the loader
    $(obj).find('.submitBtn').prop('disabled', true);
    document.getElementById('loaderOverlay').style.visibility = 'visible';

    $.ajax({
        url: "ajax/site/add-to-forum-table/",  // Your server-side URL
        type: "POST",
        data: formData,
        processData: false,  // Important: Prevent jQuery from processing the data
        contentType: false,  // Important: Let the browser set the content type
        success: function(data){
            if(data.status == 'success'){
                $(obj)[0].reset();  // Reset the form
                $('#forumItemDiv').prepend(data.html);
                $('#forumReplyBtn'+forumid).hide();
                $('#addReplyDiv'+forumid).hide();
                $('[data-bs-toggle="tooltip"]').tooltip();
            }else{
                $(obj).find('.submitBtn').prop('disabled', false);
            }
            document.getElementById('loaderOverlay').style.visibility = 'hidden';  // Hide the loader
        }
    });

    return false;
}
// Reply Form Section : End

// Refreshes the Forum Every 10 Minute
function refreshForums() {
    $.ajax({
        url: "ajax/site/fetch-forum/", // Endpoint to fetch forum data
        method: "GET",
        processData: false,
        contentType: false,
        success: function (data){
            if(data.status == 'success'){
                $("#forumItemDiv").prepend(data.html); // Update the div with new content
                $('[data-bs-toggle="tooltip"]').tooltip();
                //location.reload();
            }
        },
        error: function () {
            console.error("Failed to fetch forum data.");
        }
    });
}

//File Upload Size : Start
function uploadSize(obj) {
    if(obj.files.length > 0){
        var totalSize = 0;
        // Loop through each selected file and add their size
        for(var i = 0; i < obj.files.length; i++){
            totalSize += obj.files[i].size;
        }
        // Check if total size exceeds 50MB (50MB = 50 * 1024 * 1024 bytes)
        if(totalSize > 50 * 1024 * 1024){
            $('#fileError').show();  // Show error message
            return false;
        }else{
            $('#fileError').hide();  // Hide error message if file size is valid
            return true;
        }
    }else{
        return false;
    }
}    
//File Uplaod Size : End

// Chat User Popup ---- End

document.addEventListener('DOMContentLoaded', function () {
    const togglers = document.querySelectorAll('.tree-view .caret');

    togglers.forEach(function (caret) {
        caret.addEventListener('click', function () {
            const content = this.nextElementSibling; // Get the content div
            if (content) {
                // Toggle the content visibility
                content.style.display = content.style.display === 'none' || !content.style.display ? 'block' : 'none';
                
                // Add or remove the "caret-down" class to change the icon
                this.classList.toggle('caret-down');
            }
        });
    });
});
