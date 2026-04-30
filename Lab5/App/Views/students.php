<?php

include "includes/forms.php";

include 'includes/header.php';

if (count($students) > 0) {
    echo "<h2>Students</h2>";
}

if (isset($students)) {
    foreach ($students as $student) {
        echo "<div class='row'>" . update_form($student) . delete_form($student['id']) . "</div>";
    }
}
echo "<h2>Add New Student</h2>";
echo "<div class='form-new'>" . create_form() . "</div>";

include('includes/footer.php');

?>