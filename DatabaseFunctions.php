<?php
// Shared helper: prepare + execute. $parameters is e.g. [':id' => 5]
function query($pdo, $sql, $parameters = [])
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameters);
    return $stmt;
}

// ---------- Questions ----------
function allQuestions($pdo)
{
    $sql = 'SELECT question.id, question.questiontext, question.questiondate, question.image,
                   author.`name`, author.email, module.moduleName
            FROM question
            INNER JOIN author ON question.authorid = author.id
            INNER JOIN module ON question.moduleid = module.id
            ORDER BY question.questiondate DESC, question.id DESC';
    return query($pdo, $sql)->fetchAll();
}

function getQuestion($pdo, $id)
{
    return query($pdo, 'SELECT * FROM question WHERE id = :id', [':id' => $id])->fetch();
}

function insertQuestion($pdo, $text, $image, $authorid, $moduleid)
{
    $sql = 'INSERT INTO question (questiontext, questiondate, image, authorid, moduleid)
            VALUES (:text, CURDATE(), :image, :authorid, :moduleid)';
    query($pdo, $sql, [':text' => $text, ':image' => $image, ':authorid' => $authorid, ':moduleid' => $moduleid]);
}

function updateQuestion($pdo, $id, $text, $moduleid)
{
    $sql = 'UPDATE question SET questiontext = :text, moduleid = :moduleid WHERE id = :id';
    query($pdo, $sql, [':text' => $text, ':moduleid' => $moduleid, ':id' => $id]);
}

function deleteQuestion($pdo, $id)
{
    query($pdo, 'DELETE FROM question WHERE id = :id', [':id' => $id]);
}

// ---------- Authors ----------
function allAuthors($pdo)
{
    return query($pdo, 'SELECT * FROM author ORDER BY `name`')->fetchAll();
}

function insertAuthor($pdo, $name, $email)
{
    query($pdo, 'INSERT INTO author (`name`, email) VALUES (:name, :email)',
          [':name' => $name, ':email' => $email]);
}

function deleteAuthor($pdo, $id)
{
    query($pdo, 'DELETE FROM author WHERE id = :id', [':id' => $id]);
}

// ---------- Modules ----------
function allModules($pdo)
{
    return query($pdo, 'SELECT * FROM module ORDER BY moduleName')->fetchAll();
}

function insertModule($pdo, $name)
{
    query($pdo, 'INSERT INTO module (moduleName) VALUES (:name)', [':name' => $name]);
}

function deleteModule($pdo, $id)
{
    query($pdo, 'DELETE FROM module WHERE id = :id', [':id' => $id]);
}
