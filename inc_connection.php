<?php /*?><?php   global $conn;   
  $conn = mysql_connect("localhost","root","") or 
  		   die ('System cannot connect to the database because: ' 		   . mysql_error());
  mysql_select_db("cherukurigroups");
   if($conn<0)
 echo "connection could not be established";
   error_reporting(E_ALL ^ E_NOTICE);
?><?php */?>
 
    
<?php
   global $conn;   
   $conn = @mysql_connect("localhost","chergrou_group56","!}Ky+R4*^Vdt") or 
   		   die ('System cannot connect to the database because: ' 
		   . mysql_error());
   mysql_select_db("chergrou_chergroup");
   if($conn<0)
   echo "connection could not be established";
   error_reporting(E_ALL ^ E_NOTICE);  
?>
 
<?php /*
$servername = "localhost";
$username = "chergrou_group56";
$password = "!}Ky+R4*^Vdt";

try {
    $conn = new PDO("mysql:host=$servername;dbname=chergrou_chergroup", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully"; 
    }
catch(PDOException $e)
    {
    echo "Connection failed: " . $e->getMessage();
    } */
?>