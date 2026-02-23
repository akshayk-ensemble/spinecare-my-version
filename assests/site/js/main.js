/* About Page */
$('nav.main>.tab').each(function(index){
  $(this).css({'transition-delay':((index*0.1)+'s')}); 
});

$('#grid_wrapper>card').each(function(index){
  $(this).css({'transition-delay':((index*0.05)+'s')}); 
});
$('document').ready(function(){
  $('#grid_wrapper').removeClass('init');
});
//$('nav.main').removeClass('inactive');
$('nav.main>.tab').click(function(e){
  var $eq=$('nav.main>.tab').index($(this));
  /*var $ripple=$("<div/>");
  $ripple.addClass('ripple');
  $ripple.css({left:e.clientX-$(this).offset().left,top:e.clientY-$(this).offset().top});
  $(this).append($ripple);
  setTimeout(function(){
    $ripple.remove();
  },1000);
  var $megaRipple=$("<div/>");
  $megaRipple.addClass('ripple');
  $megaRipple.addClass('mega');
  $megaRipple.css({
                  left:e.clientX,
                  top:e.clientY,
                  background:$(this).css('border-color')
                  });
  $('#content_wrapper>div.content').append($megaRipple);
  setTimeout(function(){
    $megaRipple.animate({opacity:0},1000);
    setTimeout(function(){
      $megaRipple.remove();
    },1000);
  },500);*/
  $('nav.main').find('.active').removeClass('active');
  $(this).addClass('active');
  $('#grid_wrapper>card>div').removeClass('active');
  var $card=$('#grid_wrapper>card').eq($eq).find('div');
  $('#content_wrapper>div.clone>span').html($card.find('span').html());
  $card.addClass('active');
  $('#content_wrapper>div.content>section').removeClass('active');
  $('#content_wrapper>div.content>section').eq($eq).addClass('active');
});

///******** remove space from mobile response *******/
/*document.querySelectorAll('#grid_wrapper').forEach(function(card) {
  card.addEventListener('click', function() {
      this.style.display = 'none';
  });
});*/
$('#grid_wrapper card').click(function(){
    $('#grid_wrapper').hide();
});

$('#content_wrapper .close').click(function(){
    $('#grid_wrapper').show();
});



hLists=document.getElementsByClassName('hList');
for(var i=0; i<hLists.length;i++)
  {
      hLists[i].leftScrollTarget=0;
      hLists[i].onmousewheel=function(event) {
      temp=this.leftScrollTarget-(event.wheelDelta*10);       if(temp<=0)
        this.leftScrollTarget=0;
      else if(temp>=this.scrollWidth-this.clientWidth)
        this.leftScrollTarget = this.scrollWidth-this.clientWidth;
      else 
        this.leftScrollTarget = temp;
        event.preventDefault();
      };
  }
/*function render(){
  window.requestAnimationFrame(render);
  for(var i=0;i<hLists.length;i++)
    {
      hLists[i].scrollLeft+=(hLists[i].leftScrollTarget-hLists[i].scrollLeft)/10;
    }
}render();*/
var sections=document.getElementById('about_content').getElementsByTagName('section');
for(var i=0;i<sections.length;i++)
  {
    sections[i].transY=0;
  }
/*window.onscroll=function(e){
  for(var i=0;i<sections.length;i++){
    sections[i].transY=(i)*parseInt(window.scrollY)
    sections[i].style.transform='translateY(-'+sections[i].transY+'px)';
  }
}*/

$('#grid_wrapper>card>div').click(function(){
	$(".about-inner .top-nav").addClass("active");
  
  //Get index of active section
  var $eq=$('#grid_wrapper>card').index($(this).parent());
  
  //clone the tab and add to content_wrapper
  var $clone = $(this).clone();
  $clone.addClass('clone');
  $('#content_wrapper').append($clone);
  setTimeout(function(){
    $clone.addClass('deactivate');
  },250);
  
  //Make overlay visible and animate to full size
$('#content_wrapper').removeClass('inactive');
  $('#content_wrapper>div.clone').css({
    top:$(this).offset().top - $(window).scrollTop() + ($(this).height()/2),
    left:$(this).offset().left - $(window).scrollLeft() + ($(this).width()/2),
    height:$(this).height(),
    width:$(this).width()
  }).show().animate({
    top:'50%',
    left:'50%',
    width:'100%',
    height:'100%'
  },500);
  
  //Add active class to clicked tab to make it disappear
  $('#grid_wrapper>card>div').removeClass('active');
  $(this).addClass('active');
  
  //500 ms after click  
  //overlay is fullSize
  setTimeout(function(){
    
    //Show menu
    $('nav').removeClass('inactive');
    
    //Activate tab on menu
    $('nav.main>.tab').removeClass('active');
    $('nav.main>.tab').eq($eq).addClass('active');
    //document.querySelectorAll('nav.main>.tab.active')[0].scrollIntoView();
	$(window).scrollTop(0);
    
  },500);
  
  //700ms after click 
  //Menu is visible
  setTimeout(function(){
    
    //Animate corresponding section content to life
    $('#content_wrapper>div.content>section').removeClass('active');
    $('#content_wrapper>div.content>section').eq($eq).addClass('active');
  
  },700);
 
});

$('#content_wrapper>.close').click(function(){
	$(".about-inner .top-nav").removeClass("active");
  $('nav.main').addClass('inactive');
  $('#content_wrapper>div.content>section').removeClass('active');
  setTimeout(function(){
    $('#content_wrapper>div.clone').removeClass('deactivate');
  },750);
  setTimeout(function(){
    var $eq=$('nav.main>.tab').index($('nav.main>.active'));
    var $active=$('#grid_wrapper>card').eq($eq).find('div');
    $('#content_wrapper>div.clone').animate({
      top:$active.offset().top - $(window).scrollTop() +$active.height()/2,
      left:$active.offset().left- $(window).scrollLeft() +$active.width()/2,
      height:$active.height(),
      width:$active.width()
    },700,'easeOutCubic',function(){
      setTimeout(function(){
      $('#content_wrapper>div.clone').remove();
      $('#grid_wrapper>card>div').removeClass('active');
      });
    });
    $('#content_wrapper').addClass('inactive');
  },500);
});


// Page Redirecting to Corresponding tab from Home Page
if(activeTab!=''){
  $("#"+activeTab).trigger("click");
}


$(document).ready(function() {

  $(window).scroll(function () {
      if($(this).scrollTop() >= 200) {
          $('.to-top').fadeIn(500);
      } else{
          $('.to-top').fadeOut(500);
      }
  });
  
  $(".to-top").click(function (event) {
     event.preventDefault();
     $('html, body').animate({scrollTop : 0}, 800);
     return false;
  });
  });



  $(document).ready(function() {

    $('.counter').each(function () {
    $(this).prop('Counter',0).animate({
    Counter: $(this).text()
    }, {
    duration: 4000,
    easing: 'swing',
    step: function (now) {
    $(this).text(Math.ceil(now));
    }
    });
    });

    });
    
    
//Scroll Bar
const menu = document.querySelector('.top-nav .main');

// Variables to track the mouse position
let isMouseDown = false;
let startX;
let scrollLeft;

// Event listener for mouse down (when you grab the mouse)
menu.addEventListener('mousedown', (e) => {
    isMouseDown = true;
    startX = e.pageX - menu.offsetLeft;  // Get the initial mouse position
    scrollLeft = menu.scrollLeft;  // Get the current scroll position
    menu.style.cursor = 'grabbing';  // Change the cursor to indicate grabbing
});

// Event listener for mouse leave (when mouse leaves the area)
menu.addEventListener('mouseleave', () => {
    isMouseDown = false;
    menu.style.cursor = 'auto';  // Reset the cursor when leaving the div
});

// Event listener for mouse up (when the user releases the mouse)
menu.addEventListener('mouseup', () => {
    isMouseDown = false;
    menu.style.cursor = 'auto';  // Reset the cursor when the mouse is released
});

// Event listener for mouse move (when the mouse is dragged)
menu.addEventListener('mousemove', (e) => {
    if (!isMouseDown) return;  // If mouse is not pressed, do nothing
    e.preventDefault();  // Prevent the default action (text selection, etc.)
    const x = e.pageX - menu.offsetLeft;  // Get the current mouse position
    const walk = (x - startX) * 3;  // Multiply by a factor for speed adjustment (3 is the scroll speed)
    menu.scrollLeft = scrollLeft - walk;  // Set the scroll position based on the drag distance
});