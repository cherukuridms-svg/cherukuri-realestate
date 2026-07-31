<?php
session_start();
include_once 'includes/inc_connection.php';
$id=$_GET['id'];
$sql="select * from jobs where id='$id'";
$resul=mysql_query($sql);
$rows=mysql_fetch_array($resul);
?>
<?php 
if(trim($_POST['senderName'])!="" && trim($_POST['senderMobile'])!="" && trim($_POST['email'])!="")
{
	//$strTo ="hr@cherukurigroup.com";
	$strTo ="hr@cherukurigroup.com";
	$strSubject = "Applying for a Job";
	$code=$_POST['code'];
	$firstname=$_POST['senderName'];
	$mobile=$_POST['senderMobile'];
	$email=$_POST['email'];
	$address=$_POST['address'];
	$enquiry=$_POST['enquiry'];
	
	//$strMessage = nl2br($_POST["txtDescription"]);
	$strMessage = "<table width='95%' cellpadding='2' cellspacing='2' border='0'>

								<tr>

									<td>Job Code</td>

									<td align='center'><strong>:</strong></td>

									<td>$code</td>										

								</tr>
								
								<tr>
									<td>Applied For </td>
									<td align='center'><strong>:</strong></td>
									<td>$address</td>										
									</tr>
								
								
								
								<tr>

									<td>Name</td>

									<td align='center'><strong>:</strong></td>

									<td>$firstname</td>										

								</tr>
								<tr>

									<td>Mobile</td>

									<td align='center'><strong>:</strong></td>

									<td>$mobile</td>										

								</tr>
								<tr>

									<td>Email</td>

									<td align='center'><strong>:</strong></td>

									<td>$email</td>										

								</tr>
									
									
									<tr>
									<td>Experience </td>
									<td align='center'><strong>:</strong></td>
									<td>$enquiry</td>										
									</tr>
								</table>";
								
								
							//echo $strMessage;
							
							
							
	//*** Uniqid Session ***//
	$strSid = md5(uniqid(time()));

	$strHeader = "";
	$strHeader .= "From: ".$_POST["firstname"]."<".$_POST["email"].">\nReply-To: ".$_POST["email"]."";

	$strHeader .= "MIME-Version: 1.0\n";
	$strHeader .= "Content-Type: multipart/mixed; boundary=\"".$strSid."\"\n\n";
	$strHeader .= "This is a multi-part message in MIME format.\n";

	$strHeader .= "--".$strSid."\n";
	$strHeader .= "Content-type: text/html; charset=utf-8\n";
	$strHeader .= "Content-Transfer-Encoding: 7bit\n\n";
	$strHeader .= $strMessage."\n\n";
	
	//*** Attachment ***//
	for($i=0;$i<count($_FILES["fileAttach"]["name"]);$i++)
	{
		if($_FILES["fileAttach"]["name"][$i] != "")
		{
			$strFilesName = $_FILES["fileAttach"]["name"][$i];
			$strContent = chunk_split(base64_encode(file_get_contents($_FILES["fileAttach"]["tmp_name"][$i]))); 
			$strHeader .= "--".$strSid."\n";
			$strHeader .= "Content-Type: application/octet-stream; name=\"".$strFilesName."\"\n"; 
			$strHeader .= "Content-Transfer-Encoding: base64\n";
			$strHeader .= "Content-Disposition: attachment; filename=\"".$strFilesName."\"\n\n";
			$strHeader .= $strContent."\n\n";
		}
	}
	
	echo $strMessage;
							

	$flgSend = @mail($strTo,$strSubject,null,$strHeader);  // @ = No Show Error //

	if($flgSend)
	{?>
    <script>
    alert("Successfully Applied");
	//window.location = "index.php";
    </script>
	<?php
    }
	else
	{?>
     <script>
		alert("Some Thing Went Wrong!!!!!");
		//window.location = "index.php";
    </script>
<?php
	}
}	
?>





