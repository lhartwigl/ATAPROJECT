# ATAPROJECT — ATA CONTROL

Sistema web em PHP e MySQL para gerenciamento de torneios de Taekwondo no padrão **ATA (American Taekwondo Association)**, incluindo cadastros de árbitros, competidores e ringues, montagem de chaves eliminatórias e placares ao vivo para as modalidades **Fórmula**, **Armas**, **Sparring** e **Combat**.

## Requisitos

- PHP 8.0+ com extensão `pdo_mysql`
- MySQL 5.7+ / 8.0+ ou MariaDB 10.3+
- Servidor web (Apache/Nginx) ou servidor embutido do PHP (`php -S`)

## Configuração

1. Crie o banco de dados importando o schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
2. Copie o arquivo de exemplo de variáveis de ambiente e ajuste as credenciais:
   ```bash
   cp .env.example .env
   ```
3. Inicie o servidor local para desenvolvimento:
   ```bash
   php -S localhost:8000
   ```
   Acesse `http://localhost:8000/index.html`.

## Estrutura do Projeto

- `database/schema.sql` — Schema relacional completo do banco `ata`.
- `model/` — Entidades de domínio (`Arbitro`, `Competidor`, `Ring_Comp`, `Temp`, `Formula`, `Armas`, `Sparring`, `Combat`) e camada `model/CRUD/` com PDO e *prepared statements*.
- `controller/` — Controladores de cadastro e criação de chaves/planilhas (`Fun_plan`).
- `view/` — Telas de cadastro, listagens, montagem/consulta de chaves e módulo de placares em tempo real (`view/placares/`).
- `assets/` — Folhas de estilo CSS e imagens.

## Testes

Execute a suíte de testes de integração (usa SQLite em memória, sem depender de servidor MySQL ativo):

```bash
php tests/run_tests.php
```
