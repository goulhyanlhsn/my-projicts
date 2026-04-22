
<?php
// $a = 200;
// $b = $a;
// $a = 100;
// $b = $a;
// echo $b; // 100
// echo __LINE__; // 100
// echo '<br>';
// echo __FILE__; // 100
// // echo '<br>';
// echo __DIR__;

// --------------------------------------------------------------//
  
// $name = "elzero";
// $$name = "Web";

//  echo ${$name};
//  echo '<br>';
//  print "${$name}";
//  echo '<br>';
//  echo $$name;
//  echo '<br>';
//  echo "{$$name}";

// $a = "10";

// // تحويل السلسلة إلى عدد صحيح وطباعتها
// echo $a . "<br>"; // 10
// echo gettype((int)$a) . "<br>"; // "integer"

// // استخدام intval لتحويل السلسلة إلى عدد صحيح وطباعتها
// echo intval($a) . "<br>"; // 10
// echo gettype(intval($a)) . "<br>"; // "integer"

// // استخدام settype لتحويل النوع وطباعتها
// settype($a, "int");
// echo $a . "<br>"; // 10
// echo gettype($a) . "\n"; // "integer"
// // For The People Who Love Searching


// $a = 10;
// $b = 20;
// $c = 15;

// var_dump($a < $b); // True
// var_dump($c > $a); // True
// var_dump($a <> $b); // True
//  var_dump($a <= $b); // True
// var_dump($a < $c); // True
// var_dump($a <> $c); // True
// var_dump(gettype($a) >= gettype($b)); // True
// var_dump(gettype($a) <= gettype($b)); // True
// var_dump(gettype((float) $a) <> gettype($b)); // True



// $points = 10;

// // Write Your Code Here
// $points += 3; 

// echo $points; // 13
// echo '<br>';
// // Write Your Code Here
// $points -= 5; 


// echo $points; // 8;






// $a = "Elzero";
// $b = "Web";
// $c = "School";

// // Method One
// $d = $a ." ". $b." ". $c;

// // Method Two
// $d = $a ." ". $b." ". $c;

// // Method Three
// // $d = ???;

// // Method Four
// // $d = ???;

// echo $d; // Elzero Web School



// $a = 10;
// $b = 20;

// echo $a * $b * $a * $b * $a - $a / $a; // 10000




// Code 1
// $a = @$b or die("Custom Error");

// Code 2
// $f = @file("Not_A_File") or die("Custom Error");

// Code 3
// include("Not_A_File") or die("Custom Error");
?> 