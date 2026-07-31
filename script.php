<?php

	global $glp_mxval;

?>
<SCRIPT src="ms-ajax.js"type=text/javascript></SCRIPT>
<script type="text/JavaScript">
<!--
function MM_swapImgRestore() { //v3.0

  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;

}
function MM_preloadImages() { //v3.0

  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();

    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)

    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}

}



function MM_findObj(n, d) { //v4.01

  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {

    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}

  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];

  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);

  if(!x && d.getElementById) x=d.getElementById(n); return x;

}



function MM_swapImage() { //v3.0

  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)

   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}

}

//-->

</script>

<SCRIPT LANGUAGE="JavaScript">

<!-- Begin

function popUp(URL) {

day = new Date();

id = day.getTime();

eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=420,height=600,left=10,top=10');");

}
function popUpRecDel(URL) {

day = new Date();

id = day.getTime();

eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=700,height=550,left=10,top=10');");

}

// End -->

</script>

<SCRIPT LANGUAGE="JavaScript">

<!-- Begin

function popUp1(URL) {

day = new Date();

id = day.getTime();

eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=0,resizable=1,width=420,height=250,left=250,top=250');");

}

// End -->

</script>

</script>

<SCRIPT LANGUAGE="JavaScript">

<!-- Begin

function popUp3(URL) {

day = new Date();

id = day.getTime();

eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=0,resizable=1,width=675,height=410,left=100,top=100');");

}

// End -->

</script>

<script language="JavaScript">

function getWindow(url,name,features)

{

 window.open(url,name,features);

}

</script>

<script type="text/javascript">



/***********************************************

* Cool DHTML tooltip script II- © Dynamic Drive DHTML code library (www.dynamicdrive.com)

* This notice MUST stay intact for legal use

* Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code

***********************************************/



var offsetfromcursorX=12 //Customize x offset of tooltip

var offsetfromcursorY=10 //Customize y offset of tooltip



var offsetdivfrompointerX=10 //Customize x offset of tooltip DIV relative to pointer image

var offsetdivfrompointerY=14 //Customize y offset of tooltip DIV relative to pointer image. Tip: Set it to (height_of_pointer_image-1).



document.write('<div id="dhtmltooltip"></div>') //write out tooltip DIV

//document.write('<img id="dhtmlpointer" src="images/arrow3.gif">') //write out pointer image



var ie=document.all

var ns6=document.getElementById && !document.all

var enabletip=false

if (ie||ns6)

var tipobj=document.all? document.all["dhtmltooltip"] : document.getElementById? document.getElementById("dhtmltooltip") : ""



var pointerobj=document.all? document.all["dhtmlpointer"] : document.getElementById? document.getElementById("dhtmlpointer") : ""



function ietruebody(){

return (document.compatMode && document.compatMode!="BackCompat")? document.documentElement : document.body

}



function ddrivetip(thetext, thewidth, thecolor){

if (ns6||ie){

if (typeof thewidth!="undefined") tipobj.style.width=thewidth+"px"

if (typeof thecolor!="undefined" && thecolor!="") tipobj.style.backgroundColor=thecolor

tipobj.innerHTML=thetext

enabletip=true

return false

}

}



function positiontip(e){

if (enabletip){

var nondefaultpos=false

var curX=(ns6)?e.pageX : event.clientX+ietruebody().scrollLeft;

var curY=(ns6)?e.pageY : event.clientY+ietruebody().scrollTop;

//Find out how close the mouse is to the corner of the window

var winwidth=ie&&!window.opera? ietruebody().clientWidth : window.innerWidth-20

var winheight=ie&&!window.opera? ietruebody().clientHeight : window.innerHeight-20



var rightedge=ie&&!window.opera? winwidth-event.clientX-offsetfromcursorX : winwidth-e.clientX-offsetfromcursorX

var bottomedge=ie&&!window.opera? winheight-event.clientY-offsetfromcursorY : winheight-e.clientY-offsetfromcursorY



var leftedge=(offsetfromcursorX<0)? offsetfromcursorX*(-1) : -1000



//if the horizontal distance isn't enough to accomodate the width of the context menu

if (rightedge<tipobj.offsetWidth){

//move the horizontal position of the menu to the left by it's width

tipobj.style.left=curX-tipobj.offsetWidth+"px"

nondefaultpos=true

}

else if (curX<leftedge)

tipobj.style.left="5px"

else{

//position the horizontal position of the menu where the mouse is positioned

tipobj.style.left=curX+offsetfromcursorX-offsetdivfrompointerX+"px"

pointerobj.style.left=curX+offsetfromcursorX+"px"

}



//same concept with the vertical position

if (bottomedge<tipobj.offsetHeight){

tipobj.style.top=curY-tipobj.offsetHeight-offsetfromcursorY+"px"

nondefaultpos=true

}

else{

tipobj.style.top=curY+offsetfromcursorY+offsetdivfrompointerY+"px"

pointerobj.style.top=curY+offsetfromcursorY+"px"

}

tipobj.style.visibility="visible"

if (!nondefaultpos)

pointerobj.style.visibility="visible"

else

pointerobj.style.visibility="hidden"

}

}



function hideddrivetip(){

if (ns6||ie){

enabletip=false

tipobj.style.visibility="hidden"

pointerobj.style.visibility="hidden"

tipobj.style.left="-1000px"

tipobj.style.backgroundColor=''

tipobj.style.width=''

}

}



document.onmousemove=positiontip



/*****Added by Satya for displaying banner image **************/



<?php

	$sqrylndpg_dtl = "select 

							 lndpgm_id,lndpgm_name,lndpgm_simgnm,

							 lndpgm_pos,lndpgm_lnk								  

					  from 

							  lndpg_mst

					  where 

						      lndpgm_sts = 'a'

					  order by

			                 lndpgm_pos,lndpgm_prty";			

											

	$srslndpg_dtl = mysql_query($sqrylndpg_dtl);

	$cntlndpgrec  = mysql_num_rows($srslndpg_dtl);

	

	if($cntlndpgrec > 0)

	{

		  $fd1 = 0;

		  $cnt = 0;

		  $fd2 = 2;

		  $cnt_flg = 0;

		  $fldnm = "landingphotos/";

		  $cntr_fd_init = "";		  

		  $disp_lndpg_cntrcnts = "";

		  $disp_lndpg_rghtcnts = "";

		  

		  //SET IMAGE PATHS. Extend or contract array as needed

		  while($srowlndpg_dtl = mysql_fetch_assoc($srslndpg_dtl))

		  {

				$altnm		   = $srowlndpg_dtl['lndpgm_name'];

				$lnknm		   = $srowlndpg_dtl['lndpgm_lnk'];							

				$imgnm	  	   = $srowlndpg_dtl['lndpgm_simgnm'];

				$imgpth	  	   = $fldnm.$imgnm; // Cerntre and Right image

				

				

				if(($srowlndpg_dtl['lndpgm_pos'] == 'c'))

			    {

					if(($imgnm != "") && file_exists($imgpth))

					{

						//plain image syntax

						if($fd1 == 0)

						{

							$cntr_fd_init = "var fadeimages1=new Array();";												

						}																				

						if($lnknm != "")

						{							

							$disp_lndpg_cntrcnts .= "fadeimages1[$fd1] = [\"$imgpth\", \"$lnknm\", \"\"];"; 

        				}

        				else

						{

 							$disp_lndpg_cntrcnts .= "fadeimages1[$fd1] = [\"$imgpth\", \"#\", \"\"];"; 

						}

						$fd1++; 

					}

				}

    			elseif($srowlndpg_dtl['lndpgm_pos'] == 'r')

				{

					if(($imgnm != "") && file_exists($imgpth))

					{														

						if($lnknm != "")

						{

							//SET IMAGE PATHS. Extend or contract array as needed

							//plain image syntax

						$disp_lndpg_rghtcnts .= "fadeimages".$fd2."[".$cnt."]= [\"$imgpth\", \"$lnknm\", \"\"];"; 

						}

						else

						{

							$disp_lndpg_rghtcnts .= "fadeimages".$fd2."[".$cnt."]= [\"$imgpth\",\"#\", \"\"];";

						}

						$fd2++;

						if($fd2 > 6)

						{ 

						  $fd2 = 2;

						  $cnt++;

						  $cnt_flg = 1;// Flg set for max record

						} 

					}

				} // End of else if				

			} // End of while loop

			$glp_mxval = 0;

			if($cnt_flg == 1)

			{

				$glp_mxval = 6;

			}

			else

			{

				$glp_mxval = $fd2;

			}

			for($inc= 2;$inc <= $glp_mxval;$inc++)

			{

				$cntr_fd_init .= "var fadeimages$inc=new Array();";

			}			

			echo $cntr_fd_init;

			echo $disp_lndpg_cntrcnts;

			echo $disp_lndpg_rghtcnts;

		}

	?>	

		var fadeimages=new Array()

		//SET IMAGE PATHS. Extend or contract array as needed

	<?php

		include_once 'includes/inc_connection.php';

		//$sqrybnr_mst = "select bnrm_imgnm,bnrm_lnk

			//			from bnr_mst

//						where bnrm_sts='a'

	//					order by bnrm_prty";

	//	$srsbnr_mst  = @mysql_query($sqrybnr_mst);

	//	$cntbnrrec	 = @mysql_num_rows($srsbnr_mst);

	//	if($cntbnrrec > 0)

	//	{

		//	$i = 0;

		//	while($rowsbnr_mst = mysql_fetch_assoc($srsbnr_mst))

		//	{

	?>

			//	fadeimages[<?php //echo $i;?>]=["bnrimages/<?php //echo $rowsbnr_mst['bnrm_imgnm']?>", "<?php 

			//	echo $rowsbnr_mst['bnrm_lnk']?>", "_blank"]

	<?php

			//	$i = $i+1;

			//}

	//	}

	//	else

	//	{

	?>

	//		fadeimages[0]=["images/adsbanner.gif", "#", ""]

	<?php

	//	}

	?>

 

var fadebgcolor=""



////NO need to edit beyond here/////////////img49d19f2a27863.jpg

 

var fadearray=new Array() //array to cache fadeshow instances

var fadeclear=new Array() //array to cache corresponding clearinterval pointers

 

var dom=(document.getElementById) //modern dom browsers

var iebrowser=document.all

 

function fadeshow(theimages, fadewidth, fadeheight, borderwidth, delay, pause, displayorder){



this.pausecheck=pause

this.mouseovercheck=0

this.delay=delay

this.degree=10 //initial opacity degree (10%)

this.curimageindex=0

this.nextimageindex=1

fadearray[fadearray.length]=this

this.slideshowid=fadearray.length-1

this.canvasbase="canvas"+this.slideshowid

this.curcanvas=this.canvasbase+"_0"

if (typeof displayorder!="undefined")

theimages.sort(function() {return 0.5 - Math.random();}) //thanks to Mike (aka Mwinter) :)

this.theimages=theimages

this.imageborder=parseInt(borderwidth)

this.postimages=new Array() //preload images

for (p=0;p<theimages.length;p++){

this.postimages[p]=new Image()

this.postimages[p].src=theimages[p][0]

}

 

var fadewidth=fadewidth+this.imageborder*2

var fadeheight=fadeheight+this.imageborder*2

 

if (iebrowser&&dom||dom) //if IE5+ or modern browsers (ie: Firefox)

document.write('<div id="master'+this.slideshowid+'" style="position:relative;width:'+fadewidth+'px;height:'+fadeheight+'px;overflow:hidden;"><div id="'+this.canvasbase+'_0" style="position:absolute;width:'+fadewidth+'px;height:'+fadeheight+'px;top:0;left:0;filter:progid:DXImageTransform.Microsoft.alpha(opacity=10);opacity:0.1;-moz-opacity:0.1;-khtml-opacity:0.1;background-color:'+fadebgcolor+'"></div><div id="'+this.canvasbase+'_1" style="position:absolute;width:'+fadewidth+'px;height:'+fadeheight+'px;top:0;left:0;filter:progid:DXImageTransform.Microsoft.alpha(opacity=10);opacity:0.1;-moz-opacity:0.1;-khtml-opacity:0.1;background-color:'+fadebgcolor+'"></div></div>')

else

document.write('<div><img name="defaultslide'+this.slideshowid+'" src="'+this.postimages[0].src+'"></div>')

 

if (iebrowser&&dom||dom) //if IE5+ or modern browsers such as Firefox

this.startit()

else{

this.curimageindex++



setInterval("fadearray["+this.slideshowid+"].rotateimage()", this.delay)

}

}



function fadepic(obj){

if (obj.degree<100){

obj.degree+=10

if (obj.tempobj.filters&&obj.tempobj.filters[0]){

if (typeof obj.tempobj.filters[0].opacity=="number") //if IE6+

obj.tempobj.filters[0].opacity=obj.degree

else //else if IE5.5-

obj.tempobj.style.filter="alpha(opacity="+obj.degree+")"

}

else if (obj.tempobj.style.MozOpacity)

obj.tempobj.style.MozOpacity=obj.degree/101

else if (obj.tempobj.style.KhtmlOpacity)

obj.tempobj.style.KhtmlOpacity=obj.degree/100

else if (obj.tempobj.style.opacity&&!obj.tempobj.filters)

obj.tempobj.style.opacity=obj.degree/101

}

else{

clearInterval(fadeclear[obj.slideshowid])

obj.nextcanvas=(obj.curcanvas==obj.canvasbase+"_0")? obj.canvasbase+"_0" : obj.canvasbase+"_1"

obj.tempobj=iebrowser? iebrowser[obj.nextcanvas] : document.getElementById(obj.nextcanvas)

obj.populateslide(obj.tempobj, obj.nextimageindex)

obj.nextimageindex=(obj.nextimageindex<obj.postimages.length-1)? obj.nextimageindex+1 : 0

setTimeout("fadearray["+obj.slideshowid+"].rotateimage()", obj.delay)

}

}

 

fadeshow.prototype.populateslide=function(picobj, picindex){

var slideHTML=""

if (this.theimages[picindex][1]!="") //if associated link exists for image

slideHTML='<a href="'+this.theimages[picindex][1]+'" target="'+this.theimages[picindex][2]+'">'

slideHTML+='<img src="'+this.postimages[picindex].src+'" border="'+this.imageborder+'px">'

if (this.theimages[picindex][1]!="") //if associated link exists for image

slideHTML+='</a>'

picobj.innerHTML=slideHTML

}

 

 

fadeshow.prototype.rotateimage=function(){

if (this.pausecheck==1) //if pause onMouseover enabled, cache object

var cacheobj=this

if (this.mouseovercheck==1)

setTimeout(function(){cacheobj.rotateimage()}, 100)

else if (iebrowser&&dom||dom){

this.resetit()

var crossobj=this.tempobj=iebrowser? iebrowser[this.curcanvas] : document.getElementById(this.curcanvas)

crossobj.style.zIndex++

fadeclear[this.slideshowid]=setInterval("fadepic(fadearray["+this.slideshowid+"])",50)

this.curcanvas=(this.curcanvas==this.canvasbase+"_0")? this.canvasbase+"_1" : this.canvasbase+"_0"

}

else{

var ns4imgobj=document.images['defaultslide'+this.slideshowid]

ns4imgobj.src=this.postimages[this.curimageindex].src

}

this.curimageindex=(this.curimageindex<this.postimages.length-1)? this.curimageindex+1 : 0



}

 

fadeshow.prototype.resetit=function(){

this.degree=10

var crossobj=iebrowser? iebrowser[this.curcanvas] : document.getElementById(this.curcanvas)

if (crossobj.filters&&crossobj.filters[0]){

if (typeof crossobj.filters[0].opacity=="number") //if IE6+

crossobj.filters(0).opacity=this.degree

else //else if IE5.5-

crossobj.style.filter="alpha(opacity="+this.degree+")"

}

else if (crossobj.style.MozOpacity)

crossobj.style.MozOpacity=this.degree/101

else if (crossobj.style.KhtmlOpacity)

crossobj.style.KhtmlOpacity=this.degree/100

else if (crossobj.style.opacity&&!crossobj.filters)

crossobj.style.opacity=this.degree/101

}

 

 

fadeshow.prototype.startit=function(){

var crossobj=iebrowser? iebrowser[this.curcanvas] : document.getElementById(this.curcanvas)

this.populateslide(crossobj, this.curimageindex)

if (this.pausecheck==1){ //IF SLIDESHOW SHOULD PAUSE ONMOUSEOVER

var cacheobj=this

var crossobjcontainer=iebrowser? iebrowser["master"+this.slideshowid] : document.getElementById("master"+this.slideshowid)

crossobjcontainer.onmouseover=function(){cacheobj.mouseovercheck=1}

crossobjcontainer.onmouseout=function(){cacheobj.mouseovercheck=0}

}

this.rotateimage()

}

function echeck(str) 

	{

		var at  = "@"

		var dot = "."

		var lat = str.indexOf(at)

		var lstr = str.length

		var ldot = str.indexOf(dot)

			

		if (str.indexOf(at) == -1 || str.indexOf(at)==0 || str.indexOf(at)==lstr){			

		   alert("Invalid email address")

		   return false

		}

	

		if (str.indexOf(dot) == -1 || str.indexOf(dot)==0 || str.indexOf(dot)==lstr){

		   	alert(str.indexOf(dot));

			alert("Invalid email address")

			return false

		}

	

		 if (str.indexOf(at,(lat+1))!=-1){

			alert("Invalid email address")

			return false

		 }

	

		 if (str.substring(lat-1,lat)==dot || str.substring(lat+1,lat+2)==dot){

			alert("Invalid email address")

			return false

		 }

	

		 if (str.indexOf(dot,(lat+2))==-1){

			alert("Invalid email address")

			return false

		 }

		

		 if (str.indexOf(" ")!=-1){

			alert("Invalid email address")

			return false

		 }	

		 return true					

	}

</script>

<script language="javascript">

<!--Hide from Non-Javascript enabled / capable Browsers.

function ValidateQuickFeedbackForm()

{

if (document.frmQuickFeedback.wish.value == "")

{

alert("Please enter your Feedback on ShopaMagic Services")

document.frmQuickFeedback.wish.focus()

return false

}

return true

}

//-->

</script>
<SCRIPT LANGUAGE="JavaScript">
/*
    var message="ShopaMagic.";

document.oncontextmenu=new Function("alert(message);return false")

function right(e) {

if (navigator.appName == 'Netscape' &&
(e.which == 3 || e.which == 2)){

return false;
    }
else if (navigator.appName == 'Microsoft Internet Explorer' &&
(event.button == 2 || event.button == 3)) {

alert(message);
return false;
}
return true;
}

document.onmousedown=right;
document.onmouseup=right;
if (document.layers) window.captureEvents(Event.MOUSEDOWN);
if (document.layers) window.captureEvents(Event.MOUSEUP);
window.onmousedown=right;
window.onmouseup=right;*/
</SCRIPT>