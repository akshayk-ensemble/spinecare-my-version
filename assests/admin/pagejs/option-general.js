$(document).ready(function() {
	$("#maintCheckBox").change(function() {
        $("#maintTextBox").val(this.checked?1:0);
    });
});