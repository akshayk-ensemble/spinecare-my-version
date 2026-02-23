$(document).ready(function() {
	$('#pwdSettings').formchecker();
	$('#unmeSettings').formchecker();
});
function checkCfmPass(obj){
	return _e("password").value==obj.value;
}
function checkCfmUnme(obj){
	return _e("uname").value==obj.value;
}