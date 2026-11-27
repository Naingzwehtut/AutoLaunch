
<?php


function emptyInputSignup($name, $email,  $number,$address, $pwd,$rpwd){
    $result;
    if (empty($name) ||empty($email) ||empty($number) ||empty($address) ||empty($pwd) ||empty($rpwd) ) {
                 $result = true;   
    }
     else{
                 $result = false;
     }
                 return $result;
}

function invalidPhone($number){
    $result;
    if (strlen($number) < 5) { 
                 $result = true;   
    }
     else{
                 $result = false;
     }
                 return $result;
}



function invalidEmail($email){
    $result;
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {//this return true if var is proper email(built in func)
                 $result = true;   
    }
     else{
                 $result = false;
     }
                 return $result;
}


function pwdMatch($pwd,$rpwd) {
    $result;
    if ($pwd !== $rpwd) {
                 $result = false;   
    }
     else{
                 $result = true;
     }
                 return $result;
}



function createUser($name,$email,$address,$pwd,$number){
require __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Store a hash, never the password itself
$pwd = hash_customer_password($pwd);



       //using prepare statement for preventing injection
       $sql = $conn->prepare("INSERT INTO customer (customer_fname,customer_email,customer_pwd,customer_phone,customer_address) VALUES (?,?,?,?,?)");
    
       $sql->bind_param('sssss',$name,$email,$pwd,$number,$address);
       $sql->execute();
     
    //after saving user data to database redirecting user to add page
    header("location: ../index.php?userSuccessfullycreated!loginNow");
    
       //last step closing connection
       $conn->close();
       $sql->close(); //closing prepare statement
    
    }
    