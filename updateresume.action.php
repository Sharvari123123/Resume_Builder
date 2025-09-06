<?php

require '../assets/class/database.class.php';
require '../assets/class/function.class.php';

if ($_POST) {
    $post = $_POST;

    // Checking if all required fields have values
    if (
        $post['id'] && $post['slug'] &&
        $post['full_name'] && $post['email_id'] &&
        $post['objective'] && $post['mobile_no'] &&
        $post['dob'] && $post['religion'] &&
        $post['nationality'] && $post['marital_status'] &&
        $post['hobbies'] && $post['languages'] &&
        $post['address']
    ) {
        $columns = '';

        $post2 = $post;
        unset($post2['id'], $post2['slug']);

        foreach ($post2 as $index => $value) {
            $value = $db->real_escape_string($value);
            $columns .= "$index='$value', ";
        }

        // Removing the last comma and space from the column string
        $columns = rtrim($columns, ', ');

        // Final update query
        $query = "UPDATE resumes SET $columns, updated_at=" . time() . " WHERE id={$post['id']} AND slug='{$post['slug']}'";

        try {
            if ($db->query($query)) {
                $fn->setAlert('Resume Updated!');
            } else {
                $fn->setError('Error updating resume: ' . $db->error);
            }
        } catch (Exception $error) {
            $fn->setError($error->getMessage());
        }
    } else {
        $fn->setError('Please fill all the credentials!');
    }

    $fn->redirect('../updateresume.php?resume=' . $post['slug']);
} else {
    $fn->redirect('../updateresume.php?resume=' . $post['slug']);
}
?>
