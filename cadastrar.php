<?php
    require_once 'config/conexao.php';

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $titulo = trim($_POST["titulo"] ?? "");
        $descricao = trim($_POST["descricao"] ?? "");
        $prioridade = $_POST["prioridade"] ?? "Média";
        $data_prazo = $_POST["data_prazo"] ?? null;

        $prioridadesValidas = ["Baixa", "Média", "Alta"];

        if($titulo == ""){
            die("O título da tarefa é obrigatório.");
        }

        if(!in_array($prioridade, $prioridadesValidas, true)){
            die("prioridade inválida.");
        }

        if($data_prazo == ""){
            $data_prazo = null;
        }

        $sql = "INSERT INTO tarefas
                (titulo, descricao, prioridade, data_prazo)
                VALUES
                (:titulo, :descricao, :prioridade, :data_prazo)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":titulo" => $titulo,
            ":descricao" => $descricao,
            ":prioridade" => $prioridade,
            ':data_prazo' => $data_prazo
        ]);

        header("Location: index.php");
        exit;
    }else{
        header("Location: index.php");
        exit;
    }
?>