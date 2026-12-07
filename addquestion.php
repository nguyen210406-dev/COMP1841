<?php
try
{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php';

    $errors = [];
    $old    = ['questiontext' => '', 'authors' => '', 'modules' => ''];

    if (isset($_POST['questiontext']))
    {
        $old = [
            'questiontext' => trim($_POST['questiontext']),
            'authors'      => $_POST['authors'] ?? '',
            'modules'      => $_POST['modules'] ?? ''
        ];

        // ---- server-side validation ----
        if ($old['questiontext'] === '')
        {
            $errors[] = 'Please type your question.';
        }
        if ($old['authors'] === '')
        {
            $errors[] = 'Please select an author.';
        }
        if ($old['modules'] === '')
        {
            $errors[] = 'Please select a module.';
        }

        // ---- optional image upload ----
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE)
        {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK || $_FILES['image']['size'] > 2 * 1024 * 1024)
            {
                $errors[] = 'The image could not be uploaded (maximum size is 2 MB).';
            }
            elseif (!in_array($ext, $allowed) || getimagesize($_FILES['image']['tmp_name']) === false)
            {
                $errors[] = 'The image must be a JPG, PNG or GIF file.';
            }
            elseif (!$errors)
            {
                $image = uniqid() . '.' . $ext;   // unique name so files never overwrite each other
                move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $image);
            }
        }

        if (!$errors)
        {
            insertQuestion($pdo, $old['questiontext'], $image, $old['authors'], $old['modules']);
            header('location: index.php');
            exit();
        }
    }

    $authors = allAuthors($pdo);
    $modules = allModules($pdo);
    $title   = 'Ask a question';

    ob_start();
    include 'templates/addquestion.html.php';
    $output = ob_get_clean();
}
catch (PDOException $e)
{
    $title  = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
