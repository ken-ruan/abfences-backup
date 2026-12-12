<!-- time start-->
setInterval("time.innerHTML=new Date().toLocaleString()",1000);

Date.prototype.format = function (fmt) {
            var o = {
                "y+": this.getFullYear, //�?
                "M+": this.getMonth() + 1, //月份
                "d+": this.getDate(), //�?
                "h+": this.getHours(), //小时
                "m+": this.getMinutes(), //�?
                "s+": this.getSeconds() //�?
            };
            if (/(y+)/.test(fmt)) fmt = fmt.replace(RegExp.$1, (this.getFullYear() + "").substr(4 - RegExp.$1.length));
            for (var k in o)
                if (new RegExp("(" + k + ")").test(fmt)) fmt = fmt.replace(RegExp.$1, (RegExp.$1.length == 1) ? (o[k]) : (("00" + o[k]).substr(("" + o[k]).length)));
            return fmt;
        }
        setInterval("document.getElementById('time').innerHTML = (new Date()).format('yyyy-MM-dd hh:mm:ss');", 1000);

<!-- time end-->

<!-- middle start-->

var curIndexmiddle=0;
var timeIntervalmiddle=3000;
var arrmiddle=new Array();
arrmiddle[0]="images/pvc-coated-mesh-fence.png";
<!-- arrmiddle[7]="images/pipe-fence.png";-->
arrmiddle[4]="images/pipe-fence-333.png";
arrmiddle[5]="images/a2.jpg";
arrmiddle[2]="images/barbed wire.png";
arrmiddle[3]="images/YC5gDmLBT5SzI9A1_gErPA.jpg";
<!-- arrmiddle[6]="images/pipe-fence-33.png";-->
arrmiddle[1]="images/pvc-coated-mesh-fence-33.png";

setInterval(changeImgmiddle,timeIntervalmiddle);
function changeImgmiddle()
{  
    var obj=document.getElementById("middle");

    if (curIndexmiddle==arrmiddle.length-1) 
    {
        curIndexmiddle=0;
    }
    else
    {
        curIndexmiddle+=1;
    }
    obj.src=arrmiddle[curIndexmiddle];
	
}
<!-- middle end-->
/*
<!-- 图片切换 start-->
window.onload = function (){
var oImg = document.getElementById("middle");
var aBtn = document.getElementsByTagName('input');
 
var arrImg = ['images/pvc-coated-mesh-fence.png','images/a2.jpg','images/pvc-coated-mesh-fence-33.png'];
var num = 0; //用于图片切换时的数组下标
 
aBtn[0].onclick = function (){ //上一张
num --;
if ( num < 0 ){
num = arrImg.length - 1;
}
oImg.src = arrImg[num];
}
aBtn[1].onclick = function (){ //下一张
num ++;
if ( num === arrImg.length ){
num = 0;
}
oImg.src = arrImg[num];
}
 
}*/
<!-- 图片切换 end-->

<!-- showall div change start-->
function setTab(name,cursel,n){
 for(i=1;i<=n;i++){
  var menu=document.getElementById(name+i);
  var con=document.getElementById("con_"+name+"_"+i);
  menu.className=i==cursel?"hover":"";
  con.style.display=i==cursel?"block":"none";
 }
}<!-- showall div change end-->

<!-- welded  start-->
var curIndexweld=0;
var timeIntervalweld=1000;
var arrweld=new Array();
arrweld[0]="images/pvc coated welded mesh.jpg";
arrweld[1]="images/galv welded mesh.jpg";
arrweld[2]="images/Gabion-Box-Cages-Welded-Wire-Mesh.jpg";

setInterval(changeImgweld,timeIntervalweld);
function changeImgweld()
{  
    var obj=document.getElementById("welded");

    if (curIndexweld==arrweld.length-1) 
    {
        curIndexweld=0;
    }
    else
    {
        curIndexweld+=1;
    }
    obj.src=arrweld[curIndexweld];
	
}
<!-- welded end-->
	
	// JavaScript to make the navbar sticky after scrolling past it,网上搜"网页滚动鼠标固定导航"，找了很多代码试都没成，后来想屏蔽csdn网站，搜"网页滚动鼠标固定导航-csdn"，没想到百度首页第一行直接AI生成代码，试了可以，且更简单。
window.onscroll = function() {
  var row3 = document.querySelector('#row3');
  if (window.pageYOffset > 80) {
    row3.style.top = '0';
  } else {
    row3.style.top = '5.285em';
  }
};
//第二行括号范本是class '.row3', 但我代码是对象不想改代码，所以尝试用#也行；第三行的80必须是数字不能加后缀px或者em；最后一行也可以 navbar.style.top = '80px';问题：上传到服务器还是不能下拉固定，但下载后又可以。
 
/*<!--在HTML中，确认表单输入是否已填写通常通过前端JavaScript进行验证。以下是一个简单的示例，使用JavaScript检查输入字段是否为空：-->
function validateForm() {
    var x = document.forms["myForm"]["fname"].value;
    if (x == "") {
        alert("Name must be filled out");
        return false;
    }
}*/
