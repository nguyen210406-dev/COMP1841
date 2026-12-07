<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title><?=$title?></title>
</head>
<body>
    <a class="skip" href="#content">Skip to main content</a>
    <header><h1>Student Q&amp;A Forum</h1></header>
    <nav aria-label="Main navigation">
        <a href="index.php">Questions</a>
        <a href="addquestion.php">Ask a question</a>
        <a href="contact.php">Contact us</a>
        <a href="admin/index.php">Admin</a>
    </nav>
    <main id="content"><?=$output?></main>
    <footer>&copy; Student Q&amp;A Forum 2026</footer>
</body>
</html>
