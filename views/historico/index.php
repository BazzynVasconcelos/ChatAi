<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Histórico de Conversas</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #1e1b4b, #2a265f);
            margin: 0;
            padding: 30px;
            color: #e0e7ff;
            min-height: 100vh;
        }

        h1 {
            text-align: center;
            color: #a5b4fc;
            margin-bottom: 40px;
            font-size: 2.8em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .message-card {
            background: #2d2a6e;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 4px solid #6366f1;
        }

        .message-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }

        .message-card p {
            margin: 12px 0;
            line-height: 1.7;
            font-size: 1.1em;
        }

        .message-card strong {
            color: #c7d2fe;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 0.5px;
        }

        .message {
            background: #3b3a8a;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            color: #e0e7ff;
        }

        .response {
            background: #4c4bb4;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            color: #e0e7ff;
        }

        hr {
            border: none;
            border-top: 1px solid #4b4a8f;
            margin: 25px 0;
            opacity: 0.5;
        }
        .btn-voltar {
    display: block;
    margin: 30px auto 0;
    padding: 12px 28px;
    background: #6366f1;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
}

.btn-voltar:hover {
    background: #4f46e5;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(99, 102, 241, 0.4);
}

        .no-history {
            text-align: center;
            color: #a5b4fc;
            font-size: 1.3em;
            margin-top: 30px;
            font-style: italic;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            h1 {
                font-size: 2.2em;
            }

            .container {
                padding: 0 10px;
            }

            .message-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
    <?php if (!empty($historicos)): ?>
        <?php foreach ($historicos as $row): ?>
            <div class="message-card">
                <p><strong>Mensagem:</strong><br>
                    <span class="message"><?= htmlspecialchars($row['mensagem']) ?></span>
                </p>
                <p><strong>Resposta:</strong><br>
                    <span class="response"><?= htmlspecialchars($row['resposta']) ?></span>
                </p>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="no-history">Nenhum histórico encontrado.</p>
    <?php endif; ?>

    <!-- BOTÃO QUE VOLTA PARA A TELA ANTERIOR -->
    <button onclick="history.back()" class="btn-voltar">
        Voltar
    </button>
</div>
</body>

</html>