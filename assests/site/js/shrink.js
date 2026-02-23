window.onscroll = function() {scrollFunction()};
function scrollFunction() {
if (document.body.scrollTop > 50 || document.documentElement.scrollTop > 50) {
document.getElementById("header").style.backgroundColor = "#ffffff";
document.getElementById("header").style.top = "0px";
document.getElementById("logo").style.width = "100px";

} else {
document.getElementById("header").style.backgroundColor = "transparent";
document.getElementById("header").style.top = "auto";
document.getElementById("logo").style.width = "200px";

}
}

