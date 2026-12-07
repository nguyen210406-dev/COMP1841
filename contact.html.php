<h2>Contact us</h2>

<?php if (!empty($errors)): ?>
<div class="errors" role="alert">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="" method="post">
    <label for="name">Your name:</label>
    <input type="text" id="name" name="name" value="<?=htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="email">Your email:</label>
    <input type="email" id="email" name="email" value="<?=htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8')?>" required>

    <label for="message">Message:</label>
    <textarea id="message" name="message" rows="5" cols="40" required><?=htmlspecialchars($old['message'], ENT_QUOTES, 'UTF-8')?></textarea>

    <input type="submit" value="Send">
</form>
