// Check if a string is a valid email (without regex).
// Implement a simple substring search (like KMP algorithm).
// Find the lexicographically smallest and largest substring of length k.
// Encode and decode a string using a custom cipher (Caesar cipher).
// question  -  array ('hello', 'world', 'hello');  result will be ['hello' => 2, 'world' => 1];
// question  - array1 =  [1,3,6]; array2 = [2,4,5];  result will be [1,2,3,4,5,6];
// Super reduce string - $s = 'aabbdfffwwww’;

1. string functions in mysql

  /  # Concatenation & Manipulation - 
    MySQL provides several functions to manipulate strings, including concatenation, 
length, position, and replacement. Here are some commonly used string functions:
    

     # # # # # # # # # # # # # # Concatenation & Manipulation # # # # # # # # # # # # #

   1. CONCAT(str1, str2, …) → Joins strings.  -  SELECT CONCAT('Hello', ' ', 'World'); -- Hello World
   2. CONCAT_WS(separator, str1, str2, …) → Joins with a separator.   - SELECT CONCAT_WS('-', '2025', '08', '18'); -- 2025-08-18
   3. REPEAT(str, count) → Repeats a string.  - SELECT REPEAT('Hi', 3); -- HiHiHi   
   4. REPLACE(str, from_str, to_str) → Replace substring. -  SELECT REPLACE('Hello World', 'World', 'MySQL'); -- Hello MySQL
    

    # # # # # # # # # # # # # Length & Position # # # # # # # # # # # # #

    1. LENGTH(str) → Returns length in bytes.
    2. CHAR_LENGTH(str) or LENGTH(str) → Returns length in characters.
       SELECT LENGTH('Hello'); -- 5 
    3. LOCATE(substr, str) or POSITION(substr IN str) → Finds substring position.  - SELECT LOCATE('World', 'Hello World'); -- 7
    4. INSTR(str, substr) → Similar to LOCATE.


    # # # # # # # # # # # # # # Case Conversion # # # # # # # # # # # # #

    UPPER(str) / UCASE(str) → Convert to uppercase.
    LOWER(str) / LCASE(str) → Convert to lowercase.
     example : SELECT UPPER('hello'); -- HELLO

   # # # # # # # # # # # # # # Substring Functions # # # # # # # # # # # # #
     
     SUBSTRING(str, pos, len) → Extract substring.   -   SELECT SUBSTRING('HelloWorld', 1, 5); -- Hello  

    #  # # # # # # # # # # # # # Trimming # # # # # # # # # # # # #

        TRIM(str) → Remove spaces from both sides.
        LTRIM(str) → Remove left spaces.
        RTRIM(str) → Remove right spaces.     -     SELECT TRIM('   Hello   '); -- Hello



2.  #  # # # # # # # # # # # # #  difference between inner joins and outer joins  #  # # # # # # # # # # # # # 
    # INNER JOIN - Returns only matching rows from both tables.
    # OUTER JOIN - Returns all rows from one table and matching rows from the other table (LEFT, RIGHT, FULL).
    
    # Example:
    # INNER JOIN: SELECT * FROM table1 INNER JOIN table2 ON table1.id = table2.id;
    # LEFT JOIN: SELECT * FROM table1 LEFT JOIN table2 ON table1.id = table2.id;
    # RIGHT JOIN: SELECT * FROM table1 RIGHT JOIN table2 ON table1.id = table2.id;
    # FULL OUTER JOIN: SELECT * FROM table1 FULL OUTER JOIN table2 ON table1.id = table2.id;



3. #  # # # # # # # # # # # # #  difference between left join and right join #  # # # # # # # # # # # # #

    # LEFT JOIN - Returns all rows from the left table and matching rows from the right table.
    # RIGHT JOIN - Returns all rows from the right table and matching rows from the left table.
    
    # Example:
    # LEFT JOIN: SELECT * FROM table1 LEFT JOIN table2 ON table1.id = table2.id;
    # RIGHT JOIN: SELECT * FROM table1 RIGHT JOIN table2 ON table1.id = table2.id;



4. #  # # # # # # # # # # # # #  how to solve any production server error? #  # # # # # # # # # # # # # 

    # 1. Check Logs - Look at server logs (e.g., Apache, Nginx, application logs) for error messages.
    # 2. Debugging - Use debugging tools or techniques to identify the root cause.
    # 3. Rollback - If a recent change caused the issue, consider rolling back to a previous stable version.
    # 4. Test Locally - Replicate the issue in a local environment to troubleshoot without affecting production.
    # 5. Monitor - Set up monitoring tools to catch issues early in the future.



5. #  # # # # # # # # # # # # #  type Singles and type const #  # # # # # # # # # # # # # 

    # Type Singles - In MySQL, a type single is a single value of a specific data type, such as INT, VARCHAR, DATE, etc.
    # Type Const - A type constant is a fixed value that does not change, like a constant string or number in your code.

*/

## ######################################################## letmindtree-questions ##  L2

// 1. SQL INJECTION

// SQL Injection happens when a web application allows a user to put data (like username, email, or password) 
directly into a SQL query without validation or escaping.
// Hackers take advantage of this to run their own SQL queries on your database.

// SQL Injection = जब hacker अपने code को input fields के through database query में inject करके manipulate करता है।

######## How to Prevent SQL Injection  #########

//   - Use ORM (like Eloquent in Laravel) – automatically prevents SQL Injection.
//   - Validate & Sanitize user input (never trust user input).
//   - Least privilege principle – database user should not have DROP/DELETE permissions unnecessarily.
//   - Use Prepared Statements (Parameterized Queries)



// SESSION  - how to store data - server side or client side ?
//
// Session data is stored on the server side.
// On the client side, only a session ID (usually in a cookie) is stored.
// That session ID is used to identify which session belongs to which user.

// 👉 Example:
// When you log in:
// Server creates a session and stores data (like user_id = 5) on the server.
// Server sends a small session ID cookie (like PHPSESSID=abc123) to your browser.
// Browser sends this ID back with every request → server looks it up → fetches your session data.



#######################################################################################################################


##  BJS Home Delivery  ##


# what is bulk in laravel
# csrf authentication in laravel
# difference between jobs and cron jobs

// A Job is just a piece of code (task) that you want to run, usually in the background using a queue.
// Runs only when you explicitly dispatch it in your code.

// Use case:

// Sending emails after a user registers
// Processing image uploads
// Sending push notifications

// A Job will not run automatically on its own.
    // It only runs when something triggers it — like:
    // An event (e.g., UserRegistered → send welcome email)
    // A controller action (e.g., user clicks "Buy" → ProcessOrder job runs)
    // A scheduled task (via Cron Job → calls a Job)
    // A command (manually running php artisan queue:work)

// Think of it like this:

// A Job is just a delivery package sitting in the warehouse.
// It doesn’t move until someone orders it to be shipped.
// A Cron Job is like an automated alarm that says, “Send this package every day at 9 AM.”

# event and listener
# how to bypass a single authentication / csrf on single route?
# program new CalCulator().sum(1).sum(3).total();   do it using javascript


// function CalCulator(){
//     var totalsum = 0;
//             return  {
//                 sum(num){
//                   totalsum += num;
//                   return this;
//                },
//            total() {
//              return totalsum;
//            }
//        };
//     }



// console.log(new CalCulator().sum(1).sum(3).total());


# what is promises in javascript



# difference between document.ready function and window.load in javascript

// $(document).ready()

// When it runs: As soon as the DOM (HTML structure) is loaded and parsed — 
without waiting for images, videos, or other resources to load.

// $(document).ready(function(){ ... }); क्या करता है?

// ये jQuery का method है।

// इसका मतलब है → जैसे ही HTML DOM पूरी तरह से load और parse हो जाए (यानी structure तैयार हो जाए), वैसे ही तुम्हारा function चल जाएगा।,

// Image, videos, CSS files बाद में भी load हो सकती हैं (उनके load होने का wait नहीं करता)।


// Use case: If you just need to manipulate elements, attach events, or update the page structure without caring about images or heavy files.




// window.onload

// When it runs: After the entire page is loaded, including all images, CSS files, scripts, videos, fonts, etc.

// Use case: If your code depends on external resources being fully loaded (e.g., you need image sizes)




#######################################################################################################################

###  starlfinx  ###

// $str = "123122Hello#@$#@%!";
// $check_res = preg_replace("/[^a-zA-Z]/", "", $str);
// print_r($check_res);


# array_intersect() Returns an array containing all values of the first array that are present in all other arrays
// array_diff() Returns an array containing all values from the first array that are not present in any of the other arrays

# indexing in mysql and types of indexing

// Primary Index - Created automatically when you define a PRIMARY KEY.
//                  Ensures unique and not null values.
//                 Only one primary index per table.

 // Unique Index - Ensures all values in the column are unique (NULLs allowed unless NOT NULL specified).

 // Regular (Non-Unique) Index  - Speeds up queries but allows duplicate values.

//Composite Index - Index on multiple columns. , Useful when queries filter by more than one column.

//Full-Text Index - Used for text searching in CHAR, VARCHAR, and TEXT columns. , Supports natural language search and boolean search.


# select and plucks

#  write a query for getting 6th highest score in the match table 
 
//SELECT score FROM match ORDER BY score DESC LIMIT 1 OFFSET 5;



# storage engines in mysql

# # # # # # # #  InnoDB (Default), Recommended) # # # # # # #  # # # # # # # 

 // Features:

// Transactions सपोर्ट करता है (COMMIT, ROLLBACK).
// Row-level locking (concurrent writes fast होते हैं).
// Foreign keys सपोर्ट करता है (relational integrity).
// Crash recovery strong.
// Use case: OLTP apps (जैसे e-commerce, banking).
// Best for: अधिकांश production apps.

# # # # # # # MyISAM  # # # # # # # # # # # # # # # # # # # # # # # # # # # # 

// Features:

// Table-level locking → concurrent writes slow.
// No transactions, no foreign keys.
// Simple structure, पढ़ने (read-heavy queries) में fast.
// Use case: जब ज़्यादा पढ़ना (read) हो और कम लिखना (write)।
// Not good for production (क्योंकि crash recovery कमजोर है)।

# # # # # # # # # # # # # # # Memory # # # # # # # # # # # # # # # # # # # # #

// Features:

// Data RAM में store होता है → super fast.
// Restart/reboot पर data loss.
// Use case: Temporary tables, caching, session store.

# # # # # # # # # # # # # # #  CSV # # # # # # # # # # # # # #  # # # # # # # # # # # # # # 

// Features:
// हर row को .csv file में store करता है (comma-separated).
// Index नहीं, सिर्फ data interchange.
// Use case: जब तुम्हें data import/export करना हो।

#Archive
#Federated
#Blackhole
# NDB (Clustered)
# TokuDB



// InnoDB ही सबसे best और recommended है, क्योंकि वो balanced है → Transactions, reliability, crash recovery, performance सब मिल जाता है।





#######################################################################################################################

######## abley sofy interview questions ########

# difference between session and cookies?

#COOKIES -  Stored on  User’s browser (client side)
#SIZE LIMIT - SMALL (usually 4kb max)
#Lifetime -  we can set expiry (example - 1 day . 1 year)
#VISIBLE TO USER - They can see / edit in browser


#SESSION Stored on a server side
#LIFETIME - Until browser is closed or session expires
#USED FOR.  Login sessions, shopping carts, secure data
#session_id() gets or sets the unique ID of the user's session

# What is json?   
//JSON stands for JavaScript Object Notation. It’s a lightweight format used to store and exchange data, 
especially between a server and a web application or between APIs. 
JSON is just data written in a format that both humans and computers can easily read.

# Difference between for loop and foreach loop?

// For loop - You know how many times to run the loop (index-based).  ,   
Index-based iteration Foreach loop - You want to loop through every item in an array, especially associative arrays. ,
   Array based iteration

########################################################################################################################

######## i matrix interview questions.  ##########
 // 1. difference between array_combine and array_merge with example?





 // 2. difference between array_push and array_pop with example?
    # ARRAY_PUSH - Adds one or more elements to the end of an array.
        $fruits = ['apple', 'banana'];
                    array_push($fruits, 'mango', 'orange');
                   //print_r($fruits);

    # ARRAY_POP - Removes the last element from an array and returns it.
        $fruits = ['apple', 'banana', 'mango'];
                    //$lastFruit = array_pop($fruits);
                   // echo $lastFruit;  // Output: mango
                    //print_r($fruits);  


 // 3. you have two array $first = ['a','b','c']; and $second = ['d','e'];  run single foreachloop 
   //set $first array value as key and $second array value as value.  like this ['a' => 'd', 'b' => 'e'] 
   //AND  result will be like ['a' => ['d','e'], ''b' => ['d','e'], 'c' => ['d','e']]

                    $first = ['a', 'b', 'c'];
                        $second = ['1', '2', '3'];
                        $result_r = [];
                        for ($i = 0; $i < count($first); $i++) {
                                $result_r[$first[$i]] = $second[$i];
                        }
                       // echo'<pre>';
                       // print_r($result_r);


 // 4. add new object or value like 1 after every value in the array.

                $original = [5, 10, 15];
                    $result = [];

                    foreach ($original as $val) {
                        $result[] = $val;
                        $result[] = 1;  // value to insert after each original element
                  }
                  echo'<pre>';
             print_r($result);
 // 5. difference between helper and constructor in laravel?
  # A helper is a global function used to perform common tasks like string manipulation, array handling, file paths, etc.
  # Helpers are called directly — they are not part of any class instance.

  # A constructor is a special method inside a class (usually a Controller or Service) that runs automatically when the class is initialized.




 // 6. all datatypes in ajax and types of results in ajax?
 # The dataType in jQuery AJAX refers to what kind of data you're expecting to receive from the server.
                # dataType  Description
                #text   Raw text (plain text)
                #html   HTML code (you can inject it into DOM)
                #json   JSON object (automatically parsed into JavaScript object)
                #script JavaScript code returned from the server and executed
                #xml    XML document
                #jsonp  JSON with padding (used for cross-domain requests)





 // 7. listener and observer in laravel?  

 // 8. multidimensional array example in single foreach loop?

 // 9. mysql query example with where condition . where  autoincrement value divisble by 20, limit 5, offest 100.
 # SELECT *  FROM your_table_name WHERE (id % 20) = 0 LIMIT 5 OFFSET 100;




 // 3. difference between array_shift and array_unshift with example?

  # array shift - removed 0th index element from the array and return it.
  //$fruits = ['apple', 'banana', 'cherry'];
         //   $removed = array_shift($fruits);
            //echo $removed; // Output: apple
  # array_unshift - added one or more than one value in the array 
           // $fruits = ['banana', 'cherry'];
           // array_unshift($fruits, 'apple');
            //print_r($fruits); 
// Output: ['apple', 'banana', 'cherry']          

 // 4. difference between array_slice and array_splice with example?

    # array_slice - Purpose: Extract a portion of the array without modifying the original array.
       // $colors = ['red', 'green', 'blue', 'yellow'];
       // $sliced = array_slice($colors, 1, 2);
        //print_r($sliced);
        // Output: ['green', 'blue']
       // print_r($colors);
        // Original array is unchanged: ['red', 'green', 'blue', 'yellow']

    # array_splice - Purpose: Remove or replace elements in the array, modifying the original array.
       // $colors = ['red', 'green', 'blue', 'yellow'];
        // Remove 2 elements starting at index 1, and replace them with 'black'
       // array_splice($colors, 1, 2, ['black']);
       // print_r($colors);
        // Output: ['red', 'black', 'yellow']





 // 5. difference between array_map and array_filter with example?
    # array_map - Applies a callback function to each element of the array and returns a new array.
        // $numbers = [1, 2, 3, 4];
        // $squared = array_map(function($num) {
        //     return $num * $num;
        // }, $numbers);
        // print_r($squared); // Output: [1, 4, 9, 16]

    # array_filter - Filters elements of the array using a callback function and returns a new array with elements that pass the test.
        // $numbers = [1, 2, 3, 4];
        // $even_numbers = array_filter($numbers, function($num) {
        //     return $num % 2 == 0;
        // });
        // print_r($even_numbers); // Output: [2, 4]

 // 6. difference between array_keys and array_values with example?

 //array_key =  Returns only the keys from an array
 //array_value =  Returns only the values from an array

 // 7. difference between array_count_values and array_unique with example?
 //array_count_values() Counts how many times each value appears in the array
//array_unique()    Removes duplicate values and returns an array with only unique values


// 8. difference between array_intersect and array_diff with example?

// array_intersect()    Returns an array containing all values of the first array that are present in all other arrays
// array_diff() Returns an array containing all values from the first array that are not present in any of the other arrays


// 9. difference between array_flip and array_reverse with example?

// array_flip() Swaps keys and values in an array
// array_reverse()  Reverses the order of elements in an array

// Example:
$original = ['a' => 'apple', 'b' => 'banana'];
$flipped = array_flip($original);
// print_r($flipped); // Output: ['apple' => 'a', 'banana' => 'b']
$reversed = array_reverse($original);
// print_r($reversed); // Output: ['b' => 'banana', 'a' => 'apple']



// 10. difference between array_rand and array_search with example?

// array_rand() Selects one or more random keys from an array
// array_search()   Searches for a value in an array and returns the corresponding key if found

// Example:
$fruits = ['apple', 'banana', 'cherry'];
// $random_key = array_rand($fruits);
// echo $fruits[$random_key]; // Output: Random fruit (e.g., 'banana')
// $key = array_search('banana', $fruits);
// if ($key !== false) {

// }


// 11. difference between array_sum and array_product with example?

// array_sum()  Calculates the sum of all values in an array
// array_product()  Calculates the product of all values in an array

// 12. difference between array_merge_recursive and array_replace with example?

// array_merge_recursive()  Merges two or more arrays recursively, combining values with the same keys into an array
// array_replace()  Replaces the values of the first array with the values from subsequent arrays, preserving keys
// Example:
$first = ['a' => 'apple', 'b' => 'banana'];
$second = ['b' => 'blueberry', 'c' => 'cherry'];
$merged_recursive = array_merge_recursive($first, $second);
// print_r($merged_recursive); // Output: ['a' => 'apple', 'b' => ['banana', 'blueberry'], 'c' => 'cherry']
$replaced = array_replace($first, $second);
// print_r($replaced); // Output: ['a' => 'apple', 'b' => 'blueberry', 'c' => 'cherry']


// 13. difference between array_chunk and array_pad with example?

// array_chunk()    Splits an array into chunks of a specified size
// array_pad()  Pads an array to a specified length with a given value
// Example:
$original = [1, 2, 3, 4, 5];
$chunked = array_chunk($original, 2);
// print_r($chunked); // Output: [[1, 2], [3, 4], [5]]
$pad = array_pad($original, 8, 0);
// print_r($pad); // Output: [1, 2, 3, 4, 5, 0, 0, 0]


// 14. difference between array_column and array_multisort with example?

// array_column()   Returns the values from a single column in a multi-dimensional array
// array_multisort()    Sorts multiple arrays or a multi-dimensional array by one or more columns
// Example:
$multi_array = [
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2, 'name' => 'Bob'],
    ['id' => 3, 'name' => 'Charlie']
];
$names = array_column($multi_array, 'name');
// print_r($names); // Output: ['Alice', 'Bob', 'Charlie']
$ids = array_column($multi_array, 'id');
// print_r($ids); // Output: [1, 2, 3]


// array_multisort example
$multi_array = [
    ['id' => 3, 'name' => 'Charlie'],
    ['id' => 1, 'name' => 'Alice'],
    ['id' => 2, 'name' => 'Bob']
];
$ids = array_column($multi_array, 'id');
$names = array_column($multi_array, 'name');
array_multisort($ids, SORT_ASC, $names, SORT_ASC, $multi_array);
// print_r($multi_array); // Output: Sorted by id and name


// 15. difference between array_fill and array_fill_keys with example?
// array_fill()         Fills an array with a specified value for a given range of keys
// array_fill_keys()    Fills an array with a specified value for a given set of keys
// Example:
$keys = [0, 1, 2];
$filled = array_fill(0, 3, 'default');
// print_r($filled); // Output: [0 => 'default', 1 => 'default', 2 => 'default']

$filled_keys = array_fill_keys($keys, 'default');
// print_r($filled_keys); // Output: [0 => 'default', 1 => 'default', 2 => 'default']


#######################################################################################################################


// #  you have two array $first = ['a','b','c']; and $second = ['d','e'];  
   run single foreachloop. set $first array value as key and $second array value as value.

# Add new object or value like 1 after every value in the array.

$original = [5, 10, 15];
$results = [];
