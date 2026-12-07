<?php if (!empty($errors)): ?>
<div class="errors" role="alert">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data">
    <label for="questiontext">Type your question here:</label>
    <textarea id="questiontext" name="questiontext" rows="4" cols="40" required><?=htmlspecialchars($old['questiontext'], ENT_QUOTES, 'UTF-8')?></textarea>

    <label for="authors">Author:</label>
    <select name="authors" id="authors" required>
        <option value="">Select an author</option>
        <?php foreach ($authors as $author): ?>
            <option value="<?=$author['id']?>" <?=($author['id'] == $old['authors']) ? 'selected' : ''?>><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>

    <label for="modules">Module:</label>
    <select name="modules" id="modules" required>
        <option value="">Select a module</option>
        <?php foreach ($modules as $module): ?>
            <option value="<?=$module['id']?>" <?=($module['id'] == $old['modules']) ? 'selected' : ''?>><?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?></option>
        <?php endforeach; ?>
    </select>

    <label for="image">Screenshot (optional - JPG, PNG or GIF, max 2 MB):</label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif">

    <input type="submit" value="Add">
</form>
