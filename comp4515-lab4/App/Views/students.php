<?php

include(__DIR__ . '/includes/header.php');

?>

<h2>Students List</h2>

<?php foreach ($students as $student): ?>
    <p>
        <strong><?php echo $student['name']; ?></strong><br>
        <?php echo $student['email']; ?>
    </p>
<?php endforeach; ?>

<?php include(__DIR__ . '/includes/footer.php'); ?>