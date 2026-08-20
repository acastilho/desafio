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
   <pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
   ./vendor/bin/sail up -d
   </ṕre>


Configurar o Banco e Índices:


<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
   ./vendor/bin/sail artisan migrate
   </pre>

Seeds

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
  ./vendor/bin/sail artisan migrate:fresh --seed
  </pre>


Configurar o MinIO (S3):

Acesse o painel do MinIO: http://localhost:8900

Credenciais: Usuário sail | Senha password

Crie um bucket chamado products.

📡 Endpoints e Testes de Funcionalidade

1️⃣ CRUD de Produtos (MySQL + Sync Elastic)


   POST /api/products: Criação de produto com validação e indexação automática.

   PUT /api/products/{id}: Atualização com invalidação automática de cache e reindexação.

   GET /api/products/{id}: Busca por ID com suporte a cache (TTL 60-120s).

   DELETE /api/products/{id}: Remoção lógica/física com limpeza de todos os drivers.


2️⃣ Busca Avançada (Elasticsearch + Redis)


<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
   GET /api/search/products?q=Monitor
   </pre>


Fuzzy Search: Tente buscar por "Montor" e o sistema encontrará "Monitor".

Cache-Aside: A primeira busca consulta o Elastic; as subsequentes (até a próxima alteração) são servidas pelo Redis.


3️⃣ Upload de Imagem (AWS S3 Simulado)

   Faz o upload do arquivo para o MinIO e salva a URL pública no banco de dados.
<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
   POST /api/products/{id}/image:
   </pre>


🧪 Testes Automatizados (PHPUnit)
A suíte de testes de feature garante a integridade de todas as rotas e a persistência correta dos UUIDs.

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
   ./vendor/bin/sail test tests/Feature/ProductTest.php
</pre>

Nota Técnica: Utilizamos SQLite em memória (:memory:) para a execução dos testes.
Justificativa: Isso garante velocidade no pipeline de CI/CD, isolamento total de estado entre os testes e independe de serviços externos estarem populados.


🧠 Decisões de Arquitetura

Service Pattern: Toda a complexidade do Elasticsearch foi encapsulada em App\Services\ElasticsearchService.

Invalidação de Cache: Implementada de forma proativa. Qualquer alteração (Update/Delete) dispara um Cache::flush() para evitar dados obsoletos (stale data).

Resiliência: O sistema está preparado para falhas parciais (ex: se o Elastic estiver fora, a persistência no MySQL permanece íntegra).

Cloud Ready: O uso de MinIO com o driver s3 permite que a aplicação seja migrada para a AWS real apenas alterando as variáveis de ambiente, sem mudar uma linha de código.


## 🛠 CI/CD (GitHub Actions)
O projeto conta com um pipeline de Integração Contínua que:
- Sobe containers temporários de **MySQL, Redis e Elasticsearch** no ambiente do GitHub.
- Instala dependências e valida a sintaxe do PHP.
- Executa a suíte de testes automatizados a cada `push` ou `pull request`.


## 🚀 Ciclo de Vida do Produto (Exemplos Práticos)

Abaixo, a sequência de comandos para testar a consistência entre MySQL, Redis e Elasticsearch.




### 1️⃣ Criar e Indexar
<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">
Cria no MySQL e indexa automaticamente no Elasticsearch.

curl -i -X POST "http://localhost/api/products" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{
       "name": "Teclado Mecânico RGB",
       "sku": "TEC-RGB-2024",
       "price": 450.00,
       "category": "Perifericos",
       "status": "active"
     }'


</pre>

2️⃣ Consultar com Cache (Estratégia Cache-Aside)
A primeira execução busca no MySQL e popula o Redis. A segunda (dentro de 120s) será servida pelo Redis.

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">

Substitua o ID pelo UUID retornado no passo anterior

ID="COLE-O-UUID-AQUI"
IMAGE="COLE-IMAGE-AQUI"

     curl -i -X GET "http://localhost/api/products/$ID" \
     -H "Accept: application/json"

   curl -i -X POST "http://localhost/api/products/$ID" \
   -H "Accept: application/json" \
   -F "image=@$IMAGE"
   
</pre>

3️⃣ Atualizar e Invalidar
Altera o preço no MySQL, remove o cache antigo do Redis e reindexa no Elasticsearch.

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">

curl -i -X PUT "http://localhost/api/products/$ID" \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{
       "price": 399.90,
       "status": "active"
     }'
     </pre>

4️⃣ Remoção Lógica (Soft Delete)

Marca como deletado no MySQL, remove do índice do Elasticsearch e apaga o cache do Redis.

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">

curl -i -X DELETE "http://localhost/api/products/$ID" \
     -H "Accept: application/json"
     </pre>

5️⃣ Prova de Resiliência (Busca Elasticsearch)
Após o DELETE, o produto deixará de aparecer nos resultados da busca textual.

<pre style="background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd;">

curl -i -X GET "http://localhost/api/search/products?q=Teclado" \
     -H "Accept: application/json"
</pre>

<!-- COMPROMISSO-GERAL-A-CASTILHO -->

---

## Compromisso Geral

**Sempre na melhor prática. No caminho do bem maior.**

**Ir até o fim sem sair do caminho, seja ele qual for.**

