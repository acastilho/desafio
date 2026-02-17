API de Catálogo de Produtos - Desafio Técnico (Sênior)
API REST robusta desenvolvida com Laravel 11, focada em alta disponibilidade, performance de busca e escalabilidade.

Tech Stack e Infraestrutura
PHP 8.2+ & Laravel 11

MySQL 8: Persistência relacional com uso de UUID como Primary Key.

Elasticsearch: Motor de busca para filtros avançados e busca textual (Fuzzy Search).

Redis: Camada de cache para resultados de busca e detalhes de produtos.

MinIO (S3 Compatible): Object Storage para armazenamento de imagens, simulando ambiente AWS.

Docker (Laravel Sail): Ambiente isolado e reprodutível.

Como Rodar o Projeto
Subir os containers:
./vendor/bin/sail up -d

Configurar o Banco e Índices:
./vendor/bin/sail artisan migrate

Popular Dados (Seeds):
./vendor/bin/sail artisan migrate:fresh --seed

Configurar o MinIO (S3):
Acesse o painel do MinIO: http://localhost:8900
Credenciais: Usuário sail | Senha password
Crie um bucket chamado products.

Endpoints e Testes de Funcionalidade
CRUD de Produtos (MySQL + Sync Elastic)

POST /api/products: Criação de produto com validação e indexação automática.

PUT /api/products/{id}: Atualização com invalidação automática de cache e reindexação.

GET /api/products/{id}: Busca por ID com suporte a cache (TTL 60-120s).

DELETE /api/products/{id}: Remoção lógica (Soft Delete) com limpeza de todos os drivers.

Busca Avançada (Elasticsearch + Redis)

GET /api/search/products?q=Monitor

Fuzzy Search: Busca tolerante a erros ortográficos (ex: "Montor").

Cache-Aside: A primeira busca consulta o Elastic; as subsequentes são servidas pelo Redis.

Upload de Imagem (AWS S3 Simulado)

POST /api/products/{id}/image: Faz o upload do arquivo para o MinIO e salva a URL pública no banco de dados.

Testes Automatizados (PHPUnit)
A suíte de testes de feature garante a integridade de todas as rotas e a persistência correta dos UUIDs.

Comando: ./vendor/bin/sail test tests/Feature/ProductTest.php

Nota Técnica: Utilizamos SQLite em memória (:memory:) para a execução dos testes. Isso garante velocidade no pipeline de CI/CD, isolamento total de estado entre os testes e independe de serviços externos estarem populados.

Decisões de Arquitetura
Service Pattern: Toda a complexidade do Elasticsearch foi encapsulada em App\Services\ElasticsearchService.

Invalidação de Cache: Implementada de forma proativa. Qualquer alteração (Update/Delete) dispara a limpeza automática para evitar dados obsoletos (stale data).

Resiliência: O sistema está preparado para falhas parciais (ex: se o Elastic estiver fora, a persistência no MySQL permanece íntegra).

Cloud Ready: O uso de MinIO com o driver s3 permite que a aplicação seja migrada para a AWS real apenas alterando as variáveis de ambiente.

Ciclo de Vida do Produto (Exemplos cURL)
Criar e Indexar:
curl -i -X POST "http://localhost/api/products" -H "Content-Type: application/json" -H "Accept: application/json" -d '{"name":"Teclado","sku":"TEC-2026","price":450.00,"category":"Perifericos","status":"active"}'

Consultar com Cache:
curl -i -X GET "http://localhost/api/products/ID_AQUI" -H "Accept: application/json"

Atualizar e Invalidar:
curl -i -X PUT "http://localhost/api/products/ID_AQUI" -H "Content-Type: application/json" -H "Accept: application/json" -d '{"price":399.90,"status":"active"}'

Remover (Soft Delete):
curl -i -X DELETE "http://localhost/api/products/ID_AQUI" -H "Accept: application/json"