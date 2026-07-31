<?php
session_start();
include_once 'includes/inc_connection.php';//Making database Connection

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Welcome to Cherukuri Groups - Careers</title>
<link href="css/cherukurigroups.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style1 {
	color: #FFFFFF;
	font-weight: bold;
}
-->
</style>
<script language="javascript">
				
		function popUp1(URL) 
		{
			day = new Date();
			id = day.getTime();
			eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=600,height=450,left=150,top=0');");
		}	
	</script>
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
<h1 class="main_heading">Careers</h1>

		<table width="990" align="center" cellpadding="6" cellspacing="1" style="margin-bottom:70px;">
        <tr>
        <td width="81" height="20" align="center"  bgcolor="#d42027"><span class="style1">Job Code</span></td>
        <td width="162" height="20" align="center"  bgcolor="#d42027"><span class="style1">Job Title</span></td>
        <td width="372" height="20" align="center"  bgcolor="#d42027"><span class="style1">Description</span></td>
         <td width="117" height="20" align="center"  bgcolor="#d42027"><span class="style1">View More</span></td>
        <td width="87" height="20" align="center"  bgcolor="#d42027"><span class="style1">Posted Date</span></td>
        <td width="90" height="20" align="center"  bgcolor="#d42027"><span class="style1">Apply</span></td>
        </tr>
       
        <tr>
        <?php
		$sql="SELECT * FROM jobs where status='a' ";
		$result=mysql_query($sql);
		$i=0;
		while($rows=mysql_fetch_array($result))
		{
		$i=$i+1;
		?>
		<!--<div align="justify"><span class="style7">-->
        <td height="51" align="center" valign="middle" bgcolor="#e1e1e1" ><?php echo $rows['available'] ?></td>
        <td bgcolor="#e1e1e1" valign="middle">
		<?php 
												
									  	$name = $rows['title'];
										if(strlen($name) > 50)
										{
									  		echo substr($name,0,50)."...";
										}
										else
										{
											echo $name;
										}
									 ?>	</td>
        <td bgcolor="#e1e1e1" valign="middle">
        
													<?php 
													
														$desc = stripslashes(htmlspecialchars_decode($rows['comments']));
														if(strlen($desc) > 150)
														{
															echo substr($desc,0,150)."...";
														}
														else
														{
															echo stripslashes(htmlspecialchars_decode($desc));
														}
													  ?>		</td>     
                                                      
          <td align="center" valign="middle" bgcolor="#e1e1e1">
		  <a href="javascript:popUp1('vw_jobdesc.php?id=<?php echo $rows['id'] ?>')"  style="color:#fff; width:120px; padding:5px; border-radius:5px; background-color:#d31c1f;">View More</a></td>  
          
           
        <td bgcolor="#e1e1e1" valign="middle" align="center" ><?php $dat=$rows['created']; $da=explode('-',$dat);  $y=$da[0];$m=$da[1];$d=$da[2];
		echo $d."/".$m."/".$y;
		?></td>
        <td bgcolor="#e1e1e1" align="center"  valign="middle">
       
        <div id="content">
  		<a href="applyjob.php?id=<?php echo $rows['id'] ?>" style="color:#fff; width:120px; padding:5px; border-radius:5px; background-color:#d31c1f;">Apply</a>  </div></td>
         <?php
         if($i%2==0)
         {
		 echo "</tr>";
         }
		 else
		 {
		echo "<tr>";
		 }
		 ?>
               <!--</span></div> -->
        <?php
        }?>
      </tr></table>
</td>
  </tr>
</table>
<?php include_once("footer.php"); ?>
</body>
</html>
