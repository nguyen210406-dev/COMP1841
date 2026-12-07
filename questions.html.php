<p><?=count($questions)?> questions have been asked.</p>

<?php foreach ($questions as $question): ?>
<blockquote>
    <p>
        <?=htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8')?>
        <?php if ($question['image']): ?>
            <br>
            <img src="images/<?=htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>"
                 alt="Screenshot attached to the question: <?=htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8')?>">
        <?php endif; ?>
        <br>
        Module: <?=htmlspecialchars($question['moduleName'], ENT_QUOTES, 'UTF-8')?>
        <br>
        (by <a href="mailto:<?=htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8')?></a>
        on <?=date('d/m/Y', strtotime($question['questiondate']))?>)
    </p>
</blockquote>
<?php endforeach; ?>
