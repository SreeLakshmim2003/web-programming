<html>
<head>
<title>Electricity bill</title>
</hed>
<body>
<h2>ELECTRICITY BILL</h2>
<table border=1>
<tr>
<th>CONSUMED UNITS</th>
<th>CHARGE</th>
</tr>
<tr>
<td>0-100</td>
<td>1.05</td>
</tr>
<tr>
<td>101-200</td>
<td>2.5</td>
</tr>
<tr>
<td>201-300</td>
<td>4.00</td>
</tr>
<tr>
<td>ABOVE 300</td>
<td>5.00</td>
</tr>
</table>
<form method="post">
Enter name:
<input type="text" name="name"><br><br>
Enter units:
<input type="number" name="units"><br><br>
<input type="submit" name="calculate" value="calculate"><br><br>
</form>
</body>
</html>
<?php
if(isset($_POST["calculate"]))
{
$name=$_POST["name"];
$units=$_POST["units"];
if($units<=100)
{
$bill=100*1.5;
}
else if($units<=200)
{
$bill=($units-100)*2.5+ 100*1.5;
}
else if($units<=300)
{
$bill=($units-200)* 4.00+ 100*1.5+100*2.5;
}
else
{
$bill=($units-300)*5.00+100*1.5+100*2.5+100*4.00;
}
echo"<h3>Electricity bill details</h3>";
echo"Name:$name <br>";
echo"total units:$units <br>";
echo"Electricity Bill Rs.$bill";
}
?>
</body>
</html>
