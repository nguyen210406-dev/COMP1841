<form action="" method="post">
    <input type="hidden" name="id" value="<?=$question['id']?>">

    <label for="questiontext">Edit the question:</label>
    <textarea id="questiontext" name="questiontext" rows="4" cols="40" required><?=htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8')?></textarea>

    <label for="modules">Module:</label>
    <select name="modules" id="modules" required>
        <?php foreach ($modules as $module): ?>
            <option value="<?=$module['id']?>" <?=($module['id'] == $question['moduleid']) ? 'selected' : ''?>>
                <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="submit" value="Save">
</form>
