<?php

require '../assets/class/database.class.php';
require '../assets/class/function.class.php';

if ($_POST) {

    $post = $_POST;

    // Checking if all required fields have values
    if (!empty($post['resume_id']) && !empty($post['font'])) {

        $font = $db->real_escape_string($post['font']); 
        $resume_id = (int)$post['resume_id']; // to avoid SQL injection

        // ✅ FIXED: Added space after SET
        $query  = "UPDATE resumes SET ";
        $query .= "font = '$font' ";
        $query .= "WHERE id = $resume_id";

        $db->query($query); // execute query

        // Optional redirect (you can comment it out if needed)
        // $fn->redirect('../updateresume.php?resume=' . $post['slug']);
    }
} 
?>
