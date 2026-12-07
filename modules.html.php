<h2>Manage modules</h2>
<div class="table-wrap">
<table>
    <tr><th>Module</th><th></th></tr>
    <?php foreach ($modules as $module): ?>
    <tr>
        <td><?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8')?></td>
        <td>
            <form class="inline" action="" method="post">
                <input type="hidden" name="delete" value="<?=$module['id']?>">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<p>A module that still has questions cannot be deleted.</p>

<h3>Add a module</h3>
<form action="" method="post">
    <label for="moduleName">Module name:</label>
    <input type="text" id="moduleName" name="moduleName" required>
    <input type="submit" value="Add">
</form>
