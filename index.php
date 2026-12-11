<?php
    require_once 'config/conexao.php';

    $sql = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="container">
    <aside class="sidebar">
        <h2>TaskFlow</h2>
        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <br>
                <li><a href="tarefas.php">Tarefas</a></li>
                <br>
                <li><a href="sobre.php">Concluídas</a></li>
            </ul>   
        </nav>
    </aside>
    <main class="conteudo">
        <header>
            <div>
                <h1>Dashboard</h1>
                <p>Organize suas tarefas de forma eficiente</p>
            </div>
        </header>
        <section class="estatisticas">
            <div class="card">
                <h3>Total de Tarefas</h3>
                <p></p>
            </div>
            <div class="card">
                <h3>Tarefas Pendentes</h3>
                <p>0</p>
            </div>
            <div class="card">
                <h3>Tarefas Concluídas</h3>
                <p>0</p>
            </div>
        </section>
        <section class="formularios">
            <h2>Adicionar nova tareda</h2>

            <form method="POST" action="cadastrar.php">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>
                <br>
                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao" placeholder="Digite a descrição da tarefa" required></textarea>
                <br>
                <div class="campos">
                    <div>
                        <label for="prioridade">Prioridade:</label>
                        <select id="prioridade" name="prioridade" required>
                            <option value="Baixa">Baixa</option>
                            <option value="Média">Média</option>
                            <option value="Alta">Alta</option>
                        </select>
                    </div>
                    <div>
                        <label for="data_prazo">Prazo: </label>
                        <input type="date" id="data_prazo" name="data_prazo" required>
                    </div>
                </div>
                <button type="submit">Adicionar Tarefa</button>
            </form>
        </section>

        
    <section class="tarefas">

        <h2>Minhas tarefas</h2>
        
        <?php if (count($tarefas) > 0): ?>
            <?php foreach ($tarefas as $tarefa): ?>
                <div class="tarefa">
                    <div>
                        <h3><?= htmlspecialchars($tarefa["titulo"]) ?></h3>
                        <p><?= htmlspecialchars($tarefa["descricao"] ?? "") ?></p>
                        <small>
                            Prazo:
                            <?= $tarefa["data_prazo"] 
                                ? date("d/m/Y", strtotime($tarefa["data_prazo"]))
                                : "Não definido" ?>
                        </small>
                    </div>
                    <span class="prioridade <?= strtolower($tarefa["prioridade"]) ?>">
                        <?= htmlspecialchars($tarefa["prioridade"]) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma tarefa cadastrada ainda.</p>
        <?php endif; ?>

    </section>

    </main>
    </div>
</body>
</html>