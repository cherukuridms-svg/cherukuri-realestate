<?php
$to = "hr@cherukurigroup.com";
$subject= "Applying for a Job";
$todayis = date("l, F j, Y, g:i a") ;
if(trim($_POST['firstname'])!="" && trim($_POST['mobile'])!="" && trim($_POST['email'])!="" )
{
$code=$_POST['code'];
$firstname=$_POST['firstname'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$address=$_POST['address'];
$enquiry=$_POST['enquiry'];


//$dater=date('Y-m-d');
$message="<table width='100%' border='1' align='center' cellpadding='5' cellspacing='0' class='innercontent' style='border:#EEEEEE  solid 1px;'>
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
                  <td width='315'>&nbsp;Name</td>
				  <td width='14'>:</td>
                  <td width='445' height='25'>$firstname</td>
               </tr>
               
             
                <tr>
                  <td>&nbsp;Mobile No</td>
				  <td>:</td>
                  <td height='25'>$mobile</td>
                </tr>
                
				<tr>
                  <td>&nbsp;Email Id </td>
				  <td>:</td>
                  <td height='25'>$email</td>
                </tr>
				<tr>
									<td>Experience </td>
									<td align='center'><strong>:</strong></td>
									<td>$enquiry</td>										
									</tr>					
                
              </table>";
			  
echo $message;



  $mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
 // $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";	
         $headers = "From: $email\r\n" .
         "MIME-Version: 1.0\r\n" .
            "Content-Type: multipart/mixed;\r\n" .
            " boundary=\"{$mime_boundary}\"";
         $message = "This is a multi-part message in MIME format.\n\n" .
            "--{$mime_boundary}\n" .
            "Content-Type: text/html; charset=\"iso-8859-1\"\n" .
            "Content-Transfer-Encoding: 7bit\n\n" .
         $message . "\n\n";
		 
         foreach($_FILES as $userfile)
         {
            $tmp_name = $userfile['tmp_name'];
            $type = $userfile['type'];
            $name = $userfile['name'];
            $size = $userfile['size'];
            if (file_exists($tmp_name))
            {
               if(is_uploaded_file($tmp_name))
               {
                  $file = fopen($tmp_name,'rb');
                  $data = fread($file,filesize($tmp_name));
                  fclose($file);
                  $data = chunk_split(base64_encode($data));
               }
               $message .= "--{$mime_boundary}\n" .
                  "Content-Type: {$type};\n" .
                  " name=\"{$name}\"\n" .
                  "Content-Disposition: attachment;\n" .
				  " filename=\"{$fileatt_name}\"\n" .
                  "Content-Transfer-Encoding: base64\n\n" .
               $data . "\n\n";
            }
         }
         $message.="--{$mime_boundary}--\n";
if (mail($to, $subject, $message, $headers)){
   	?>
			
			<script language="javascript">
			alert("Successfully Applied;");
			window.location="index.php";
			</script>
			<?php }
else
   {
   	?>
			
			<script language="javascript">
			alert("Mail Function Eroor Raised");
			window.location="careers.php";
			</script>
			<?php }
   
   }
?>