<?php
//Sessão
session_start();

// (Banco de dados) OBS: Pesquisei no youtube e usei a I.a PARA APRENDER 
$banco_questoes = [
    1 => [
        "titulo" => "Quem é o aluno mais esperto da sala ?",
        "opcoes" => ["A" => "Matheus Santos", "B" => "Brenno", "C" => "Luccas", "D" => "Pc Gamer"],
        "correta" => "B"
    ],
    2 => [
        "titulo" => "Quem é o aluno com mais aura ?",
        "opcoes" => ["A" => "Hazze", "B" => "Dandara", "C" => "Pc Gamer", "D" => "Alonso"],
        "correta" => "A"
    ],
    3 => [
        "titulo" => "Qual é a melhor matéria de todas ?",
        "opcoes" => ["A" => "PW 2", "B" => "Ed Física", "C" => "Matematica", "D" => "Banco de dados"],
        "correta" => "A" // Eu só falo verdade 👌😘
    ],
    4 => [
        "titulo" => "Quem é o melhor professor ?",
        "opcoes" => ["A" => "J.a", "B" => "Amauri", "C" => "Grace", "D" => "Matheus Calixto"],
        "correta" => "D" // (●'◡'●)(●'◡'●)
    ],
    5 => [
        "titulo" => "Quem é o aluno mais forte da sala ?",
        "opcoes" => ["A" => "Kaio", "B" => "Levi", "C" => "Matheus Santos", "D" => "Pedro"],
        "correta" => "C"
    ],
    6 => [
        "titulo" => "Quem é o professor com mais AURA ?",
        "opcoes" => ["A" => "Matheus Calixto", "B" => "Celso", "C" => "Wilians", "D" => "Amauri"],
        "correta" => "B"
    ],
    7 => [
        "titulo" => "Quem é o aluno mais entrosa da sala ?",
        "opcoes" => ["A" => "Lucas Lorena", "B" => "Ricard", "C" => "Pedro", "D" => "Marco"],
        "correta" => "B"
    ],
    8 => [
        "titulo" => "Quem é o melhor jogador da sala ?",
        "opcoes" => ["A" => "Matheus Santos ", "B" => "Matheus Higa", "C" => "Levi", "D" => "Kaua"],
        "correta" => "B"
    ],
    9 => [
        "titulo" => "Quem é o aluno que da vontade de mandar ficar quieto, sempre QUE COMEÇA A GRITAR ?",
        "opcoes" => ["A" => "Talita", "B" => "Lucas Lorena", "C" => "Dandara", "D" => "Ricard"],
        "correta" => "C"
    ],
    10 => [
        "titulo" => "Quem é o aluno mais estiloso da sala ?",
        "opcoes" => ["A" => "Matheus Higa", "B" => "Talita", "C" => "Levi", "D" => "Kaua"],
        "correta" => "B"
    ]
];

//  Reinica o Quiz 
if (isset($_GET['reiniciar'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Se o usuario não colocar o nome, o Quiz não irá funcionar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $_SESSION['player_name'] = htmlspecialchars($_POST['username']);
    $_SESSION['numero_pergunta'] = 1;
    $_SESSION['pontuacao'] = 0;
}

//  Verifica as respostas lá
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quizQuestion'])) {
    $questao_atual = $_SESSION['numero_pergunta'];
    $resposta_do_usuario = $_POST['quizQuestion'];

    // Se a alternativa estiver correta soma 67 pontos
    if ($resposta_do_usuario === $banco_questoes[$questao_atual]['correta']) {
        $_SESSION['pontuacao'] += 67;
    }

    // Passa para a proxima pergunta lá
    $_SESSION['numero_pergunta']++;
}


$identificado = isset($_SESSION['player_name']);
$num_pergunta = $identificado ? $_SESSION['numero_pergunta'] : 1;
$jogo_finalizado = ($num_pergunta > 10);

// Salva a pontuação e o ranking dos betinhas
$lista_ranking = [];
if ($jogo_finalizado && !isset($_SESSION['ranking_gravado'])) {
    $arquivo = 'ranking.txt';
    
   
    $dados_jogador = $_SESSION['player_name'] . ";" . $_SESSION['pontuacao'] . "\n";
    file_put_contents($arquivo, $dados_jogador, FILE_APPEND);
    
    // 
    $_SESSION['ranking_gravado'] = true;
}

// Lista de ranking de todos os betinhas
if ($jogo_finalizado && file_exists('ranking.txt')) {
    $linhas = file('ranking.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($linhas as $linha) {
        list($nome, $pts) = explode(";", $linha);
        $lista_ranking[] = ["nome" => $nome, "pontos" => (int)$pts];
    }
    
    // Ordem do MAIOR Beta e do menor beta dos pontos
    usort($lista_ranking, function($a, $b) {
        return $b['pontos'] - $a['pontos'];
    });
    
    // Mostrar o top 10
    $lista_ranking = array_slice($lista_ranking, 0, 10);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <style>
        body {
            background-image: url('imagens/Os%20melhores.png');  /* Eu ia colocar a imagem, MAS NÃO FOI, ai eu desistir */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        .quiz-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
            padding: 30px;
            border: 2px solid #fd7e14; 
        }

        .btn-orange {
            background-color: #fd7e14;
            color: white;
            border: none;
        }
       
        .bg-orange {
            background-color: #fd7e14;
        }
        .text-orange {
            color: #fd7e14;
        }
       
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-orange bg-orange">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="#">Quiz</a>
            <?php if ($identificado): ?>
                <span class="navbar-text fw-bold text-dark">Beta: <?= htmlspecialchars($_SESSION['player_name']) ?></span>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="quiz-card">

                    <?php if (!$identificado): ?>
                        <h4 class="mb-4 text-center text-dark fw-bold">Insira seu nome para começar, Betinha Fraco 😘</h4>
                        <form action="" method="POST">
                            <div class="mb-4">
                                <input type="text" name="username" class="form-control form-control-lg text-center border-orange" placeholder="Coloca seu nome ai" required autocomplete="off">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-orange btn-lg fw-bold">Vamos Ver Se Você Tem Aura</button>
                            </div>
                        </form>

                    <?php elseif (!$jogo_finalizado): 
                        $dados_questao = $banco_questoes[$num_pergunta];
                    ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="badge bg-orange fs-6">Pergunta <?= $num_pergunta; ?> de 10</span>
                            <span class="text-muted fw-bold">Pontos: <?= $_SESSION['pontuacao']; ?></span>
                        </div>

                        <hr>

                        <h4 class="mb-4 text-dark"><?= $dados_questao['titulo']; ?></h4>

                        <form action="" method="POST">
                            <?php foreach ($dados_questao['opcoes'] as $letra => $texto_opcao): ?>
                                <div class="form-check option-box border rounded p-3 mb-3 d-flex align-items-center">
                                    <input class="form-check-input ms-1" type="radio" name="quizQuestion" id="option<?= $letra; ?>" value="<?= $letra; ?>" required>
                                    <label class="form-check-label ms-3 w-100" for="option<?= $letra; ?>">
                                        <?= $letra; ?>) <?= $texto_opcao; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-orange btn-lg fw-bold">Responder</button>
                            </div>
                        </form>



                    <?php else: ?>
                        <div class="text-center mb-4">
                            <h2 class="text-orange fw-bold">Fim da linha, Beta !!</h2>
                            <p class="fs-5 mt-2">Obrigado Por Participar Do Meu Incrivel QUIZ <strong><?= htmlspecialchars($_SESSION['player_name']) ?></strong>!</p>
                            <span class="badge bg- p-3 fs-4">Pontuação Final: <?= $_SESSION['pontuacao']; ?> pts</span>
                        </div>

                        <hr>
                        <h5 class="text-dark fw-bold text-center mb-3"> Top 10 MELHORES BETAS</h5>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 20%">Posição</th>
                                        <th>Nome</th>
                                        <th style="width: 30%">Pontos</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $posicao = 1;
                                    foreach ($lista_ranking as $colocado): 
                    
                                        $destacar = ($colocado['nome'] === $_SESSION['player_name'] && $colocado['pontos'] === $_SESSION['pontuacao']) ? 'table-warning fw-bold' : '';
                                    ?>
                                        <tr class="<?= $destacar; ?>">
                                            <td><strong><?= $posicao++; ?>º</strong></td>
                                            <td><?= htmlspecialchars($colocado['nome']); ?></td>
                                            <td><span class="text-orange fw-bold"><?= $colocado['pontos']; ?> pts</span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-grid mt-4">
                            <a href="?reiniciar=1" class="btn btn-orange btn-lg fw-bold">Tenta de novo ai
                                beta
                            </a>
                        </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>

</body>

</html>