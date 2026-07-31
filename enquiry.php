<?php
session_start();
include_once 'includes/inc_connection.php';//Making database Connection

?>
<?php 
$to="info@cherukurigroup.com";
$subject="Customer Enquiry";
//if(isset($_GET['id']) == "mail")

if(trim($_POST['name'])!="" && trim($_POST['mobile'])!="" && trim($_POST['address'])!="" && trim($_POST['enquiry'])!="")
{
$name=$_POST['name'];
$mobile=$_POST['mobile'];

$address=$_POST['address'];
$email=$_POST['email'];
$enquiry=$_POST['enquiry'];

$body="<table width='95%' cellpadding='2' cellspacing='2' border='0'>

								

								<tr>

									<td width='12%'>Name</td>

									<td width='3%' align='center'><strong>:</strong></td>

									<td width='85%'>$name</td>										

								</tr>
<tr>

									<td>Mobile</td>

									<td align='center'><strong>:</strong></td>

									<td>$mobile</td>										

								</tr>

								<tr>

									<td>Email ID</td>

									<td align='center'><strong>:</strong></td>

									<td>$email</td>										

								</tr>
								
								<tr>
									<td>Address</td>

									<<td align='center'><strong>:</strong></td>

									<td width='85%'>$address</td>										

								</tr>

								<tr>

									<td>Enquiry</td>

									<td width='3%' align='center'><strong>:</strong></td>

									<td width='85%'>$enquiry</td>										

								</tr>

								
								</table>";
								
								//$from 	  = $email;
								$from 	  = $email;

			$headers  = "From: $from"." \r\n";

			$headers .= 'MIME-Version: 1.0' . "\r\n";

			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";				
	ini_set("sendmail_from","webmaster@".$_SERVER["SERVER_NAME"]);			
	//ini_set("sendmail_from","webmaster@".$_SERVER["SERVER_NAME"]);	
	
	//ini_set('SMTP', 'mail.unifabindia.in');
	//ini_set('smtp_port', '26');
	//ini_set('username', 'info@unifabindia.in');
	//ini_set('password', 'Unifab123!');
//	ini_set("sendmail_from","webmaster@".$_SERVER["SERVER_NAME"]);	

			//mail($to,$subject,$body,$headers);
		
		
if(mail($to,$subject,$body,$headers))
			{
			?>
			
			<script language="javascript">
			alert("Enquiry Details Submitted Successfully;");
			location.href="index.php";
			</script>
			<?php
			}		
			
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
 <title> Real Estates | Legal Services | Schools | Cherukuri Group  AP & Telangana</title>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta name="description" content="investment,investment company,top investment company,besty investment company,best investment company in hyderabad,top investment company in hyderabad,real estate investment,real estate investments in hyderabad,best real estate investment options in hyderabad,best investment plots in hyderabad,best places to invest in hyderabad 2017,hyderabad investment opportunities,deposits,types of deposit,saving deposit,constructions,hyderabad builders list,top real estate companies in hyderabad,best real estate company in hyderabad,best real estate plots,real estate plots,residential plots for sale,plots for sale hyderabad,plots for sale lb
nagar,independent houses for sale in lb nagar hyderabad,apartment flats for sale,apartment flats in hyderabad, apartment flats for sale in hyderabad at Hyderabad, India."/>
<meta name="keywords" content="investment,investment company,top investment company,besty investment company,best investment company in hyderabad,top investment company in hyderabad,real estate investment,real estate investments in hyderabad,best real estate investment options in hyderabad,best investment plots in hyderabad,best places to invest in hyderabad 2017,hyderabad investment opportunities,deposits,types of deposit,saving deposit,constructions,hyderabad builders list,top real estate companies in hyderabad,best real estate company in hyderabad,best real estate plots,real estate plots,residential plots for sale,plots for sale hyderabad,plots for sale lb nagar,independent houses for sale in lb nagar hyderabad,apartment flats for sale,apartment flats in hyderabad, apartment flats for sale in hyderabad,tax consultants, income tax filing, income tax preparation, income tax services, tax preparation services, income tax return, income tax consultants, tax preparation, tax services, tax consulting services"/>
<link rel="canonical" href="http://www.cherukurigroup.com" />
<meta name="ROBOTS" content="INDEX, FOLLOW" />
<meta name="ROBOTS" content="ALL" />
<meta name="googlebot" content="index,follow,archive" />
<meta name="msnbot" content="index,follow,archive" />
<meta name="author" content="Cherukuri Group" />
<meta name="publisher" content=" Cherukuri Group " />
<meta name="owner" content=" Cherukuri Group " />

  <!-- Favicon - Browser favourite / shortcut icon for the website -->
  <link rel="shortcut icon" href="resources/img/favicon.png">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="resources/vendor/font-awesome/css/font-awesome.min.css">

  <!-- Magnific Popup Lightbox -->
  <link rel="stylesheet" href="resources/vendor/magnifix-popup/magnific-popup.css">

  <!-- Project Core CSS File ( Modified version of Bootstrap +  with Custom Styles at the bottom ) -->
  <link rel="stylesheet" href="resources/css/main.css">

  <!-- Your Custom CSS to override supplied Styles ) -->
  <link rel="stylesheet" href="resources/css/custom.css">

 <script type="text/javascript">
function onBlurDefault(element,defaultVal)
	{
		if(element.value=="")
		{
			element.value = defaultVal;
			element.style.color='#ccc';
		}
	}
	function onFocusBlank(element,defaultVal)
	{
		if(element.value==defaultVal)
		{
			element.value="";
			element.style.color='black';
		}
	}
function validate()
{
if(document.getElementById('name').value=="Name" )
		{
		
			alert("Please Enter Name")
			document.getElementById('name').focus()
			return false;
		} else if(document.getElementById('mobile').value=="Mobile No" )
		{
		
			alert("Please Enter Mobile")
			document.getElementById('mobile').focus()
			return false;
		} 
		else if(document.getElementById('email').value=="Email ID")
		{
		alert("Please Enter Email")
			document.getElementById('email').focus()
			return false;
		}
	
		else if(echeck(document.getElementById('email').value)==false)

		{	

			document.getElementById('email').focus()

			return false;

		}

		
		
		else if(document.getElementById('address').value=="Address" )
		{
		
			alert("Please Enter Address")
			document.getElementById('address').value="";
			document.getElementById('address').focus()
			return false;
		} 
		else if(document.getElementById('enquiry').value=="Enquiry" )
		{
		
			alert("Please Enter Enquiry")
			document.getElementById('enquiry').value="";
			document.getElementById('enquiry').focus()
			return false;
		} 
		
				return true;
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

		   //	alert(str.indexOf(dot));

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
	function isNumberKey(evt,enabledot)
{
	if(!enabledot) enabledot=0;
 var charCode = (evt.which) ? evt.which : event.keyCode
	//alert(charCode)
 if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode!=46 && enabledot==1)
	return false;
 else if (charCode > 31 && (charCode < 48 || charCode > 57) && enabledot==0)
	return false;

 return true;
}
	</script>

<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<script>
  (adsbygoogle = window.adsbygoogle || []).push({
    google_ad_client: "ca-pub-6982222404299318",
    enable_page_level_ads: true
  });
</script>
</head>
<body>

<!-- =========================================================================================== -->
<!-- =========================== Recent Photo Galleries ======================================== -->
<!-- =========================================================================================== -->

<section class="qt-recent-photo-galleries">

  <div class="container">

     </div>

</section>
<!-- =========================================================================================== -->
<!-- =========================== Website Header ================================================ -->
<!-- =========================================================================================== -->

<header id="header" class="qt-header">
  <div class="container">
    <div class="row">

      <div class="col-sm-6 col-md-1">

        <a class="qt-header-logo" href="index.html">
          <img src="resources/img/logo-25years.gif">
        </a>

      </div>

      <div class="col-sm-6 col-md-7 col-md-push-4">

        <div class="qt-header-contact">

          <div class="qt-header-phone">
            <div align="center"><img src="resources/img/customercare.png">
              </div>
          </div>
          

        </div>

      </div>

      <div class="col-sm-12 col-md-3 col-md-pull-4">

        <div align="center">
          <ul class="qt-header-social-listing">
            <li class="qt-header-social-item"><a href="https://www.facebook.com/CherukuriGroup" target="_blank"><i class="fa fa-facebook-square"></i></a></li>
			<li class="qt-header-social-item"><a href="https://www.youtube.com/channel/UCSXIqWHn34h41Gh2GmzekDA" target="_blank"><i class="fa fa-youtube-square"></i></a></li>
<!--            <li class="qt-header-social-item"><a href="https://plus.google.com/u/0/111904903862839321680" target="_blank"><i class="fa fa-google-plus-square"></i></a></li>
            <li class="qt-header-social-item"><a href="https://twitter.com/Cherukuri_Group" target="_blank"><i class="fa fa-twitter-square"></i></a></li> -->
            
          </ul>
        </div>
      </div>

    </div><!-- row -->
  </div><!-- container -->
</header><!-- header -->


<!-- =========================================================================================== -->
<!-- =========================== Main Navigation Bar =========================================== -->
<!-- =========================================================================================== -->

<nav class="navbar navbar-default main-navigation qt-box-shadow">
  <div class="container">

    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="mobile-menu-text">MENU</span>
        <span class="mobile-menu-bars">
          <span class="glyphicon glyphicon-menu-hamburger" aria-hidden="true"></span>
        </span>
      </button>
    </div>

    <div class="collapse navbar-collapse">

      <ul class="nav navbar-nav">

        <li>
          <a href="index.html" > Home </a>
        </li>


       
          <li  class="dropdown">
          <a href="about-us.html"> About Us  <b class="caret"></b></a>
          <ul class="dropdown-menu">
            <li class=""><a href="key-contacts.html">Key Contacts</a></li>
            
           
          </ul>
        </li>

      
        <li class="dropdown">
          <a href="services.html" >Units / Services <b class="caret"></b></a>
          <ul class="dropdown-menu">
           <li class=""><a href="real-estates.html">Real Estates</a></li>
            <li class=""><a href="legal-services.html">Legal Services</a></li>
            <li class=""><a href="schools.html">Schools</a></li>
          </ul>
        </li>
		
		
		  <li class=""><a href="careers.php">  Careers</a></li>
		   <li class=""><a href="social-activities.html"> Social Activities</a></li>
		    <li class="dropdown active"><a href="enquiry.php"> Enquiry</a></li>
			<li class="" ><a href="saidesam.html"> Saidesam</a></li>
			<li class="" ><a href="downloads.html"> Downloads</a></li>
			 <li class=""><a href="contact-us.html"> Contact us</a></li>
			 <li class="" ><a href="branch-locator.html"> Branch Locator</a></li>
      </ul>

    </div><!--/.nav-collapse -->

  </div>
</nav>



<!-- =========================================================================================== -->
<!-- =================== Begin page content ==================================================== -->
<!-- =========================================================================================== -->

<section class="qt-page-wrapper">
  <div class="container">

    <section class="row">

      <div class="col-md-12">
        <div class="qt-page-header">
          <h2>Enquiry</h2>
          <ol class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li class="active">Enquiry</li>
          </ol>
        </div>
      </div>

      <div class="col-md-12">
        <div class="qt-page-body">

         <!--enquiry-->
<form action="enquiry.php" method="post" id="form" onSubmit="return validate();">
<table width="1100" height="309" align="center" cellpadding="2" cellspacing="2" bgcolor="#CCCCCC" style="padding-left:10px;">
<tr>
  <td width="615" rowspan="5" align="center" valign="middle" ><img src="resources/img/enquiry.jpg" class="img-responsive" width="623" height="272"></td>
<td width="138" align="left" valign="middle" >&nbsp;Name<sup style="color:#FF0000">*</sup>  </td>
				  <td width="11" align="left" valign="top" >:</td>
                <td width="308" height="41" align="left" valign="middle" ><input name="name" type="text" id="name" value="Name" onBlur="onBlurDefault(this,'Name');"  onfocus="onFocusBlank(this,'Name');" class="textcls" />                  </td>
    </tr>
                <tr>
                  <td align="left" valign="middle" >&nbsp;Mobile No<sup style="color:#FF0000">*</sup></td>
				  <td align="left" valign="top" >:</td>
                  <td height="36" align="left" valign="middle" ><input name="mobile" type="text" class="textcls" id="mobile"  onfocus="onFocusBlank(this,'Mobile No');" onBlur="onBlurDefault(this,'Mobile No');" onKeyPress="return isNumberKey(event)" value="Mobile No" maxlength="10"  /></td>
                </tr>
                <tr>
                  <td align="left" valign="middle" >&nbsp;Email Id <sup style="color:#FF0000">*</sup></td>
				  <td align="left" valign="top" >:</td>
                  <td height="38" align="left" valign="middle" ><input name="email" type="text" id="email" value="Email Id" onBlur="onBlurDefault(this,'Email Id');"  onfocus="onFocusBlank(this,'Email Id');" class="textcls" /></td>
                </tr>
				   <tr>
				     <td align="left" valign="middle" >&nbsp;Address<sup style="color:#FF0000">*</sup> </td>
				  <td align="left" valign="top" >:</td>
                  <td align="left" valign="middle" >
                    <textarea name="address" rows="4" class="textcls" id="address" style="overflow:auto"  onfocus="onFocusBlank(this,'Address');"  onblur="onBlurDefault(this,'Address');">Address</textarea></td>
                </tr>
                <tr>
                  <td align="left" valign="middle" >&nbsp;Enquiry<sup style="color:#FF0000">*</sup> </td>
				  <td align="left" valign="top" >:</td>
                  <td  align="left" valign="middle"><textarea name="enquiry" rows="4" class="textcls" id="enquiry"  style="overflow:auto"  onfocus="onFocusBlank(this,'Enquiry');"  onblur="onBlurDefault(this,'Enquiry');">Enquiry</textarea></td>
                </tr>
				  
                <tr>
                  <td colspan="3" align="left" valign="top" >&nbsp;</td>
				  <td align="left" valign="top" > <input name="submit" type="submit"  class="btns"  id="submit"  value=" Submit"/>
                  <input type="reset" name="button2" id="button2" class="btns"   value="Reset"  /></td>
                </tr>
</table>
</form>
<!--enquiry close-->

        </div>
      </div>

    
	  
	   
     
    </section>
	
	
	
<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- 728x90 banner -->
<ins class="adsbygoogle"
     style="display:inline-block;width:728px;height:90px"
     data-ad-client="ca-pub-6982222404299318"
     data-ad-slot="2482243679"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>

    <hr>

   

  </div>
</section>





<!-- =========================================================================================== -->
<!-- =========================== Footer and Footer Bar ========================================= -->
<!-- =========================================================================================== -->


<footer class="qt-footer">

  <div class="container">

    <div class="row">

      <section class="col-md-6 col-md-push-3">

        <h3>About Us</h3>

        <p align="justify">Founded in the year 1994, Cherukuri Group is a closely held family-managed, professionally running business organization, dealing in a variety of segments including Real Estate, Constructions, Education and Legal Consultancy. In a span of over two decades, Cherukuri Group has built profitable businesses on innovation, solutions, reasonable price, excellence in performance, empowering employees and sustaining lasting customer relationships.
The companies that make up The Cherukuri Group of Companies, which are headquartered in Hyderabad.</p>

        

      </section>

      <nav class="col-md-3 col-md-pull-6 col-sm-6">

        <h3>Quick Links:</h3>

        <ul class="qt-footer-nav">
          <li><a href="index.html"><i class="fa fa-home fa-fw"></i>Home</a></li>
          <li><a href="about-us.html"><i class="fa fa-group fa-fw"></i>About Us</a></li>
          <li><a href="services.html"><i class="fa fa-camera fa-fw"></i>Units & Services</a></li>
          <li><a href="careers.php"><i class="fa fa-folder-open fa-fw"></i>Careers</a></li>
          <li><a href="social-activities.html"><i class="fa fa-calendar fa-fw"></i>social Activities</a></li>
          <li><a href="contact-us.html"><i class="fa fa-envelope fa-fw"></i>Contact Us</a></li>
        </ul>

      </nav>

      <section class="col-md-3 col-sm-6">

        <h3>How to reach us:</h3>

        <address><p><strong>Plot No:29, Phase-1, Main Road,
Near Police Station, Vanasthalipuram,<br>
Hyderabad-500070, Telangana, INDIA.</p></address>

        <ul class="qt-footer-contact">
          <li><i class="fa fa-phone fa-fw"></i>8008668888 / 9885206666</li>
         
          <li><i class="fa fa-envelope-o fa-fw"></i> <a href="mailto:info@cherukurigroup.com">info@cherukurigroup.com</a></li>
        </ul>

      </section>

    </div><!-- end: row -->

    <div class="row">
      <div class="col-md-12">
        <div class="qt-footer-bottom">
          <p> cherukurigroup 2017. All rights reserved.</p>
        </div>
      </div>
    </div>

  </div>

</footer>


<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="resources/vendor/jquery/jquery-1.11.1.min.js"></script>

<!-- all compiled bootstap plugins -->
<script src="resources/vendor/bootstrap/js/bootstrap.min.js"></script>

<!-- Magnific Popup Lightbox -->
<script src="resources/vendor/magnifix-popup/jquery.magnific-popup.min.js"></script>

<!-- Bootstrap form validation library -->
<script src="resources/vendor/jqBootstrapValidation/jqBootstrapValidation.js"></script>

<!-- Script for the contact us form -->
<script src="resources/js/contact-us.js"></script>


<!-- Project Core JavaScript -->
<script src="resources/js/main.js"></script>

<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-59100558-1', 'auto');
  ga('send', 'pageview');

</script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/582e881a2d02a274f99f7bab/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->


</body>
</html>