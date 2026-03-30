<?php 

 $firstname = $_POST['firstname'] ?? '';
    $lastname  = $_POST['lastname'] ?? '';
    $email     = $_POST['email'] ?? '';

$errors = [
    'firstnameError' => ' ',
    'lastnameError' => ' ',
    'emailError' => ' ',
];


if (isset($_POST['submit'])) {




  //echo $firstName .' '.  $lastName .' '. $email;


  // هنا عندك تحقق الاسم الاول 
if (empty($firstname)){

$errors['firstnameError']  = "يرجى ادخال الاسم الاول" ;

}
 

//وهنا عندك تحقق الاسم الثاني
if (empty($lastname)){

$errors['lastnameError'] = "يرجى ادخال الاسم الاخير";

}
 


//وهنا عندك تحقق الايميل
//تنبيه الايميل عنده تحققين
if(empty($email)){
   $errors ['emailError'] =  "يرجى ادخال  الايميل";
    

}


elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
   $errors ['emailError']  =  "يرجى ادخال ايميل صحيح";
    

}
// هذا تحقق اذا مافيه خطاء 

if(!array_filter($errors)){
    
 $firstname = mysqli_real_escape_string($conn,$_POST['firstname'] ?? '');
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname'] ?? ''); 
    $email    = mysqli_real_escape_string($conn,  $_POST['email'] ?? '');
$sql ="INSERT INTO users (firstname,lastname,email) VALUES ('$firstname','$lastname','$email')" ;



if(mysqli_query($conn,$sql)){
    header('location: index.php');
}
    
    
else{
    echo" خطـأ" . (mysqli_error($conn));
}


}
//هذي عمليه الارسال



}



/*

 $firstname = mysqli_real_escape_string($conn,$_POST['firstname'] ?? '');
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname'] ?? ''); 
    $email    = mysqli_real_escape_string($conn,  $_POST['email'] ?? '');
$sql ="INSERT INTO users (firstname,lastname,email) VALUES ('$firstname','$lastname','$email')" ;

*/
?>