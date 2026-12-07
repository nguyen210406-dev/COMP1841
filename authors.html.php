<h2>Manage authors</h2>
<div class="table-wrap">
<table>
    <tr><th>Name</th><th>Email</th><th></th></tr>
    <?php foreach ($authors as $author): ?>
    <tr>
        <td><?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?></td>
        <td><?=htmlspecialchars($author['email'], ENT_QUOTES, 'UTF-8')?></td>
        <td>
            <form class="inline" action="" method="post">
                <input type="hidden" name="delete" value="<?=$author['id']?>">
                <input type="submit" value="Delete">
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<p>Deleting an author also deletes all of their questions.</p>

<h3>Add an author</h3>
<form action="" method="post">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" required>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <input type="submit" value="Add">
</form>
