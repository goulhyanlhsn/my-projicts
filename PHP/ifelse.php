<?php
//======================================
//============== ex 1 ==================
//======================================

// $a = 100;
// $b = 200;
// $c = 100;

// /*
//   Check That:
//   Variable "b" Larger Than Variable "a"
//   Variable "a" Identical To Variable "c"
//   Variable "a" Plus Variable "c" Identical To Variable "b"
// */

// if ($a > $b or $a <= $c) {
//   echo"Yes";
// }


//======================================
//============== ex 2 ==================
//======================================


// // Test Case 1
// $a = 200;
// $b = 100;
// $c = 300;

// // A Is Larger Than B

// if ($a > $b) {
// echo "A Is Larger Than B";

// }else{
//     echo "erurr";
// }



// Test Case 2
// $a = 200;
// $b = 200;
// $c = 100;

// // A Is Larger Than c

// if ($a > $c) {
// echo "A Is Larger Than C";

// }else{
//     echo "erurr";
// }


// Test Case 1
// $a = 100;
// $b = 200;
// $c = 300;

// A Is Not Larger Than B Or C

// if ($a < $b and $a < $c) {
// echo " A Is Not Larger Than B Or C";

// }else{
//     echo "erurr";
// }


//======================================
//============== ex 3 ==================
//======================================


// $a = 30;
// $b = 20;
// $c = 10;

// if ($a + $b === $c) {

//   echo "A + B = C";

// } elseif ($a + $c === $b) {

//   echo "A + C = B";

// } elseif ($b + $c === $a) {

//   echo "B + C = A";

// } else {

//   echo "The End";

// }

// // Output
// "B + C = A"

     $result = ($a + $b === $c) ? "A + B = C" :
                           (($a + $c === $b) ? "A + C = B" :
                           (($b + $c === $a) ? "B + C = A" : "The End"));
                 
                 echo $result;