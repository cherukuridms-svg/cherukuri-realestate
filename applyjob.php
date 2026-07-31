<?php

session_start();

include_once 'includes/inc_connection.php';

$id=$_GET['id'];

$sql="select * from jobs where id='$id'";

$resul=mysql_query($sql);

$rows=mysql_fetch_array($resul);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <meta name="author" content="#">

  <meta name="description" content="#">

  <title>.:: Welcome to Cherukuri Group ::.</title>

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

      <div class="col-sm-6 col-md-4">

        <a class="qt-header-logo" href="index.html">
          <img src="resources/img/logo.png" class="img-responsive" alt="#">
        </a>

      </div>

      <div class="col-sm-6 col-md-4 col-md-push-4">

        <div class="qt-header-contact">

          <div class="qt-header-phone">
            <div align="center"><img src="resources/img/customercare.png">
              </div>
          </div>
          

        </div>

      </div>

      <div class="col-sm-12 col-md-4 col-md-pull-4">

        <div align="center">
          <ul class="qt-header-social-listing">
            <li class="qt-header-social-item"><a href="#"><i class="fa fa-facebook-square"></i></a></li>
            <li class="qt-header-social-item"><a href="#"><i class="fa fa-google-plus-square"></i></a></li>
            <li class="qt-header-social-item"><a href="#"><i class="fa fa-twitter-square"></i></a></li>
            <li class="qt-header-social-item"><a href="#"><i class="fa fa-youtube-square"></i></a></li>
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


       
          <li  class="dropdown" >
          <a href="about-us.html"> About Us  <b class="caret"></b></a>
          <ul class="dropdown-menu">
            <li class=""><a href="key-contacts.html">Key Contacts</a></li>
            
           
          </ul>
        </li>

      
        <li class="dropdown">
          <a href="services.html" >Units / Services <b class="caret"></b></a>
          <ul class="dropdown-menu">
           <li class=""><a href="real-estates.html">Real Estates</a></li>
            <li class=""><a href="jewellers.html"> Jewellers</a></li>
            <li class=""><a href="taxation-services.html">Taxation Services</a></li>
            <li class=""><a href="legal-services.html">Legal Services</a></li>
            <li class=""><a href="schools.html">Schools</a></li>
          </ul>
        </li>
		
		  <li class="dropdown active"><a href="careers.php">  Careers</a></li>
		   <li class=""><a href="social-activities.html"> Social Activities</a></li>
		    <li class=""><a href="enquiry.php"> Enquiry</a></li>
			 <li class=""><a href="contact-us.html"> Contact us</a></li>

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
          <h2>Careers</h2>
          <ol class="breadcrumb">
            <li><a href="index.html">Home</a></li>
            <li class="active">Careers</li>
          </ol>
        </div>
      </div>

      <div class="col-md-12">
        <div class="qt-page-body">

          <table width="1100" border="0" align="center" cellpadding="0" cellspacing="0">

     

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

        </div>
      </div>

    
	  
	   <div class="col-md-12">
        
      </div>

     
    </section>
	
	
	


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

        <p align="justify">Founded in the year 1994, Cherukuri Group is a closely held family-managed, professionally running business organization, dealing in a variety of segments including Finance, Jewellery, Real Estate, Education, Legal Consultancy and Business Consultancy. In a span of over two decades, Cherukuri Group has built profitable businesses on innovation, solutions, reasonable price, excellence in performance, empowering employees and sustaining lasting customer relationships.
The companies that make up The Cherukuri Group of Companies, which are headquartered in Hyderabad, </p>

        

      </section>

      <nav class="col-md-3 col-md-pull-6 col-sm-6">

        <h3>Quick Links:</h3>

        <ul class="qt-footer-nav">
          <li><a href="#"><i class="fa fa-home fa-fw"></i> Home</a></li>
          <li><a href="#"><i class="fa fa-group fa-fw"></i> About Us</a></li>
          <li><a href="#"><i class="fa fa-camera fa-fw"></i> Photo Galleries</a></li>
          <li><a href="#"><i class="fa fa-folder-open fa-fw"></i> Portfolio</a></li>
          <li><a href="#"><i class="fa fa-calendar fa-fw"></i> News & Events</a></li>
          <li><a href="#"><i class="fa fa-envelope fa-fw"></i> Contact Us</a></li>
        </ul>

      </nav>

      <section class="col-md-3 col-sm-6">

        <h3>How to reach us:</h3>

        <address><p><strong>Plot No:29, Phase-1, Main Road,
Near Police Station, Vanasthalipuram,<br>
Hyderabad-500070, Telangana, INDIA.</p></address>

        <ul class="qt-footer-contact">
          <li><i class="fa fa-phone fa-fw"></i> 9885206666</li>
         
          <li><i class="fa fa-envelope-o fa-fw"></i> <a href="mailto:info@cherukurigroup.com">info@cherukurigroup.com</a></li>
        </ul>

      </section>

    </div><!-- end: row -->

    <div class="row">
      <div class="col-md-12">
        <div class="qt-footer-bottom">
          <p> cherukurigroup 2016. All rights reserved. </p>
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


</body>
</html>