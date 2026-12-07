<?php
try
{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    if (isset($_POST['moduleName']))    // add form
    {
        insertModule($pdo, $_POST['moduleName']);
        header('location: modules.php');
        exit();
    }
    if (isset($_POST['delete']))        // delete button
    {
        deleteModule($pdo, $_POST['delete']);
        header('location: modules.php');
        exit();
    }

    $modules = allModules($pdo);
    $title   = 'Manage modules';

    ob_start();
    include 'templates/modules.html.php';
    $output = ob_get_clean();
}
catch (PDOException $e)
{
    $title = 'An error has occurred';
    if ($e->getCode() === '23000')      // foreign key: module still has questions
    {
        $output = 'This module still has questions, so it cannot be deleted. <a href="modules.php">Back</a>';
    }
    else
    {
        $output = 'Database error: ' . $e->getMessage();
    }
}

include 'templates/layout.html.php';
