<?php
    require_once 'config/conexao.php';

    $sql = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalTarefas = count($tarefas);
    $pendentes = 0;
    $emAndamento = 0;
    $concluidas = 0;

    foreach ($tarefas as $tarefa) {
        if ($tarefa["status"] === "Pendente") {
            $pendentes++;
        } elseif ($tarefa["status"] === "Em andamento") {
            $emAndamento++;
        } elseif ($tarefa["status"] === "Concluída") {
            $concluidas++;
        }
    }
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
                    <li><a href="index.php" class="ativo">Dashboard</a></li>
                    <br>
                    <li><a href="tarefas.php">Tarefas</a></li>
                    <br>
                    <li><a href="sobre.php">Sobre</a></li>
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
                <div class="card card-total">
                    <div class="card-topo">
                        <h3>Total de tarefas</h3>
                    </div>
                    <p class="card-valor"><?= $totalTarefas ?></p>
                </div>
                <div class="card card-pendente">
                    <div class="card-topo">
                        <h3>Pendentes</h3>
                    </div>
                    <p class="card-valor"><?= $pendentes ?></p>
                </div>
                <div class="card card-andamento">
                    <div class="card-topo">
                        <h3>Em andamento</h3>
                    </div>
                    <p class="card-valor"><?= $emAndamento ?></p>
                </div>
                <div class="card card-concluida">
                    <div class="card-topo">
                        <h3>Concluídas</h3>
                    </div>
                    <p class="card-valor"><?= $concluidas ?></p>
                </div>
            </section>
            <section class="formulario">
                <h2>Adicionar nova tarefa</h2>
                <form method="POST" action="cadastrar.php">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao" placeholder="Digite a descrição da tarefa" required></textarea>
                    <div class="campos">
                        <div>
                            <label for="prioridade">Prioridade:</label>
                            <select id="prioridade" name="prioridade" required>
                                <option value="Baixa">Baixa</option>
                                <option value="Média" selected>Média</option>
                                <option value="Alta">Alta</option>
                            </select>
                        </div>
                        <div>
                            <label for="data_prazo">Prazo:</label>
                            <input type="date" id="data_prazo" name="data_prazo">
                        </div>
                    </div>
                    <button type="submit">Adicionar tarefa</button>
                </form>
            </section>
            <section class="tarefas">
                <h2>Minhas tarefas</h2>
                <?php if (count($tarefas) > 0): ?>
                    <?php foreach ($tarefas as $tarefa): ?>
                        <?php
                            $classePrioridade = match ($tarefa["prioridade"]) {
                                "Alta" => "alta",
                                "Média" => "media",
                                "Baixa" => "baixa",
                                default => "media"
                            };
                        ?>
                        <div class="tarefa">
                            <div>
                                <h3><?= htmlspecialchars($tarefa["titulo"]) ?></h3>
                                <p><?= htmlspecialchars($tarefa["descricao"] ?? "") ?></p>
                                <a href="editar.php?id=<?= (int) $tarefa['id'] ?>">Editar</a>
                                <a href="excluir.php?id=<?= (int) $tarefa['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</a>
                                <small>
                                    Prazo:
                                    <?= !empty($tarefa["data_prazo"])
                                        ? date("d/m/Y", strtotime($tarefa["data_prazo"]))
                                        : "Não definido" ?>
                                </small>
                            </div>
                            <span class="prioridade <?= $classePrioridade ?>">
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
