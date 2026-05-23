<?php
// Inicializa as variáveis de entrada se não existirem no POST
$entradaA = isset($_POST['entradaA']) ? (int)$_POST['entradaA'] : 0;
$entradaB = isset($_POST['entradaB']) ? (int)$_POST['entradaB'] : 0;

// Processamento das Portas Lógicas
$resultadoAND = $entradaA && $entradaB;
$resultadoOR  = $entradaA || $entradaB;
$resultadoXOR = $entradaA ^ $entradaB;
$resultadoNOT = !$entradaA; // Inverte apenas a entrada A

// Condição para o Foguete decolar: Porta XOR ativa (entradas diferentes)
$fogueteDecolou = $resultadoXOR; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador Lógico Aeroespacial</title>
    <link rel="stylesheet" href="portaslogicas.css">
</head>
<body>

    <div class="container">
        <h1>Simulador Lógico: Missão Foguete</h1>
        <p>Ative o circuito correto para fazer o foguete decolar!</p>

        <button class="btn-start" autofocus>Clique aqui ou aperte ESPAÇO para Atualizar</button>

        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="painel-controle">
            
            <div class="entradas">
                <h3>Entradas (Sinais)</h3>
                <label class="switch">
                    <input type="checkbox" name="entradaA" value="1" <?php if($entradaA) echo 'checked'; ?>>
                    <span class="slider"></span> Entrada A (<?php echo $entradaA; ?>)
                </label>
                
                <label class="switch">
                    <input type="checkbox" name="entradaB" value="1" <?php if($entradaB) echo 'checked'; ?>>
                    <span class="slider"></span> Entrada B (<?php echo $entradaB; ?>)
                </label>
                
                <button type="submit" class="btn-enviar">Processar Circuito</button>
            </div>

            <div class="circuito">
                <h3>Portas Lógicas</h3>
                
                <div class="porta-logica <?php echo $resultadoAND ? 'ativa' : ''; ?>">
                    <div class="formato-and">AND</div>
                    <span class="status-texto">Out: <?php echo (int)$resultadoAND; ?></span>
                </div>

                <div class="porta-logica <?php echo $resultadoOR ? 'ativa' : ''; ?>">
                    <div class="formato-or">OR</div>
                    <span class="status-texto">Out: <?php echo (int)$resultadoOR; ?></span>
                </div>

                <div class="porta-logica <?php echo $resultadoXOR ? 'ativa' : 'alvo'; ?>">
                    <div class="formato-xor">XOR</div>
                    <span class="status-texto">Out: <?php echo (int)$resultadoXOR; ?> (Alvo)</span>
                </div>

                <div class="porta-logica <?php echo $resultadoNOT ? 'ativa' : ''; ?>">
                    <div class="formato-not"><span>NOT A</span></div>
                    <span class="status-texto">Out: <?php echo (int)$resultadoNOT; ?></span>
                </div>
            </div>

            <div class="cenario">
                <div class="plataforma"></div>
                <div class="foguete <?php echo $fogueteDecolou ? 'decolar' : ''; ?>">
                    🚀
                    <?php if($fogueteDecolou): ?>
                        <div class="fogo">🔥</div>
                    <?php endif; ?>
                </div>
            </div>

        </form>
    </div>

</body>
</html>