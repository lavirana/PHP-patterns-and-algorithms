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
