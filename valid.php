<html>
<body>
<form method="post" action="">
Enter First Number:
<input type="number" name="num1"><br><br>
Enter Second Number:
<input type="number" name="num2"><br><br>
<input type="submit" name="submit" value="Add"><br><br>
sum:
<input type="text" value="<?php
if(isset($_POST['submit']))
{
$a=$_POST['num1'];
$b=$_POST['num2'];
$sum=$a+$b;
echo $sum;
echo $sum;
}
?>">
</form>
</body>
</html>