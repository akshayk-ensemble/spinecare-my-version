$(document).ready(function() {
	$("#options").formchecker();
});

function passwordShow(obj){
    if(obj.checked){
        $(".pass-ops").removeClass("d-none");
        $('#inputPassword').attr("disabled", false);
        $('#inputVarifyPassword').attr("disabled", false);
    }else{
        $(".pass-ops").addClass("d-none");
        $('#inputPassword').attr("disabled", true);
        $('#inputVarifyPassword').attr("disabled", true);
    }
}

//Username validation
_e("userid").addEventListener("blur", function(){
    this.value = this.value.trim();
    id = this.getAttribute('data-id');
    if(this.value!=''){
        $("#spinner").addClass("spinner");
        $.get("../ajax/admin/check-uname-exists/", {uname:this.value, id:id}, function(data){
            if(data.status=="ok"){
                _e("msgTxt").innerHTML = data.msg;
                _e("existuname").value = 1;
            }else{
                _e("msgTxt").innerHTML = data.msg;
                _e("existuname").value = ''; 
            }
            $("#spinner").removeClass("spinner");
        });
    }
});

//Password checking
function checkpass(){
    return _e('pass1').value == _e('pass2').value;
}