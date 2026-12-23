<?php
/*if condition (1)
$person = "male";
$salary = 500;

if ($person == "male" && $salary >= 1000) {
    echo "This man is rich";
} elseif ($person == "male" && $salary < 1000) {
    echo "This man is poor";
} elseif ($person == "female" && $salary >= 1000) {
    echo "This woman is rich";
} elseif ($person == "female" && $salary < 1000) {
    echo "This woman is poor";
} else {
    echo "This is not a valid person";
}
    */

/*if condition  (2)*/
$person = "male";
$salary = 500;

if($person == "male"){
    $message = "male";
    if($salary < 100){
        $message .= " "."is poor";
    }else{
        $message .= " "."is rich";
    }
}else {
     $message = "female";
    if($salary < 100){
        $message .= " "."is poor";
    }else{
        $message .= " "."is rich";
    }
} 

echo $message;

/* trenary operator
$person = "male";
$salary = 500;

$status = ($salary >= 1000) ? "rich" : "poor";

$message = ($person == "male")? "This man is " . $status: (($person == "female")? "This woman is " . $status : "This is not a valid person");
echo $message;
*/

?>


