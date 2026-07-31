<?php
session_start();
include_once 'includes/inc_connection.php';
$id=$_GET['id'];
$sql="select * from jobs where id='$id'";
$resul=mysql_query($sql);
$rows=mysql_fetch_array($resul);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Welcome to Cherukuri Groups - Apply Job</title>
<link href="css/cherukurigroups.css" rel="stylesheet" type="text/css" />
<style>

#content {
  margin: 0 auto;
  display: block;
  font-size: 12px;
}

#content h2 {
  line-height: 1.5em;
}


/* Add curved borders to various elements */

#contactForm, .statusMessage, input[type="submit"], input[type="reset"] {
  -moz-border-radius: 10px;
  -webkit-border-radius: 10px;  
  border-radius: 10px;
}


/* Style for the contact form and status messages */

#contactForm, .statusMessage {
  color: #666;
  background-color: #8bacef;
  background: -webkit-gradient( linear, left bottom, left top, color-stop(0,#dfe1e5), color-stop(1, #ebedf2) );
  background: -moz-linear-gradient( center bottom, #dfe1e5 0%, #ebedf2 100% );  
  border: 1px solid #aaa;
  -moz-box-shadow: 0 0 1em rgba(0, 0, 0, .5);
  -webkit-box-shadow: 0 0 1em rgba(0, 0, 0, .5);
  box-shadow: 0 0 1em rgba(0, 0, 0, .5);
  opacity: .95;
}


/* The form dimensions */

#contactForm {
  width: 30em;
  height: 28em;
  padding: 0 1.5em 1.5em 1.5em;
  margin: 0 auto;
}


/* Position the form in the middle of the window (if JavaScript is enabled) */

#contactForm.positioned {
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  margin-top: auto;
  margin-bottom: auto;
}


/* Dimensions and position of the status messages */

.statusMessage {
  display: none;
  margin: auto;
  width: 30em;
  height: 2em;
  padding: 1.5em;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
}

.statusMessage p {
  text-align: center;
  margin: 0;
  padding: 0;
}


/* The header at the top of the form */

#contactForm h2 {
  font-size: 2em;
  font-style: italic;
  letter-spacing: .05em;
  margin: 0 0 1em -.75em;
  padding: 1em;
  width: 19.5em;  
  color: #aeb6aa;
  background: #dfe0e5 url('images/stamp.jpg') no-repeat 15em -3em; /* http://morguefile.com/archive/display/606433 */
  border-bottom: 1px solid #aaa;
  -moz-border-radius: 10px 10px 0 0;
  -webkit-border-radius: 10px 10px 0 0;  
  border-radius: 10px 10px 0 0;
}


/* Give form elements consistent margin, padding and line height */

#contactForm ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

#contactForm ul li {
  margin: .9em 0 0 0;
  padding: 0;
}

#contactForm input, #contactForm label {
  line-height: 1em;
}


/* The field labels */

label {
  display: block;
  float: left;
  clear: left;
  text-align: right;
  width: 20%;
  padding: .4em 0 0 0;
  margin: .15em .5em 0 0;
  font-weight: bold;
}


/* The fields */

input, textarea {
  display: block;
  margin: 0;
  padding: .4em;
  width: 67%;
  font-family: "Georgia", serif;
  font-size: 1em;
  border: 1px solid #aaa;
  -moz-border-radius: 5px;
  -webkit-border-radius: 5px;    
  border-radius: 5px;
  -moz-box-shadow: rgba(0,0,0,.2) 0 1px 4px inset;
  -webkit-box-shadow: rgba(0,0,0,.2) 0 1px 4px inset;
  box-shadow: rgba(0,0,0,.2) 0 1px 4px inset;
  background: #fff;
}

textarea {
  resize: none;
}


/* Place a border around focused fields, and hide the inner shadow */

#contactForm *:focus {
  border: 1px solid #66f;
  outline: none;
  box-shadow: none;
  -moz-box-shadow: none;
  -webkit-box-shadow: none;
}


/* Display correctly filled-in fields with a green background */

input:valid, textarea:valid {
  background: #dfd;
}


/* The Send and Cancel buttons */

input[type="submit"], input[type="reset"] {
  float: right;
  margin: 2em 1em 0 1em;
  width: 10em;
  padding: .5em;
  border: 1px solid #666;
  -moz-border-radius: 10px;
  -webkit-border-radius: 10px;  
  border-radius: 10px;
 
  box-shadow: 0 0 .5em rgba(0, 0, 0, .8);
  color: #000;
  background: #d81b22;
  font-size: 1em;
  line-height: 1em;
  font-weight: bold;
  opacity: .7;
  -webkit-appearance: none;
  -moz-transition: opacity .5s;
  -webkit-transition: opacity .5s;
  -o-transition: opacity .5s;
  transition: opacity .5s;
}

input[type="submit"]:hover,
input[type="submit"]:active,
input[type="reset"]:hover,
input[type="reset"]:active {
  cursor: pointer;
  opacity: 1;
}

input[type="submit"]:active, input[type="reset"]:active {
  color: #333;
  background: #eee;
  -moz-box-shadow: 0 0 .5em rgba(0, 0, 0, .8) inset;
  -webkit-box-shadow: 0 0 .5em rgba(0, 0, 0, .8) inset;
  box-shadow: 0 0 .5em rgba(0, 0, 0, .8) inset;
}

input[type="reset"] {
  background: #f33;
}


/* Header/footer boxes */

.wideBox {
  clear: both;
  text-align: center;
  margin: 70px;
  padding: 10px;
  background: #ebedf2;
  border: 1px solid #333;
}

.wideBox h1 {
  font-weight: bold;
  margin: 20px;
  color: #666;
  font-size: 1.5em;
}

</style>
</head>

<body>
<?php include_once("header.php"); ?>

<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" style="background-color:#0177bf;">
  <tr>
    <td align="center" class="inner_banner"><img src="images/inner_aboutus1.png" alt="img" /></td>
  </tr>
</table>
<table width="963" border="0" align="center" cellpadding="0" cellspacing="0" class="content_text">
  <tr>
    <td width="833" valign="top" style="text-align:justify; line-height:22px;">
<!--<h1 class="main_heading">About Us</h1>-->
<table width="900" border="0" cellspacing="0" cellpadding="0">
     
     <tr>
        <td width="960" height="250" align="left" valign="top">
        
<h1 class="main_heading" align="center"><span style="color:#000000;">Applying For</span>&nbsp;<?php echo $rows['title'] ?></h1>
<br/>
<form id="contactForm" name="contactForm" action="process.php" method="post" enctype="multipart/form-data">

<br>


  <ul>

    <li>
      <label for="senderName">Job Code</label>
      <input type="text" name="code" id="code" value="<?php echo $rows['available'] ?>" maxlength="40" readonly="readonly" />
    </li>
        <li>
      <label for="address" style="padding-top: .5em;">Applied For</label>
       <input type="address" value="<?php echo $rows['title'] ?>" name="address" id="address" placeholder="Please Enter Applying For" required="required" maxlength="100" />
      
    </li>
    
    <li>
      <label for="senderName">Name</label>
      <input type="text" name="firstname" id="firstname" placeholder="Please type your name" required="required" maxlength="40" />
    </li>

    <li>
      <label for="senderMobile">Mobile</label>
	<input type='tel' pattern="[0-9]{10,10}" id="mobile" placeholder="Please type your Mobile" name="mobile"  autocomplete="off"  maxlength="10" required>
    </li>



    <li>
      <label for="senderEmail">Email Id</label>
      <input type="email" name="email" id="email" placeholder="Please type your email address" required="required" maxlength="50" />
    </li>



    <li>
      <label for="message" style="padding-top: .5em;">Experience</label>
      <input type="enquiry" name="enquiry" id="enquiry" placeholder="Please Enter Your Experience" required="required" maxlength="100" />
     
    </li>
     
     
        <li style="padding-left:10px;">
      <label for="attach" style="padding-top: .5em;">Attachment</label>
     <input type="file" name="attachFile" id-"attachFile">
    </li>
    

  </ul>

  <div id="formButtons">
 
    <input type="reset" value="Reset" id="reset" name="reset" /> 
      <input type="submit" id="sendMessage" name="sendMessage" value="Send Email" />
  </div>

</form>


	</td>
      </tr>
    </table>
<br/><br/>
</td>
  </tr>
</table>
<?php include_once("footer.php"); ?>
</body>
</html>
