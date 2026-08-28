<?php
require_once('config.php');

// PDOクラスのインスタンス化
function connectPdo()
{
    try {
        return new PDO(DSN, DB_USER, DB_PASSWORD);
    } catch (PDOException $e) {
        echo $e->getMessage();
        exit();
    }
}

// 新規作成処理
function createTodoData($todoText)
{
    $dbh = connectPdo();
    $sql = 'INSERT INTO todos (content) VALUES (:todoText)'; 
    $stmt = $dbh->prepare($sql); 
    $stmt->bindValue(':todoText', $todoText, PDO::PARAM_STR); 
    $stmt->execute(); 
}

function getAllRecords()
{
    $dbh = connectPdo();
    $sql = 'SELECT * FROM todos WHERE deleted_at IS NULL';
    $query = $dbh->query($sql);
    // var_dump($query->fetchAll());
    // exit;
    return $dbh->query($sql)->fetchAll();
    
}
function updateTodoData($post)
{
    $dbh = connectPdo();
    $sql = 'UPDATE todos SET content = :todoText WHERE id = :id'; 
    $stmt = $dbh->prepare($sql); 
    $stmt->bindValue(':todoText', $post['content'], PDO::PARAM_STR); 
    $stmt->bindValue(':id', (int) $post['id'], PDO::PARAM_INT); 
    $stmt->execute(); 
}
function getTodoTextById($id)
{
    $dbh = connectPdo();

    $sql = 'SELECT content FROM todos WHERE id = :id';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
    $stmt->execute();

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    return $data['content'];
}
function deleteTodoData($id)
{
    $dbh = connectPdo();
    $now = date('Y-m-d H:i:s');

    $sql = 'UPDATE todos SET deleted_at = :now WHERE id = :id';
    $stmt = $dbh->prepare($sql);
    $stmt->bindValue(':now', $now, PDO::PARAM_STR);
    $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
    $stmt->execute();
}
