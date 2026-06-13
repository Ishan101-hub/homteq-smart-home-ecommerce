<?php 
session_start();
include ("db.php");

$pageName="make your home smart";                   //Create and populate a variable called $pageName 
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>";   //Call in stylesheet 
 
echo "<title>".$pageName."</title>";            //display name of the page as window title 
 
echo "<body>"; 
include ("headfile.html");                  //include header layout file  
include ("detectlogin.php");                  //include detectlogin layout file

 
echo "<h4>".$pageName."</h4>";              //display name of the page on the web page 

//create a $sql variable and assign to it a sql statment that retrives product details
$SQL="SELECT prodId, prodName, prodPicNameSmall, prodDescripShort, prodPrice FROM Product";

//run sql query for conected db or exit and display error msg
$exeSQL = mysqli_query($conn, $SQL) or die (mysqli_error($conn));

echo "<table style='border: 0px'>"; //create html table
//create an associative array $arrayP i.e. a type of array where each key is associated with a specific value.
//populate it with the results set i.e. the records retrived by the executed sql query.
//iterates through thearray for every iterationc each column name in the result set becomes a key in the array.


while($arrayP = mysqli_fetch_assoc($exeSQL)){
    echo "<tr style='border: 0px'>"; //create html table row
    echo "<td style='border: 0px'>"; //create html table data cell
    //display the small image whose name is contained in the array with index prodPicNameSmall
    echo "<a href=prodbuy.php?u_prod_id=".$arrayP['prodId'].">"; //create a hyperlink to prodbuy.php and pass the product id by URL (the value of prodId is contained in the array with index prodId)
    echo "<img src=images/".$arrayP['prodPicNameSmall']." height=200 width=200>"; 
    echo "</a>"; //close anchor / hyperlink
    echo "</td>";
    echo "<td style='border: 0px'>";
    //display the product name as contained in the array with index prodName
    echo "<a href=prodbuy.php?u_prod_id=".$arrayP['prodId'].">"; //create a hyperlink to prodbuy.php and pass the product id by URL (the value of prodId is contained in the array with index prodId)
    echo "<h5>".$arrayP['prodName']."</h5>"; 
    echo "</a>"; //close anchor / hyperlink
    echo "<p class='updateInfor'>".$arrayP['prodDescripShort']."</p>";
    echo "<p class='updateInfo'><b>&pound".$arrayP['prodPrice']."</b></p>"; //display the product price as contained in the array with index prodPrice
     //display the product description as contained in the array with index prodDescripShort
    //create a hyperlink to prodinfo.php and pass the product id by URL (the value of prodId is contained in the array with index prodId)
    echo "<a href=prodinfo.php?u_prod_id=".$arrayP['prodId'].">View Product Details</a>";
    echo "</td>";
    echo "</tr>";
}
echo "</table>"; //close html table

mysqli_close($conn); //close connection to database

include("footfile.html");                   //include head layout
echo "</body>";
?>

