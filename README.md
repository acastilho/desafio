# API de Catálogo de Produtos - Desafio Técnico (Sênior)

API REST robusta desenvolvida com **Laravel 11**, focada em alta disponibilidade, performance de busca e escalabilidade.

## 🛠 Tech Stack e Infraestrutura
- **PHP 8.2+** & **Laravel 11**
- **MySQL 8**: Persistência relacional com uso de **UUID** como Primary Key.
- **Elasticsearch**: Motor de busca para filtros avançados e busca textual (Fuzzy Search).
- **Redis**: Camada de cache para resultados de busca e detalhes de produtos.
- **MinIO (S3 Compatible)**: Object Storage para armazenamento de imagens, simulando ambiente AWS.
- **Docker (Laravel Sail)**: Ambiente isolado e reprodutível.

---

## 🚀 Como Rodar o Projeto

1. **Subir os containers:**
   ```bash
   ./vendor/bin/sail up -d
Configurar o Banco e Índices:

Bash

   ```bash
   ./vendor/bin/sail artisan migrate

Configurar o MinIO (S3):

Acesse o painel do MinIO: http://localhost:8900

Credenciais: Usuário sail | Senha password

Crie um bucket chamado products.

📡 Endpoints e Testes de Funcionalidade

1️⃣ CRUD de Produtos (MySQL + Sync Elastic)

   ```bash
   POST /api/products: Criação de produto com validação e indexação automática.

   PUT /api/products/{id}: Atualização com invalidação automática de cache e reindexação.

   GET /api/products/{id}: Busca por ID com suporte a cache (TTL 60-120s).

   DELETE /api/products/{id}: Remoção lógica/física com limpeza de todos os drivers.


2️⃣ Busca Avançada (Elasticsearch + Redis)
   ```bash
   GET /api/products/search?query=Monitor


Fuzzy Search: Tente buscar por "Montor" e o sistema encontrará "Monitor".

Cache-Aside: A primeira busca consulta o Elastic; as subsequentes (até a próxima alteração) são servidas pelo Redis.


3️⃣ Upload de Imagem (AWS S3 Simulado)
   ```bash
   POST /api/products/{id}/image: Faz o upload do arquivo para o MinIO e salva a URL pública no banco de dados.

🧪 Testes Automatizados (PHPUnit)
A suíte de testes de feature garante a integridade de todas as rotas e a persistência correta dos UUIDs.

   ```bash
   ./vendor/bin/sail test tests/Feature/ProductTest.php


Nota Técnica: Utilizamos SQLite em memória (:memory:) para a execução dos testes.
Justificativa: Isso garante velocidade no pipeline de CI/CD, isolamento total de estado entre os testes e independe de serviços externos estarem populados.


🧠 Decisões de Arquitetura (Nível Sênior)
Service Pattern: Toda a complexidade do Elasticsearch foi encapsulada em App\Services\ElasticsearchService.

Invalidação de Cache: Implementada de forma proativa. Qualquer alteração (Update/Delete) dispara um Cache::flush() para evitar dados obsoletos (stale data).

Resiliência: O sistema está preparado para falhas parciais (ex: se o Elastic estiver fora, a persistência no MySQL permanece íntegra).

Cloud Ready: O uso de MinIO com o driver s3 permite que a aplicação seja migrada para a AWS real apenas alterando as variáveis de ambiente, sem mudar uma linha de código.


## 🛠 CI/CD (GitHub Actions)
O projeto conta com um pipeline de Integração Contínua que:
- Sobe containers temporários de **MySQL, Redis e Elasticsearch** no ambiente do GitHub.
- Instala dependências e valida a sintaxe do PHP.
- Executa a suíte de testes automatizados a cada `push` ou `pull request`.

