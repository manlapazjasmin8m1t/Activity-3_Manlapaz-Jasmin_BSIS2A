<?php
echo "*********************";echo "<br>";
echo "<b>CTWA - Activity#3</b>";echo "<br>";
echo "<b>Jasmin Manlapaz</b>";echo "<br>";
echo "<b>BSIS - 2A</b>";echo "<br>";

echo "*********************";echo "<br>";
echo "<b>GRADE EVALUATOR;</b>"; echo "<br>";
echo "*********************";echo "<br>";
echo "<b>SUBJECT GRADES;</b>"; echo "<br><br>";

 echo "<b>Grade in MATH: </b>" . $Manlapaz_math = 90; echo "<br>";
 echo "<b>Grade in SCIENCE: </b>" . $Manlapaz_science = 90;echo "<br>";
 echo "<b>Grade in ENGLISH: </b>" .$Manlapaz_english = 90;echo "<br>";
 echo "<b>Grade in PE: </b>" . $Manlapaz_pe = 90;echo "<br>";
 echo "<b>Grade in ESP: </b>" . $Manlapaz_esp = 90;echo "<br>";

$Manlapaz_average = (
$Manlapaz_math +
$Manlapaz_science +
$Manlapaz_english +
$Manlapaz_pe +
$Manlapaz_esp 
) / 5;

if ($Manlapaz_average >= 90) {
    $Manlapaz_letterGrade = "A";
} elseif ($Manlapaz_average >= 80) {
    $Manlapaz_letterGrade = "B";
} elseif ($Manlapaz_average >= 70) {
    $Manlapaz_letterGrade = "C";
} elseif ($Manlapaz_average >= 60) {
    $Manlapaz_letterGrade = "D";
} else {
    $Manlapaz_letterGrade = "F";
}

if ($Manlapaz_average >= 74.5) {
    $Manlapaz_status = "Passed";
} else {
    $Manlapaz_status = "Failed";
}echo "*********************";echo "<br>";
echo "<b>Average Grade:</b> " . $Manlapaz_average . "<br>";
echo "<b>Status: </b>" . $Manlapaz_status . "<br>";
echo "<b>Letter Grade: </b>" . $Manlapaz_letterGrade;echo "<br>";
echo "*********************";echo "<br>";
?>