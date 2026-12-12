<?php 
    require_once 'config/conexao.php';

    if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
        header('Location: index.php');
        exit();
    }

    $id = (int) $_GET['id'];

    $sql = "SELECT * FROM tarefas WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $tarefa = $stmt->fetch();

    if(!$tarefa){
        die('Tarefa não encontrada.');
        exit();
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $titulo = trim($_POST['titulo'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $prioridade = trim($_POST['prioridade'] ?? 'Média');
        $status = trim($_POST['status'] ?? 'Pendente');
        $data_prazo = trim($_POST['data_prazo'] ?? null);
    
        $prioridadesValidas = ['Baixa', 'Média', 'Alta'];
        $statusValidos = ['Pendente', 'Em andamento', 'Concluída'];
        
        if($titulo == ''){
            die('O título é obrigatório...');
        }

        if(!in_array($prioridade, $prioridadesValidas, true)){
            die('Prioridade inválida...');
        }

        if(!in_array($status, $statusValidos, true)){
            die('Status inválido...');  
        }

        if($data_prazo == ''){
            $data_prazo = null;
        }

        $sql = "UPDATE tarefas SET 
            titulo = :titulo,
            descricao = :descricao,
            prioridade = :prioridade,
            status = :status,
            data_prazo = :data_prazo
            WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo' => $titulo,
                ':descricao' => $descricao,
                ':prioridade' => $prioridade,
                ':status' => $status,
                ':data_prazo' => $data_prazo,
                ':id' => $id
            ]);

            header('Location: index.php');
            exit();
        }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar tarefa - TaskFlow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Editar tarefa</h1>

    <form method="POST">

        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo"
            value="<?= htmlspecialchars($tarefa["titulo"]) ?>" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao"><?= htmlspecialchars($tarefa["descricao"] ?? "") ?></textarea>

        <label for="prioridade">Prioridade:</label>
        <select name="prioridade" id="prioridade">
            <option value="Baixa" <?= $tarefa["prioridade"] === "Baixa" ? "selected" : "" ?>>Baixa</option>
            <option value="Média" <?= $tarefa["prioridade"] === "Média" ? "selected" : "" ?>>Média</option>
            <option value="Alta" <?= $tarefa["prioridade"] === "Alta" ? "selected" : "" ?>>Alta</option>
        </select>

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="Pendente" <?= $tarefa["status"] === "Pendente" ? "selected" : "" ?>>Pendente</option>
            <option value="Em andamento" <?= $tarefa["status"] === "Em andamento" ? "selected" : "" ?>>Em andamento</option>
            <option value="Concluída" <?= $tarefa["status"] === "Concluída" ? "selected" : "" ?>>Concluída</option>
        </select>

        <label for="data_prazo">Data de prazo:</label>
        <input type="date" id="data_prazo" name="data_prazo"
            value="<?= htmlspecialchars($tarefa["data_prazo"] ?? "") ?>">

        <button type="submit">Salvar alterações</button>

        <a href="index.php">Cancelar</a>

    </form>

</body>
</html>