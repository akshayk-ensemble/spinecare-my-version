// Video Popup ----- Start 
$('#videoModal').on('shown.bs.modal', function(event){
    video = event.relatedTarget.dataset.video;
    title = event.relatedTarget.dataset.title;
    cat   = event.relatedTarget.dataset.cat;
    if(video!='' && title!='' && cat!=''){
        $('#videoModalLabel').html(title);
        if(cat == 'youtube'){
            $('#videoDiv').html('<iframe src="'+video+'" title="'+title+'" allowfullscreen></iframe>');
        }else{
            $('#videoDiv').html('<video controls autoplay><source src="'+asseturl+'images/videos/'+video+'" type="video/mp4">Your browser does not support the video tag.</video>');
        }
    }
});


var videoModal = document.getElementById('videoModal');
// Video Player Close when Modal Close
videoModal.addEventListener('hide.bs.modal', function () {
    var video = videoModal.querySelector('video');
    video.pause();
    video.currentTime = 0;
});

// Youtube Player Close when Modal Close
videoModal.addEventListener('hide.bs.modal', function () {
    $('#videoDiv').html('');
    modal.style.display = "none";
});

// Video Popup ----- End 