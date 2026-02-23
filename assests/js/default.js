// default library

var a, b, c, d, e, f, g, h, i, j;

function _e(id){var el = document.getElementById(id); el = el==undefined?document.createElement("span"):el; return el; };

function _cl(id, classid){ return classid==undefined?document.getElementsByClassName(id):document.getElementById(id).getElementsByClassName(classid); };

function isMail(id){return (/^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i).test(id);};

function getnum(num){ num = Number(num.toString().trim()); return !isNaN(num)?num:0;};

function formatNum(num){ num = Number(num).toFixed(2); num = num.toString().replace(/\.00$/g, ""); return num;}

function money(nStr) { nStr = formatNum(getnum(nStr)); nStr += ''; var x = nStr.split('.'), x1 = x[0], x2 = x.length > 1 ? '.' + x[1] : '', rgx = /(\d+)(\d{3})/; while (rgx.test(x1)) { x1 = x1.replace(rgx, '$1' + ',' + '$2');} return x1 + x2;}

Element.prototype.switchClass = function(cl, add){add = add==undefined?true:add; this.className = (add?this.className+(!new RegExp(cl).test(this.className)?" "+cl:""):this.className.replace(new RegExp("(\ *)"+cl, "g"), "")).trim(); return this;};

Element.prototype.getClass = function(cl){var el = this.getElementsByClassName(cl); return el[0]!=undefined?el[0]:document.createElement("span");};

Element.prototype.parent = function (className){var obj = this; found = false; while(obj!=null && !found){ obj = obj.parentNode; found = obj!=null && new RegExp(className).test(obj.className);} return obj!=null?obj:document.createElement("span");};

Element.prototype.addClass = function(name){if(!new RegExp(name, "gi").test(this.className)){this.className = this.className+" "+name;}return this;};

Element.prototype.removeClass = function(name){this.className = this.className.replace(new RegExp(name, "gi"), '').replace(/ {2,}/g, ' ').replace(/^ | $/gi, ''); return this;};

function makeString(t,n,e){var o="",r="";for(n=void 0==n?10:n,t=void 0==t?"uln":t,o+=void 0!=e?e:"",o+=/u/.test(t)?"ABCDEFGHIJKLMNOPQRSTUVWXYZ":"",o+=/l/.test(t)?"abcdefgijklmnopqrstuvwxyz":"",o+=/n/.test(t)?"0123456789":"",o+=/s/.test(t)?"`~!@#$%^&*()_+-={}|][:;\"'<>,./?":"";r.length<n;)r+=o.charAt(Math.floor(Math.random()*o.length));return r};

function dollar(amount){amount = Number(amount); amount = (!isNaN(amount)?amount:0).toFixed(2); return amount.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,").replace(/\.00$/gi, '');}

Element.prototype.d = function(name){return this.getAttribute("data-"+name);};



$(document).ready(function(e) {

    $(".confirm").click(function(e) {

        return confirm(this.dataset.message!=undefined?this.dataset.message:"Are you sure ?");

    });

    $('[data-toggle="tooltip"]').tooltip();


});

