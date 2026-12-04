<?php
//Array & Searching Problems
//Two Sum: Ek array aur target sum diya hai, un do numbers ke indices return karna jinka sum target ke barabar ho ([2, 7, 11, 15], target = 9).

$inp = [2, 7, 11, 15]; // Yeh hamara numbers ka array hai (Index 0 par 2, Index 1 par 7, Index 2 par 11, Index 3 par 15).
$target = 18; //Humein woh do numbers chahiye jinka jod 18 aaye.
$result = []; //Is khali array mein hum sahi indices store karenge.
$sum = 0;
$count = count($inp); //Array ke total elements ki ginti (4) store kar li taaki baar-baar count() function call na karna pade.

//Explanation 
//Outer Loop (Pehla Number Chunne Ke Liye):
//Yeh loop array ke pehle element (index 0) se shuru hokar aakhri element tak ek-ek number uthata hai. $d pehle number ka index dikhata hai.

//Inner Loop (Doosra Number Chunne Ke Liye):
//Yeh loop hamesha $d + 1 (yaani pehle number ke agle index) se shuru hota hai.
//Iska fayda: Ek hi number khud se dobara add nahi hota (jaise 2 + 2 nahi hoga) aur purane pairs dobara check nahi hote.

//Condition Check aur break 2:
//Har pair ke liye check hota hai ki kya $inp[$d] aur $inp[$a] ka sum $target (18) ke barabar hai.
//Jaise hi match milta hai, dono indices ko $result mein save kar liya jata hai.

//break 2;: PHP mein break 2 ka matlab hai do nested loops (inner aur outer dono) 
// se ek saath bahar nikal jana. Answer milne ke baad aage faltu checking nahi hoti.

//Time & Space Complexity
//Time Complexity: $O(n^2)$ — Kyunki hum ek loop ke andar doosra loop chala rahe hain.
//Space Complexity: $O(1)$ — Kyunki hum koi extra bada array ya hash map use nahi kar rahe, sirf fixed variables use ho rahe hain.

for($d=0; $d<count($inp); $d++){   
        for ($a = $d + 1; $a < $count; $a++) {

        if($inp[$d] + $inp[$a] == $target){
            $result = [$d, $a];
            break;
        }
    }     
}
echo'<pre>';
//print_r($result);
echo'<br>';
//===================================================================================================================================================//

//Rotate Array Left by K Steps: Array ke elements ko left side mein K positions shift karna ([1, 2, 3, 4, 5], k = 2 $\rightarrow$ [3, 4, 5, 1, 2]).

$sh = [1, 2, 3, 4, 5];
$k = 2;
$a1 = []; $a2 = [];
$count = count($sh);
 
for($s=0; $s<$count; $s++){
    if ($s < $k) {
        $a2[] = $sh[$s]; // Pehle K elements [1, 2]
    } else {
        $a1[] = $sh[$s]; // Baaki elements [3, 4, 5]
    }
}

$rt = array_merge($a1, $a2);
//print_r($rt);

//===================================================================================================================================================//

//Find Missing and Duplicate Numbers: Ek unsorted/sorted array mein se duplicate numbers aur missing numbers dono nikalna ([1, 2, 2, 4, 5, 5] $\rightarrow$ 
// Duplicate: 2, 5, Missing: 3).

$a3 = [1, 2, 2, 4, 5, 5, 1];
$cnt = count($a3);
$dup = [];
$miss = [];

for($q=0; $q<$cnt; $q++){
    for($a=$q+1; $a<$cnt; $a++){
        if($a3[$q] == $a3[$a]){
            if (!in_array($a3[$q], $dup)) {
                $dup[] = $a3[$q];
            }
            break;
        }
    }
}
//===================================================================================================================================================//

//Find Missing Number(s) in a Sequence: Consecutive numbers ki sequence mein se missing number(s) find karna ([1, 2, 3, 5, 7] $\rightarrow$ [4, 6]).

$a5 = [1, 2, 3, 5, 7];
sort($a5);
//Res = [4, 6]
$min = min($a5);
$max = max($a5);
$mis = [];

$total = count($a5);
for($f=$min; $f<= $max; $f++){
    if(!in_array($f, $a5)){
        $mis[] = $f; 
    }
}

//print_r($mis);

//===================================================================================================================================================//

//Binary Search (Find Target Value): Array ko sort karke Binary Search ke through target element ka index dhoondhna (target = 54).

$ars = [2, 54, 66, 76, 3, 7];
sort($ars); // Pehle sort karna zaroori hai -> [2, 3, 7, 54, 66, 76]

$tar = 54;
$left = 0;
$right = count($ars) - 1;
$res = -1; // Default -1 agar target na mile

while ($left <= $right) {
    $mid = intdiv($left + $right, 2); // Beech ka index

    if ($ars[$mid] == $tar) {
        $res = $mid; // Target mil gaya (Sorted array mein index 3)
        break;
    } elseif ($ars[$mid] < $tar) {
        $left = $mid + 1; // Right half mein dhoondho
    } else {
        $right = $mid - 1; // Left half mein dhoondho
    }
}

echo $res; // Output: 3

//===================================================================================================================================================//

//Product of Array Except Self: Har index par baaki sabhi elements ka multiplication return karna, bina khud ko include kiye 
// ([1, 2, 3, 4] $\rightarrow$ [24, 12, 8, 6]).

$za = [1, 2 , 3, 4];  //Yeh hamara input array hai (Index 0 par 1, Index 1 par 2, Index 2 par 3, Index 3 par 4).
                    //output will be = [24, 12, 8, 6]
$res = [];            //Is khali array mein hum har position ka final multiplication save karenge.

for($g=0; $g<count($za); $g++){  //Yeh loop ek-ek karke har index (0, 1, 2, 3) par jata hai.
    $prod = 1;                   //Har naye index ke liye hum multiplication 1 se shuru karte hain 
                                //(agar 0 rakhenge toh 0 se kuch bhi multiply hokar 0 hi ban jayega).
    for($j=0; $j<count($za); $j++){  //Yeh loop poore array (0 se 3 tak) ko phir se ghoomta hai taaki saare numbers ko $prod mein multiply kar sake.

    //Question ki shart hai "except self" (yaani khud ko multiply nahi karna).
    //Jab $g aur $j barabar hote hain ($g == $j), toh iska matlab hai hum usi 
    // number par khade hain jiska answer nikal rahe hain—isliye use skip kar dete hain.
    //Jab $g != $j hota hai, tabhi $prod = $prod * $za[$j]; chalta hai.

    if($g != $j){
        $prod = $prod * $za[$j];
        }
    }
    $res[] = $prod;   //Jab inner loop ($j) poora khatam ho jata hai, toh us index ka final product $res array mein add ho jata hai.
}

print_r($res);

//===================================================================================================================================================//
//Find Kth Largest & Kth Smallest Element: Array mein se K-th sabse bada aur K-th sabse chhota element nikalna ([20, 5, 8, 12, 3, 10], k = 3).

$ar = [20, 5, 8, 12, 3, 10];
$ks = 3;

$ct = count($ar);

$kth_smallest = null;
$kth_largest = null;

//sort($ar); // [3, 5, 8, 10, 12, 20]

//sort array via bubble sort
for ($i = 0; $i < $ct - 1; $i++) {
    for($k=0; $k<$ct - $i - 1; $k++){
        if($ar[$k] > $ar[$k + 1]){
            $temp = $ar[$k];
            $ar[$k] = $ar[$k + 1];
            $ar[$k + 1] = $temp;
        }
    }
}
for ($q = 0; $q < $ct; $q++) {
    // K-th smallest index ($k - 1 = 2)
    if ($q == $ks - 1) {
        $kth_smallest = $ar[$q];
    }
    // K-th largest index ($ct - $k = 6 - 3 = 3)
    if ($q == $ct - $ks) {
        $kth_largest = $ar[$q];
    }
}

echo "3rd Smallest: " . $kth_smallest . "\n"; // Output: 8
echo "3rd Largest: " . $kth_largest . "\n";   // Output: 10//Find Kth Largest & Kth Smallest Element: Array mein se K-th sabse bada aur K-th sabse chhota element nikalna ([20, 5, 8, 12, 3, 10], k = 3).

$ar = [20, 5, 8, 12, 3, 10];
$ks = 3;

$ct = count($ar);

$kth_smallest = null;
$kth_largest = null;

//sort($ar); // [3, 5, 8, 10, 12, 20]

//sort array via bubble sort
for ($i = 0; $i < $ct - 1; $i++) {
    for($k=0; $k<$ct - $i - 1; $k++){
        if($ar[$k] > $ar[$k + 1]){
            $temp = $ar[$k];
            $ar[$k] = $ar[$k + 1];
            $ar[$k + 1] = $temp;
        }
    }
}
for ($q = 0; $q < $ct; $q++) {
    // K-th smallest index ($k - 1 = 2)
    if ($q == $ks - 1) {
        $kth_smallest = $ar[$q];
    }
    // K-th largest index ($ct - $k = 6 - 3 = 3)
    if ($q == $ct - $ks) {
        $kth_largest = $ar[$q];
    }
}

echo "3rd Smallest: " . $kth_smallest . "\n"; // Output: 8
echo "3rd Largest: " . $kth_largest . "\n";   // Output: 10

//===================================================================================================================================================//

//Count Frequency/Occurrences of Elements: Array mein har element kitni baar repeat hua hai, uska count nikalna ([4, 6, 4, 3, 6, 4]).

$arr = [4, 6, 4, 3, 6, 4];
$check_cnt = [];
$tt = count($arr);

$t = 0;

for($q=0; $q<$tt; $q++){
    $val = $arr[$q];
    if (!isset($check_cnt[$val])) {
        $check_cnt[$val] = 1;
    } else {
        $check_cnt[$val]++;   
    }
}

//===================================================================================================================================================//

//Separate Even and Odd Numbers: Ek array mein se even aur odd numbers ko do alag-alag arrays mein divide karna ([1..8]).

$check_even_odd = [1,2,3,4,5,6,7,8];
$even = [];
$odd = [];

for($qq=0; $qq<count($check_even_odd); $qq++){

    if($check_even_odd[$qq] % 2 == 0){
        $even[] = $check_even_odd[$qq];
    }else{
        $odd[] = $check_even_odd[$qq];
    }

}

//===================================================================================================================================================//

//Remove Duplicates from an Array: Array mein se duplicate values hatakar sirf unique elements rakhna ([1, 2, 3, 2, 1, 4, 5, 4] $\rightarrow$ [1, 2, 3, 4, 5]).

$d_arr = [1, 2, 3, 2, 1, 4, 5, 4, 6, 6];
$check_dup = [];
for($qq=0; $qq<count($d_arr); $qq++){
    if(!in_array($d_arr[$qq], $check_dup)){
        $check_dup[] = $d_arr[$qq];
    }
}

print_r($check_dup);


//second way
$d_arr = [1, 2, 3, 2, 1, 4, 5, 4, 6, 6];
$seen = [];
$unique = [];
$len = count($d_arr);

for ($qq = 0; $qq < $len; $qq++) {
    $val = $d_arr[$qq];
    if (!isset($seen[$val])) {
        $seen[$val] = true;
        $unique[] = $val;
    }
}

print_r($unique);

//===================================================================================================================================================//

//Move All Zeros to the End: Array ke saare 0s ko end mein shift karna bina non-zero elements ka order bigade ([1, 0, 3, 0, 5] $\rightarrow$ [1, 3, 5, 0, 0]).


$mz = [1, 0, 3, 0, 5];
$len = count($mz);

for($f=0; $f<$len; $f++){
     for($d=0; $d<$len - $f - 1; $d++){
        if($mz[$d] == 0){
            $tmp = $mz[$d];
            $mz[$d] = $mz[$d + 1];
            $mz[$d + 1] = $tmp;
        }
     }
}
print_r($mz);

//===================================================================================================================================================//

//Find Pair with Given Sum (Two Pointers): Array mein check karna ki kya koi aisa pair exist karta hai jinka sum target ke barabar ho ([4, 6, 7, 2, 4], target = 13).

$ck = [4, 6, 2, 7, 4];
$target = 13;
$leng = count($ck);
$res = [];

sort($ck); // Ab array ho jayega: [2, 4, 4, 6, 7]

$left = 0;
$right = count($ck) - 1;
$res = "Not Found";

while ($left < $right) {
    $sum = $ck[$left] + $ck[$right];
    if ($sum == $target) {
        $res = [$ck[$left], $ck[$right]]; // Pair mil gaya: [6, 7]
        break; // Pair milte hi loop rok dein
    }elseif ($sum < $target) {
        $left++;  // Sum chhota hai, toh left pointer aage badhayein
    } else {
        $right--; // Sum bada hai, toh right pointer peeche layein
    }
}
//print_r($res);

//===================================================================================================================================================//





//String Manipulation Problems

//Reverse a String Without Built-in Functions: Loop ka use karke string ko reverse karna ("helloworld").

$st = "helloworld";
$result = "";

for ($d = strlen($st) - 1; $d >= 0; $d--) {
    $result .= $st[$d]; 
}

echo $result; 


//Without Built-in Functions

$st = "helloworld";
$result = "";

$len = 0;
while (isset($st[$len])) {
    $len++;
}

for ($d = $len - 1; $d >= 0; $d--) {
    $result .= $st[$d];
}

echo $result; 





//===================================================================================================================================================//

//String Decompression (Run-Length Decoding): Character aur uske aage likhe number ke hisaab se string expand karna ("A4B3C2" $\rightarrow$ "AAAABBBCC").


$st = "A4B3C2";
$result = "";
$len = strlen($st);

// Har baar 2 steps aage badhein (0, 2, 4...)
for ($i = 0; $i < $len; $i += 2) {
    $char = $st[$i];                // Character nikalen (e.g., 'A')
    $count = (int)$st[$i + 1];  // Uske aage ka number nikalen (e.g., 4)

    // Character ko $count baar result mein jodein
    for ($j = 0; $j < $count; $j++) {
        $result .= $char;
    }
}
//echo $result;

//===================================================================================================================================================//

//Character Frequency Count in a String: String ke har character ki occurrence count karna ("google"$\rightarrow$ ['g' => 2, 'o' => 2, 'l' => 1, 'e' => 1]).

$string = "google";
//['g' => 2, 'o' => 2, 'l' => 1, 'e' => 1]

$split = str_split($string);
$cntt = count($split);
$check_chr = [];

for($d=0; $d < $cntt; $d++){
     // Agar yeh character pehle count ho chuka hai, toh skip karein
    if (isset($check_chr[$split[$d]])) {
        continue;
    }

    $cnt = 0; // 0 se shuru karein
    for ($q = 0; $q < $cntt; $q++) { // Poora array check karein
        if ($split[$d] == $split[$q]) {
            $cnt++;
        }
    }
    $check_chr[$split[$d]] = $cnt;
}

print_r($check_chr);


//===================================================================================================================================================//


//String Compression (Run-Length Encoding): Consecutive repeating characters ko count ke saath compress karna ("AAAABBBCCDAABBB" $\rightarrow$ "A4B3C2D1A2B3").


$sss = "AAAABBBCCDAABBB";
$results = "";
$leng = strlen($sss);
$count = 1; // Har character kam se kam 1 baar toh hai hi

for ($i = 0; $i < $leng; $i++) {
    // Check karein ki agla character exist karta hai aur current ke barabar hai ya nahi
    if ($i + 1 < $leng && $sss[$i] == $sss[$i + 1]) {
        $count++;
    } else {
        // Jaise hi character badle (ya string khatam ho), character aur count jod dein
        $results .= $sss[$i] . $count;
        $count = 1; // Agle naye character ke liye count wapas 1 kar dein
    }
}

echo $results;

//===================================================================================================================================================//
//Armstrong Number Check: Check karna ki diya gaya number Armstrong hai ya nahi (370, bina strlen()aur pow() use kiye).

$num = 153;
$digits = 0;
$sum = 0;

for ($temp = $num; $temp > 0; $temp = (int)($temp / 10)) {
    $digits++;
}


for ($temp = $num; $temp > 0; $temp = (int)($temp / 10)) {
    $rem = $temp % 10;    
    $sum += $rem ** $digits;
}

if ($sum == $num) {
    echo "$num is an Armstrong Number";
} else {
   echo "$num is NOT an Armstrong Number";
}


//===================================================================================================================================================//

//Cart Discount Calculator (PHP 8 Enum & match): DiscountType enum (Standard, Seasonal, Weight) aur cart weight ke basis par final discounted price calculate karna.


enum DiscountType {
    case Standard;
    case Seasonal;
    case Weight;
}

function calculateDiscountedPrice(float $price, float $weight, DiscountType $type): float {

$discountPercent = match ($type) {
    DiscountType::Standard => 6,
    DiscountType::Seasonal => 12,
    DiscountType::Weight => ($weight < 10) ? 4 : 18,
};

// Final price calculate karein
$discountAmount = ($price * $discountPercent) / 100;
return $price - $discountAmount;

}

// Example Usage:
echo calculateDiscountedPrice(1000, 5, DiscountType::Standard) . "\n"; // Output: 940 (6% off)
echo calculateDiscountedPrice(1000, 5, DiscountType::Seasonal) . "\n"; // Output: 880 (12% off)
echo calculateDiscountedPrice(1000, 12, DiscountType::Weight)  . "\n"; // Output: 820 (18% off, kyunki weight >= 10 hai)
echo'<br>';
//===================================================================================================================================================//

//String Manipulation Problems

//Reverse Words in a Sentence: Sentence ke words ka order reverse karna bina words ke letters ko ulta kiye
//  ("Hello World JavaScript" $\rightarrow$ "JavaScript World Hello").


$string = "Hello World JavaScript";  //JavaScript World Hello
$exploded = explode(" ", $string);
$ccnt = count($exploded);
$result = "";
for($q=$ccnt - 1; $q>=0; $q--){
    $result .= $exploded[$q];
        if($q > 0){
            $result .= " ";
        }
}
echo $result;



