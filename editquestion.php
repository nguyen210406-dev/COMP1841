<?php
try
{
    include '../includes/DatabaseConnection.php';
    include '../includes/DatabaseFunctions.php';

    if (isset($_POST['questiontext']) && trim($_POST['questiontext']) !== '' && $_POST['modules'] !== '')
    {
        updateQuestion($pdo, $_POST['id'], trim($_POST['questiontext']), $_POST['modules']);
        header('location: index.php');
        exit();
    }
    else
    {
        $question = getQuestion($pdo, $_POST['id'] ?? $_GET['id']);
        $modules  = allModules($pdo);
        $title    = 'Edit question';

        ob_start();
        include 'templates/editquestion.html.php';
        $output = ob_get_clean();
    }
}
catch (PDOException $e)
{
    $title  = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
