$(document).ready(function(){
	$("#main-form").formchecker();
	$("#modal-form").formchecker();
	$("#about-contact-form").formchecker();
	/***** send OTP *******/
	$('.sendOtp').click(function () {
	    var formid = $(this).data('form');
	    var isValid = formchecker.test(document.getElementById(formid), true);
	    if (isValid) {
	        var form = $(this).closest('form');
	        var loader = form.find('.enquiry-loader');
	        loader.show();
	        var othsec = form.find('.othSec');
	        var otpsec = form.find('.otpSec');
	        var messageDiv = form.find('.enquiry-message');
	        
	        var formData = form.serialize();

	            // Send AJAX POST to backend to send OTP
	            $.ajax({
	                url: 'ajax/site/send-otp/',
	                type: 'POST',
	                data: formData,
	                success: function (response) {
	                    loader.hide();
	                    try {
	                        var res = JSON.parse(response);
	                        if (res.success) {
	                            messageDiv.html('<div class="text-success">' + res.msg + '</div>');
	                            othsec.hide();
	                            otpsec.show();
	                            otpsec.find('.otp-input').prop('disabled', false);
	                        } else {
	                            messageDiv.html('<div class="text-danger">Error: ' + res.error + '</div>');
	                        }
	                    } catch (e) {
	                        messageDiv.html('<div class="text-danger">Invalid response from server.</div>');
	                    }
	                },
	                error: function () {
	                    loader.hide();
	                    messageDiv.html('<div class="text-danger">Request failed. Please try again.</div>');
	                }
	            });
	       
	    }
	});

	
	$("#form-subscribe").formchecker({onValid:submitSubscription});
	
	// Validate phone number on input change
    $(".validate-phone").on("input", function() {
        var phoneNumber = $(this).val();
        var digitCount = phoneNumber.replace(/\D/g, '').length; // Get the number of digits (ignoring non-digits)

        // Check if the number of digits is greater than 10
        if (digitCount == 10) {
			$(this).css("border", "2px solid green"); // Valid (green border)
            $(this).next('.error-message').hide(); // Hide error message
        } else {
			$(this).css("border", "2px solid red"); // Invalid (red border)
            $(this).next('.error-message').show(); // Show error message
        }
    });
});

//Modal Make an Appointment
$('#modalInq').change(function(){
	var inqType = $('#modalInq').val();
	if(inqType == 'Appointment Scheduling'){
		$('#modalappDetails').show();
	}else{
		$('#modalappDetails').hide();
	}
});

//Contact Make an Appointment
$('#contactInq').change(function(){
	var inqType = $('#contactInq').val();
	if(inqType == 'Appointment Scheduling'){
		$('#contactappDetails').show();
	}else{
		$('#contactappDetails').hide();
	}
});

// On form submission, get the reCAPTCHA token
document.getElementById('main-form').addEventListener('submit', function(e) {
	e.preventDefault(); // Prevent form from submitting immediately
	verifyOtp('main-form', function(success) {
		if (success) {
			grecaptcha.ready(function() {
				// Execute reCAPTCHA with 'submit' action
				grecaptcha.execute(sitekey, {action: 'submit'}).then(function(token) {
					// Set the token value in the hidden input field
					document.getElementById('mainrecaptchaToken').value = token;
					submitEnquiry();
				});
			});
		}
	});
});

//Enquiry Form
function submitEnquiry(){
	obj = $("#main-form");
	$(obj).find('.submitBtn').prop('disabled', true);
	var loader = obj.find('.enquiry-loader');
	loader.show();
	
	$.post( "ajax/site/get-enquiry/", $(obj).serialize())
	  .done(function( data ) {
		if(data.status=='success'){
			$(obj)[0].reset();
			window.location.href = "thank-you/";
		}else{
			$('.enquiry-message').html('<div class="text-danger">Something went wrong, Unable to sent Email.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}
		loader.hide();
	});
	return false;
}

/********** Modal Form *********/

// On form submission, get the reCAPTCHA token
document.getElementById('modal-form').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent default form submission
    verifyOtp('modal-form', function(success) {
        if (success) {
            grecaptcha.ready(function() {
                grecaptcha.execute(sitekey, { action: 'submit' }).then(function(token) {
                    document.getElementById('modalrecaptchaToken').value = token;
                    modalEnquiry(); // your actual form submission function
                });
            });
        }
    });
});

//Modal Enquiry Form
function modalEnquiry(){
	obj = $("#modal-form");
	$(obj).find('.submitBtn').prop('disabled', true);
	var loader = obj.find('.enquiry-loader');
	loader.show();
	$.post( "ajax/site/get-modal-contact/", $(obj).serialize())
	  .done(function( data ) {
		if(data.status=='success'){
			$(obj)[0].reset();
			window.location.href = "thank-you/";
		}else{
			$('.enquiry-message').html('<div class="text-danger">Something went wrong, Unable to sent Email.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}
		loader.hide();
	});
	return false;
}

//Subscription Form
function submitSubscription(){
	obj = $("#form-subscribe");
	$(obj).find('.submitBtn').prop('disabled', true);
	$('.subscribe-loader').show();
	$.post( "ajax/site/get-subscription-data/", $(obj).serialize())
	  .done(function( data ) {
		if(data.status == 'success'){
			$(obj)[0].reset();
			$('#newsletterMsg').html('<div class="text-success">Thank you for subscribing! You have successfully joined our newsletter.</div>');
		}else if(data.status == 'subscribed'){
			$('#newsletterMsg').html('<div class="text-warning">You are already subscribed! Stay tuned for more updates.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}else{
			$('#newsletterMsg').html('<div class="text-danger">Something went wrong, Unable to sent Email.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}
		$('.subscribe-loader').hide();
	});
	return false;
}

// Select all elements with the class 'about-contact-form'
document.querySelectorAll('.about-contact-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // Prevent form from submitting immediately
        verifyOtp('about-contact-form', function(success) {
	        if (success) {
		        grecaptcha.ready(function() {
		            // Execute reCAPTCHA with 'submit' action
		            grecaptcha.execute(sitekey, {action: 'submit'}).then(function(token) {
		                // Set the token value in the hidden input field
		                document.getElementById('contactrecaptchaToken').value = token;
		                submitContact(form); // Pass the form to the submit function
		            });
		        });
	        }
	    });
    });
});

//Contact Form
function submitContact(){
	obj = $(".about-contact-form");
	$(obj).find('.submitBtn').prop('disabled', true);
	var loader = obj.find('.enquiry-loader');
	loader.show();
	$.post( "ajax/site/get-contact-details/", $(obj).serialize())
	  .done(function( data ) {
		if(data.status=='success'){
			$(obj)[0].reset();
			window.location.href = "thank-you/";
		}else{
			obj.find('.enquiry-message').html('<div class="text-danger">Something went wrong, Unable to sent Email.</div>');
			$(obj).find('.submitBtn').prop('disabled', false);
		}
		loader.hide();
	});
	return false;
}

function verifyOtp(formId, callback) {
    var form = $('#' + formId);
    var messageDiv = form.find('.enquiry-message');
    var submitBtn = form.find('.submitBtn');
    let otp = form.find('.otp-input').val();

    $.post('ajax/site/verify-otp/', { otp }, function(res) {
        if (res.success) {
            messageDiv.html('<span style="color:green;">OTP verified successfully.</span>');
            submitBtn.prop('disabled', false);
            callback(true);
        } else {
            messageDiv.html('<span style="color:red;">' + res.error + '</span>');
            callback(false);
        }
    }, 'json');
}


