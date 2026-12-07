<?php
$title  = 'Contact us';
$errors = [];
$old    = ['name' => '', 'email' => '', 'message' => ''];

if (isset($_POST['email'], $_POST['message']))
{
    $old = [
        'name'    => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email']),
        'message' => trim($_POST['message'])
    ];

    // ---- server-side validation ----
    if ($old['name'] === '')
    {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))
    {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($old['message'] === '')
    {
        $errors[] = 'Please enter a message.';
    }

    if (!$errors)
    {
        $to      = 'nguyen210406@gmail.com';   
        $subject = 'Forum enquiry from ' . str_replace(["\r", "\n"], ' ', $old['name']);
        $headers = 'From: ' . str_replace(["\r", "\n"], '', $old['email']);

        if (mail($to, $subject, $old['message'], $headers))
        {
            $output = 'Thank you, your message has been sent.';
        }
        else
        {
            $output = 'Sorry, the message could not be sent. Check your mail settings.';
        }
    }
}

if (!isset($output))
{
    ob_start();
    include 'templates/contact.html.php';
    $output = ob_get_clean();
}

include 'templates/layout.html.php';
