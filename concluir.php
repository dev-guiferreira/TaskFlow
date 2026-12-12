<?php
    require_once 'config/conexao.php';

    if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
        header('Location: index.php');
        exit();
    }

    $id = (int) $_GET['id'];

    $sql = "UPDATE tarefas SET status = 'Concluída' WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    header('Location: index.php');
    exit();
?>