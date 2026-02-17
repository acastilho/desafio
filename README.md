<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentação API - Catálogo de Produtos</title>
    <style>
        :root {
            --bg-color: #f4f7f6;
            --text-color: #333;
            --container-bg: #ffffff;
            --code-bg: #1e1e1e;
            --header-code: #323232;
            --accent-color: #4caf50;
            --primary-blue: #2196F3;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 20px;
        }

        .main-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--container-bg);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 { border-bottom: 2px solid var(--accent-color); padding-bottom: 10px; color: #2c3e50; }
        h2 { margin-top: 40px; color: #2c3e50; border-left: 5px solid var(--accent-color); padding-left: 15px; }
        h3 { margin-top: 30px; color: #444; }

        ul { padding-left: 20px; }
        li { margin-bottom: 8px; }

        hr { border: 0; height: 1px; background: #ddd; margin: 40px 0; }

        /* Code Block Styles */
        .code-container {
            background-color: var(--code-bg);
            border-radius: 8px;
            overflow: hidden;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        .code-header {
            background-color: var(--header-code);
            padding: 8px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .language-label {
            color: #aaa;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .copy-button {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .copy-button:hover { background-color: #45a049; transform: translateY(-1px); }
        .copy-button:active { transform: translateY(0); }

        pre {
            margin: 0;
            padding: 20px;
            color: #dcdcdc;
            overflow-x: auto;
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.5;
        }

        .note {
            background: #fff9c4;
            padding: 15px;
            border-left: 6px solid #fbc02d;
            border-radius: 4px;
            margin: 20px 0;
        }
    </style>
</head>
<body>

<div class="main-container">
    <h1>API de Catálogo de Produtos - Desafio Técnico (Sênior)</h1>
    <p>API REST robusta desenvolvida com <strong>Laravel 11</strong>, focada em alta disponibilidade, performance de busca e escalabilidade.</p>

    <h2>🛠 Tech Stack e Infraestrutura</h2>
    <ul>
        <li><strong>PHP 8.2+ & Laravel 11</strong></li>
        <li><strong>MySQL 8</strong>: Persistência relacional com uso de <strong>UUID</strong> como Primary Key.</li>
        <li><strong>Elasticsearch</strong>: Motor de busca para filtros avançados e busca textual (Fuzzy Search).</li>
        <li><strong>Redis</strong>: Camada de cache para resultados de busca e detalhes de produtos.</li>
        <li><strong>MinIO (S3 Compatible)</strong>: Object Storage para imagens.</li>
        <li><strong>Docker (Laravel Sail)</strong>: Ambiente isolado.</li>
    </ul>

    <hr>

    <h2>🚀 Como Rodar o Projeto</h2>
    
    <p>1. Subir os containers:</p>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">Bash</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>./vendor/bin/sail up -d</code></pre>
    </div>

    <p>2. Configurar Banco e Índices:</p>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">Bash</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan migrate:fresh --seed</code></pre>
    </div>

    <hr>

    <h2>🚀 Ciclo de Vida do Produto (Exemplos Práticos)</h2>

    <h3>1️⃣ Criar e Indexar</h3>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">cURL</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>curl -i -X POST "http://localhost/api/products" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{
       "name": "Teclado Mecânico RGB",
       "sku": "TEC-RGB-2024",
       "price": 450.00,
       "category": "Perifericos",
       "status": "active"
     }'</code></pre>
    </div>

    <h3>2️⃣ Consultar com Cache</h3>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">cURL</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code># Substitua o ID pelo UUID retornado no passo anterior
ID="78a37e50-f4c1-4a75-aa7d-b5daf05616ef"
curl -i -X GET "http://localhost/api/products/$ID" \
     -H "Accept: application/json"</code></pre>
    </div>

    <h3>3️⃣ Atualizar e Invalidar</h3>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">cURL</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>curl -i -X PUT "http://localhost/api/products/$ID" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{
       "price": 399.90,
       "status": "active"
     }'</code></pre>
    </div>

    <h3>4️⃣ Remoção Lógica (Soft Delete)</h3>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">cURL</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>curl -i -X DELETE "http://localhost/api/products/$ID" \
     -H "Accept: application/json"</code></pre>
    </div>

    <h3>5️⃣ Prova de Resiliência (Busca Elasticsearch)</h3>
    <div class="code-container">
        <div class="code-header">
            <span class="language-label">cURL</span>
            <button class="copy-button" onclick="copyCode(this)">Copiar</button>
        </div>
        <pre><code>curl -i -X GET "http://localhost/api/search/products?q=Teclado" \
     -H "Accept: application/json"</code></pre>
    </div>

</div>

<script>
    function copyCode(button) {
        const container = button.closest('.code-container');
        const code = container.querySelector('code').innerText.trim();

        navigator.clipboard.writeText(code).then(() => {
            const originalText = button.innerText;
            button.innerText = "Copiado!";
            button.style.backgroundColor = "#2196F3";

            setTimeout(() => {
                button.innerText = originalText;
                button.style.backgroundColor = "#4caf50";
            }, 2000);
        }).catch(err => {
            console.error('Falha ao copiar:', err);
        });
    }
</script>

</body>
</html>