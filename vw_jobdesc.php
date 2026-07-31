<?php
	include 'includes/inc_connection.php';
	$id			    = $_REQUEST['id'];
	$sqryntcbrd_dtl = "select * from jobs where id = '$id'";
	$srsntcbrd_dtl  = mysql_query($sqryntcbrd_dtl);
	$srowntcbrd_dtl = mysql_fetch_assoc($srsntcbrd_dtl);
?>
<HTML>
<HEAD>
<TITLE>Welcome To Cherukuri Group -  Job Description</TITLE>
<link href="css/cherukurigroups.css" rel="stylesheet" type="text/css" />
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"><style type="text/css">
<!--
body {
	background-color: #EAEAEA;
}
-->
</style></HEAD>
	<BODY>
		<table width="89%" border="0" align="center" cellpadding="6" cellspacing="0"  style="font-family:arial; font-size:12px">
			  <tr> 
				  <td height="10"></td>
			  </tr>
			  <tr>
				  <td height="17" width="650" bgcolor="#00CCFF" style=" border-radius:5px; padding:5px;">
					      <span style="color:#fff;font-size:14px;">
                          <strong style="color:#fff;">Job Title :- </strong> <b> <?php echo $srowntcbrd_dtl['title'];?></b></span></td>
		  </tr>  			  
			  <tr> 
				  <td height="300" align="left" valign="top" bgcolor="#FFFFFF" style="line-height:22px;">
					 <?php echo stripslashes(htmlspecialchars_decode($srowntcbrd_dtl['comments']));?> </td>
				   
		  </tr>
			  <tr>
				  <td align="center" valign="middle" bgcolor="#FFFFFF" >
					  <form>
						  <input type="button" value="Close" class="btns" onClick="javascript:window.close();">
					  </form>
			    </td>
			  </tr>
			  <tr> 
				<td class="table"></td>
			  </tr>
	</table>
		 <script type="text/javascript" charset="utf-8">
asljQuery(function(){asljQuery(document).ready(function(){
	if (!window.sexylightboxEnabled) {
		SexyLightbox.initialize({"path":"images/img_folder","name":"SLB","zIndex":65555,"color":"black","find":"sexylightbox","imagesdir":"http://demo.artetics.com/plugins/content/artsexylightbox/images","background":"bgSexy.png","backgroundIE":"bgSexy.gif","closeButton":"SexyClose.png","showDuration":200,"showEffect":"linear","closeDuration":400,"closeEffect":"linear","moveDuration":800,"resizeDuration":800,"moveEffect":"easeOutBack","resizeEffect":"easeOutBack","previewWidth":100,"previewHeight":100,"reflHeight":56,"reflGap":2,"yRadius":40,"xPos":285,"yPos":120,"titleBox":".cloud_carousel_title"});} if (!window.sexylightboxEnabled) {window.sexylightboxEnabled = true;}})});</script>          
	</BODY>
</HTML>