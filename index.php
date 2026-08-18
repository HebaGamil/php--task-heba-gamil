  <?php
//الاول 

echo "Welcome to php";
echo "<br>";

 //الثاني

$x = 5;
$y = "Welcome";
$z = true;


//الثالث


$x = 5;
$y = "Welcome";
$z = true;

echo gettype($x);
echo "<br>";

echo gettype($y);
echo "<br>";

echo gettype($z);

//الرابع

for ($i = 0; $i <= 15; $i++) {
    echo $i . "<br>";
}
                //الطريقه الثانيه
$i = 0;

while ($i <= 15) {
    echo $i . "<br>";
    $i++;
}

//الخامس

define("ITI", "ITI");

echo ITI;

// السادس

$x = 5;
$y = "Welcome";
$z = true;

echo "Type of x: " . gettype($x) . "<br>";
echo "Type of y: " . gettype($y) . "<br>";
echo "Type of z: " . gettype($z) . "<br>";


//  السابع

$x = 5;
$y = "Welcome";
$z = true;

echo "Is x set? " . isset($x) . "<br>";
echo "Is y set? " . isset($y) . "<br>";
echo "Is z set? " . isset($z) . "<br>";


//الثامن

$x = 5;
$y = "Welcome";
$z = true;

echo "Is x empty? " . empty($x) . "<br>";
echo "Is y empty? " . empty($y) . "<br>";
echo "Is z empty? " . empty($z) . "<br>";

//التاسع

$m = 30;
$n = 25;

$result = $m + $n;

if ($result > 50) {
    echo "Accepted";
} else {
    echo "Not accepted";
}

//العاشر

$nameA = "Mr. A";
$salaryA = 1000;

$nameB = "Mr. B";
$salaryB = 1200;

$nameC = "Mr. C";
$salaryC = 1400;

echo "<table border='1'>";

echo "<tr>";
echo "<td>Salary of $nameA is</td>";
echo "<td>$salaryA$</td>";
echo "</tr>";

echo "<tr>";
echo "<td>Salary of $nameB is</td>";
echo "<td>$salaryB$</td>";
echo "</tr>";

echo "<tr>";
echo "<td>Salary of $nameC is</td>";
echo "<td>$salaryC$</td>";
echo "</tr>";

echo "</table>";



// number need

$num = 123;

$result = (string)$num;

echo $result;


?>  