var pageno = 0;

$(document).ready(function(){
	//pageLoadMore();
	$('#load-more-btn').click(function(){
		pageLoadMore();
	});
});

function pageLoadMore(){
	var type = $('#typeVal').val();
	$('#pageloader').show();
	$('#load-more-btn').attr('disabled','disabled');
	if(type!=''){
		$.post( "ajax/site/media-load/", {page: pageno, type: type})
		.done(function( data){
			$('#mediacontent').append(data.data);
			pageno = parseInt(pageno)+1;
			if(pageno == data.pageno){
				$('#load-more-btn').hide();
			}
			$('#pageloader').hide();
			$('#load-more-btn').removeAttr('disabled');
		});
	}
}

$("#carousel-2").owlCarousel({
    autoplay: true,
    rewind: false, /* use rewind if you don't want loop */
    margin: 20,
    loop: true,
     /*
    animateOut: 'fadeOut',
    animateIn: 'fadeIn',
    */
    responsiveClass: true,
    autoHeight: true,
    autoplayTimeout: 7000,
    smartSpeed: 800,
    nav: true,
    dots:false,
    navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
    responsive: {
      	0: {
        	items: 1
      	},
		600: {
			items: 3
		},
		1024: {
			items: 4
		},
		1366: {
			items: 3
		}
    }
});

$('.testimonials-carousel-two').owlCarousel({
    loop: true,
    margin: 50,
    autoplayTimeout: 5000,
    autoplaySpeed: 500,
    nav: false,
    autoplay: true,
    dots: true,
    autoplayHoverPause: true,
    responsive: {
		0: {
			items: 1
		}
    }
})


$('.testimonials-carousel').owlCarousel({
    loop: true,
    margin: 50,
    autoplayTimeout: 8000,
    autoplaySpeed: 500,
    nav: false,
    autoplay: true,
    dots: true,
    autoplayHoverPause: true,
    responsive: {
		0: {
			items: 1
		}
    }
})

filterSelection("all");
function filterSelection(c){
	$('#typeVal').val(c);
	pageno = 0;
	pageLoadMore();
	$('#mediacontent').html('');
}

// Add active class to the current button (highlight it)
var btnContainer = document.getElementById("myBtnContainer");
var btns = btnContainer.getElementsByClassName("btn");

for (var i = 0; i < btns.length; i++) {
  	btns[i].addEventListener("click", function() {
		// Remove the active class from all buttons
		for (var j = 0; j < btns.length; j++) {
		btns[j].classList.remove("active");
		}
		// Add the active class to the clicked button
		this.classList.add("active");
  	});
}
  
//   // Add active class to the current button (highlight it)
//   var btnContainer = document.getElementById("myBtnContainer");
//   var btns = btnContainer.getElementsByClassName("btn");
//   for (var i = 0; i < btns.length; i++) {
//     btns[i].addEventListener("click", function(){
//       var current = document.getElementsByClassName("active");
//       current[0].className = current[0].className.replace(" active", "");
//       this.className += " active";
//     });
//   }