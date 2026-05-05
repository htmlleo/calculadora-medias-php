<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Médias</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center bg-primary text-white">
                        <h2>Calculadora de Médias</h2>
                    </div>
                    <div class="card-body">
                        <form action="index.php" method="post">
                            <div class="mb-3">
                                <label for="nota1" class="form-label">Nota 1:</label>
                                <input type="number" class="form-control" id="nota1" name="nota1" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="nota2" class="form-label">Nota 2:</label>
                                <input type="number" class="form-control" id="nota2" name="nota2" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="nota3" class="form-label">Nota 3:</label>
                                <input type="number" class="form-control" id="nota3" name="nota3" step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="nota4" class="form-label">Nota 4:</label>
                                <input type="number" class="form-control" id="nota4" name="nota4" step="0.01" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Calcular Média</button>
                        </form>

                        <?php
                        // Início do bloco PHP

                        if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['nota_recuperacao'])) {
                            // Coleta das notas do formulário principal
                            $nota1 = floatval($_POST['nota1']);
                            $nota2 = floatval($_POST['nota2']);
                            $nota3 = floatval($_POST['nota3']);
                            $nota4 = floatval($_POST['nota4']);

                            // Cálculo da média
                            $media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;
                            $media_formatada = number_format($media, 2, ',', '.');

                            echo "<hr>";
                            echo "<div class='mt-4 p-3 border rounded bg-light'>";
                            echo "<h4 class='text-center'>Resultado:</h4>";
                            echo "<p class='text-center'>Média Final: <strong>{$media_formatada}</strong></p>";

                            // Sistema de conceitos e mensagens
                            $conceito = '';
                            $mensagem = '';

                            if ($media > 9) {
                                $conceito = 'A';
                                $mensagem = 'Aprovado com Louvor';
                                echo "<div class='alert alert-success text-center' role='alert'>Conceito {$conceito}: {$mensagem}</div>";
                            } elseif ($media > 7) {
                                $conceito = 'B';
                                $mensagem = 'Aluno Aprovado';
                                echo "<div class='alert alert-success text-center' role='alert'>Conceito {$conceito}: {$mensagem}</div>";
                            } elseif ($media > 4) {
                                $conceito = 'C';
                                $mensagem = 'Recuperação, sua chance de passar';
                                echo "<div class='alert alert-warning text-center' role='alert'>Conceito {$conceito}: {$mensagem}</div>";
                                // Formulário de recuperação
                                echo "<hr>";
                                echo "<h5 class='text-center'>Formulário de Recuperação</h5>";
                                echo "<form action='index.php' method='post'>";
                                echo "<input type='hidden' name='media_bimestral' value='{$media}'>";
                                echo "<div class='mb-3'>";
                                echo "<label for='nota_recuperacao' class='form-label'>Nota da Recuperação:</label>";
                                echo "<input type='number' class='form-control' id='nota_recuperacao' name='nota_recuperacao' step='0.01' required>";
                                echo "</div>";
                                echo "<button type='submit' class='btn btn-warning'>Calcular Recuperação</button>";
                                echo "</form>";
                            } else {
                                $conceito = 'D';
                                $mensagem = 'Poxa vida, vamos tentar novamente ano que vem';
                                echo "<div class='alert alert-danger text-center' role='alert'>Conceito {$conceito}: {$mensagem}</div>";
                            }
                            echo "</div>";
                        }

                        // Lógica para o cálculo da recuperação
                        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nota_recuperacao'])) {
                            $media_bimestral = floatval($_POST['media_bimestral']);
                            $nota_recuperacao = floatval($_POST['nota_recuperacao']);

                            $media_final_recuperacao = $media_bimestral + $nota_recuperacao;

                            echo "<hr>";
                            echo "<div class='mt-4 p-3 border rounded bg-light'>";
                            echo "<h4 class='text-center'>Resultado da Recuperação:</h4>";
                            echo "<p class='text-center'>Média Bimestral: <strong>" . number_format($media_bimestral, 2, ',', '.') . "</strong></p>";
                            echo "<p class='text-center'>Nota da Recuperação: <strong>" . number_format($nota_recuperacao, 2, ',', '.') . "</strong></p>";

                            if ($media_final_recuperacao >= 10) {
                                echo "<div class='alert alert-success text-center' role='alert'>Aprovado na Recuperação!</div>";
                            } else {
                                echo "<div class='alert alert-danger text-center' role='alert'>Reprovado na Recuperação.</div>";
                            }
                            echo "</div>";
                        }
                        // Fim do bloco PHP
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional, para funcionalidades como dropdowns, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
