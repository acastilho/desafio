# API de Catálogo de Produtos - Challenge

API robusta desenvolvida em **Laravel 11** com foco em performance e escalabilidade.

## 🛠 Arquitetura & Tech Stack
- **Banco de Dados**: MySQL 8.0 com UUIDs (Primary Keys).
- **Motor de Busca**: Elasticsearch (Fuzzy Search & Indexação Síncrona).
- **Cache**: Redis para otimização de buscas repetitivas.
- **Storage**: MinIO (S3 Compatible) para gestão de imagens de produtos.
- **Ambiente**: Docker (Laravel Sail).

## 🚀 Como Executar
1. Suba o ambiente: `./vendor/bin/sail up -d`
2. Instale as dependências: `./vendor/bin/sail composer install`
3. Execute as migrations: `./vendor/bin/sail artisan migrate`
4. Acesse a API em: `http://localhost/api`

## 🧪 Testes
Para rodar a suíte de testes (CRUD completo + Integração Mockada):
```bash
./vendor/bin/sail test tests/Feature/ProductTest.php
📈 Diferenciais Implementados
Pattern Service: Lógica de Elasticsearch isolada.

Cache-Aside: Invalidação de cache automática no Update/Delete.

UUIDs: Segurança e facilidade em sistemas distribuídos.

Testes de Feature: Cobertura total das rotas principais.

---

### 2. Limpeza de Ambiente
Remova logs e arquivos temporários que não devem ir para o avaliador:

```bash
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan route:clear
./vendor/bin/sail artisan cache:clear

