<?php
try
{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    deleteQuestion($pdo, $_POST['id']);

    header('location: index.php');
    exit();
}
catch (PDOException $e)
{
    $title  = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();

    include 'templates/layout.html.php';
}
