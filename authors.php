<?php
try
{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    if (isset($_POST['name']))          // add form
    {
        insertAuthor($pdo, $_POST['name'], $_POST['email']);
        header('location: authors.php');
        exit();
    }
    if (isset($_POST['delete']))        // delete button
    {
        deleteAuthor($pdo, $_POST['delete']);
        header('location: authors.php');
        exit();
    }

    $authors = allAuthors($pdo);
    $title   = 'Manage authors';

    ob_start();
    include 'templates/authors.html.php';
    $output = ob_get_clean();
}
catch (PDOException $e)
{
    $title  = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
