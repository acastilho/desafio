# API de Catálogo de Produtos com Elasticsearch

API REST desenvolvida em Laravel para busca de produtos em alta performance.

## 🚀 Tecnologias
- PHP 8.4 (Laravel 11/12)
- Elasticsearch 7.17 (Otimizado para baixo consumo de RAM)
- MySQL
- Docker (Laravel Sail)

## 🛠 Como Rodar
1. Clone o repositório
2. Suba os containers: `./vendor/bin/sail up -d`
3. Instale as dependências: `./vendor/bin/sail composer install`
4. Rode as migrations e seeds: `./vendor/bin/sail artisan migrate --seed`
5. Indexe os produtos no Elasticsearch: `./vendor/bin/sail artisan tinker` e rode `App\Models\Product::all()->each(fn($p) => app(App\Services\ElasticsearchService::class)->indexProduct($p));`

## 🧠 Desafios Técnicos Resolvidos (Troubleshooting)
Durante o desenvolvimento em ambiente com hardware limitado (4GB RAM), foram aplicadas as seguintes soluções:
- **Otimização de Memória:** Configurado `ES_JAVA_OPTS="-Xms512m -Xmx512m"` para evitar travamentos do container.
- **Erro de Disco (429 Too Many Requests):** O Elasticsearch bloqueou o índice devido ao uso de disco. Resolvido desativando o `disk threshold` e limpando o bloqueio de `read-only-allow-delete` via API de Settings do Cluster.
- **Sincronização Near Real-Time:** Implementado o parâmetro `?refresh=wait_for` nas operações de escrita para garantir consistência imediata entre MySQL e Busca.

## 📡 Endpoints
- `GET /api/products/search?query=nome` - Busca no Elasticsearch
- `POST /api/products` - Cria e indexa
- `PUT /api/products/{id}` - Atualiza banco e índice
- `DELETE /api/products/{id}` - Remove de ambos
# desafio
