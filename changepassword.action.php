<?php
require '../assets/class/database.class.php';
require '../assets/class/function.class.php';

 if($_POST){

   $post=$_POST;

     if($post['password']){
 
       $password = $db->real_escape_string($post['password']);

        $email=$fn->getSession('email');
   
       $db->query("UPDATE users SET password='$password' WHERE email_id='$email'");

        $fn->setAlert('Password is Changed !');
        $fn->redirect('../login.php');

  
        }else{
           $fn->setError('Please enter your new Password');
            $fn->redirect('../change-password.php');
           }

}else{
   
    $fn->redirect('../change-password.php');
}



?>