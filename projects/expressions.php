<?php
/* 

//lec 150 ==> expression
echo "welcom to php\n";

$name = "Laith";

echo "Hello ".$name ."\n";

$pizza = 3;
$slicesPerPizza = 8;
$totalSlices = $pizza * $slicesPerPizza;
echo "Total pizza slices: ". $totalSlices ."\n";

$isHungry = true;
echo "Hungry?";
echo $isHungry ?"yes":"no";
echo "\n";



// lec 151 & 152 ==> data types
//
//$isStudent =1;
//var_dump($isStudent , true , $isStudent === true); 
//
$scores = [85  ,(int) "95.5"] ;  
$total = $scores[0] + $scores[1];
var_dump($scores ,$total);
echo "the total is : ". $total . "\n";


// lec 153 ==>conditions 

$x = 10;
if($x > 5) {
    echo"x is greater than 5 \n";
}

$score = 85;
if($score >= 90) {
    echo "A";
}elseif ($score >= 80) {
    echo "B";
} elseif ($score >= 70) {
    echo "C";
} elseif ($score >= 60) {
    echo "D";
} else{
    echo "F";
}

$num =14;
if($num > 0) {
    if($num %2 == 0){
        echo "\n Positve even num\n";
    }else{
        echo "\n Positve odd num\n";
    }
}else{

}



// lec 154 ==> while loop

$sec = "magic";
$att = 0;
$maxAtt = 5;

while ($att < $maxAtt) {
    echo "Gueess the password : ";
    $guess = trim( fgets( STDIN));
    $att++;
    if($guess == $sec) {
        echo "Correct ! you unlocked the treaure ! \n";break;
    } elseif($maxAtt == $att) {
        echo "Out of attempts ! the treseaure remins locked \n";
    }else{
        echo "Wrong !! Try again .Attempt left :".
        ($maxAtt - $att) . "\n";
    }
}


// lec 155 ==> for loop
echo " Rocket  launch countdown : ";

for($i = 10 ; $i >0;$i--)  {
    echo $i . "...";
    if($i == 10) {echo "Lift off ";}
    sleep(0.2);
}



// lec 156 ==> do while 
do 
{
    $diceRoll = rand(1,6);
    echo "you rolled a $diceRoll\n ";
    if($diceRoll == 6){
        echo "you hit the jacpot !";
    }
    echo "Roll again ?(y/n)";
    $rollAgian = trim(fgets(STDIN));
}while ('y' == $rollAgian);



// lec 157 ==> foreach loop 

$basket = [
    "Apple"=> 3,
    "Banana"=> 4,
];

$total = 0;

foreach($basket as $item => $quantuty) {
    echo"$item :". $quantuty ."\n";
    $total += $quantuty;
}

echo "Total items : $total\n";



// lec 158 ==> switch statment 

echo "Enter your size (S / M / L / XL )\n";
$size = trim(fgets(STDIN));
switch($size){
    case "M":
    case "S":
        echo "Small or Medium size\n";
            break;
    
    case "L":
    case "XL":
        echo "Large or Extra Larg size\n";
            break;

    default:
        echo "Unknon size \n";
            break;  
}

if("M" == $size || "S" == $size){
     echo "Small or Medium size\n";
}elseif("L" == $size || "XL" == $size){
    echo "Large or Extra Larg size\n";
}else{
    echo "Unknon size \n";

}



//lec 159 ==> http error codes

$status = 200;

$message = match($status) {
    200 , 300 => 'Sucsses',
    400 , 404 , 500 => 'Error',
    default => 'Unknown status',
};

echo $message . "\n";



// lec 160 ==> require include

 $dpHost = 'localhost';
 $bduser = 'root';

 // include 'confing.php'; ==> in other file i will call it
 // require 'confing.php'; ==> it will crash if the file not found 
 echo "Database $dpHost : $bduser";


// lec 161 ==> basic of function 

function greet($name){
    return "Hello ".$name."!\n";
}
echo greet("laith");
echo greet("niga");


// lec 162 ==> optional function arguments

function greetWithTime($name , $time = "day") {
    return "Good  $time , $name \n";
}
echo greetWithTime("zonge");
echo greetWithTime("ligma" , "evening");


// lec 163 ==> types in function 

 declare(strict_types= 1);
function add(int $a , int $b):int{
    return $a + $b;
}
echo add(5 ,3 )."\n";
//echo add("5" ,3 )."\n";
var_dump( add((int) 5.4 ,3 ));


//lec 164 ==> variadic function arguments 

//function sum($numbers){
//    $sum = 0;
//    var_dump($numbers);
//    foreach ($numbers as $number) {
//        $sum += $number;
//    }
//    return $sum;
//}
//
//var_dump(sum([5 , 10 , 2 , 25 ]));


function introduceTeam($teamNmae , $members){
    echo "Team : $teamNmae \n";
    var_dump($members);
    echo "Members : " . implode(", ", $members)."\n";
}
// we should put this [] if we want to send more than 1 value
introduceTeam("A team" , ["laith" , "mr K"]);

$members = [ "laith" , "ahmad" , "ameer" ];

introduceTeam("B team",$members);



// lec 165 ==> anonymous function

$greet = function ($name){
    return "Hello, $name";   
};

echo $greet("laith");

$numbers = [1,2,3];
$squared = array_map(function ($n){
    return $n * $n;
},$numbers);

var_dump($numbers,$squared);

$message = "Bye";
$greet2 = function ($name)use($message){
    $message = $message . "!!";
    return " $message  , $name\n";   
};
echo $greet2("laith");
echo $message . "\n";



// lec 166 ==> references 

$person = "Ameer";
$client = &$person;

var_dump( $person , $client );

$person = "Awab";

var_dump( $person , $client );

$client = "diaa";

var_dump( $person , $client );



// lec 167 ==> passing the values by reff


//we dont use it for performance resons 
function doubleValue(int &$numbers): int{
    $numbers *= 2;
    return $numbers;
}

$original = 5;
doubleValue($original);
var_dump($original);



// lec 168 ==> performance test 

$largeArray = range(1 , 1_000_000);
$startTime = microtime(true);
$startMem = memory_get_usage();

//$out =[];

foreach($largeArray as $value) {
    $value = $value *2 ;
}

$endTime = microtime(true);
$endMem = memory_get_usage();
echo "Time". ($endTime - $startTime) ."seconds \n";
echo "Memory". round(($endMem - $startMem)/1024/1024)
 ."MBs \n";

 

// lec 169 ==> variable scope 

$superhero = "SuperMan";

function revealIdentity() {
    global $superhero;
    $message = "real name is Clark Kent\n";
    echo "$superhero $message ";
}

revealIdentity();

function countVisitors(){
    static $visitorCount = 0 ;
    $visitorCount ++;
    echo "Visitor #$visitorCount has arrived!\n";
}

countVisitors();
countVisitors();
countVisitors();



//lec 170 ==> null 

$abc = null;
$db = $abc ?? "default";


var_dump(
    
    null == null,
    null == false,
    null == 0,
    null == '',
    null == [],
    $abc,
    isset($abc),
    is_null($abc),
);



// lec 171 union types

declare(strict_types= 1);
function processInput(int|float|string $input){
    return match(true){
    is_int($input)=> "Integer". ($input * 2),
    is_float($input) => "Float". round($input , 2),
    is_string($input) => "String" . strtoupper($input),
    default => "Unknon type",
    };
}

$input = [42 , 3.12 , "Hello" , 7 , 2.834 , "World" ];
foreach($input as $input){
    echo processInput($input) . "\n";
}


// lec 172 ==> named func 
 
function greet(string $name , string $greeting = "Hello" , 
               bool $shout = false){
                $message = "$greeting , $name!";
                return $shout ? strtoupper($message) : $message;
               }

echo greet("laith") . "\n";
echo greet("laith" , "hi") . "\n";
echo greet("laith" , "hello" , true) ."\n";
echo greet(name: "ameer" ,shout:false) ."\n";



// lec 173 ==> arrow func

$numbers = [1,2,3,4,5];
$multiplier = 3;

$squared = array_map(function($n)use($multiplier){
    return $n * $multiplier;
},$numbers);

$squared2 = array_map(fn($n)
   => $n * $multiplier, $numbers);

var_dump($numbers,$squared,$squared2);


// lec 174 ==> pure fun

function add(int $a , int $b) : int {
    return $a + $b;
}

var_dump(add(1,2),add(1,3));

$total = 0;

function addToTotal($value){
    global $total;
    $total += $value;
    return $total;
}

var_dump(addToTotal(3),addToTotal(3));



// lec 175 ==> higher order fun

// $users = [
//     ['id'=>1 ,'name'=> 'Laith' , 'role' =>'admin'],
//     ['id'=>2 ,'name'=> 'Ameer' , 'role' =>'user'],
//     ['id'=>3 ,'name'=> 'Bob' , 'role' =>'admin'],
// ];
// 
// function createFilter($key , $value){
//     return fn($item)=>$item[$key]===$value;
// }
// 
// $isAdmin = createFilter('role','admin');
// $isLaith = createFilter('name','Laith');
// $admins = array_filter($users,$isAdmin);
// 
// 
// var_dump($admins);
// var_dump(array_filter($users , $isLaith));



// lec 176 ==> recursion fun

function factorial(int $n) : int {
    echo "$n\n";
    if($n === 0 || $n === 1 ){
        return 1;
    }
    return $n * factorial($n -1);
}

var_dump( factorial(5) );



// lec 177 ==> generator fun 

function countDown(int $start): Generator
{
    $result = [];
    for($i = $start ; $i > 0 ; $i--) {
        echo "Generating number ... \n";
        yield random_int(1,100);
    }
   
}

foreach (countDown(5) as $number){
    echo "Echoing number .. \n";
    echo "$number\n";
}



// lec 178 ==> strings 

$name = "laith";
echo"my name is $name\n";
echo'my name is $name\n'."\n";

$heredoc = <<<EOD
    welcom to my youtube chaneel 
    my name is ameer 
    and i love niggas
    $name\n\n\n
EOD;
 
$nowdoc = <<<'EOD'
    welcom to my youtube chaneel 
    my name is ameer 
    and i love niggas
    $name
EOD;

echo $heredoc;
echo $nowdoc;



//lec 179 ==> string 2 

$str = "Hello , home !";
//echo $str[0];
//echo $str[-1];
//
//echo substr($str,0,5);
//echo substr($str,5);
//
echo strtoupper($str);
echo strtolower($str);
echo ucfirst(strtolower($str));

$greeting = "Hello,  ".  "Nigga";
$greeting .= " How are you?";
echo $greeting;



// lec 180 ==> searching 

$haystack = "The niggest nigga in the plannet";

$pos = strpos($haystack,"nigga");

var_dump(str_replace("nigga",
"nigoooooss", $haystack));
var_dump($pos);



// lec 181 ==> formating string 

$name = "Laith";
$age = 30;
printf("&s is &d years old.", $name, $age);

$csv = "Apple , Banana , Cherrey";
$fruits = explode(" , ", $csv);
var_dump($fruits,
implode(" , ", $fruits));

$padded = str_pad("Hello", 10,
"-", STR_PAD_BOTH);
echo $padded ;

var_dump(trim("    Hello, laith!    "));

*/

// lec 182 ==> advance stuff 

$mb_string = "مرحبا انا زونجي";
var_dump(mb_strlen($mb_string));

$url = "https://www.google.com/";
var_dump(urlencode($url));
var_dump(urlencode(urlencode($url)));

$html = '<p> Hi to our collab this is great
<a href="#"></a></p>';

var_dump(htmlentities($html));








?>