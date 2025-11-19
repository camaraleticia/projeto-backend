# Estrututura 
api-biblioteca/
├─ .htaccess
├─ index.php
├─ create_db.php
├─ README.md
├─ teste.http
├─ src/
│  ├─ Config/
│  │  └─ Database.php
│  ├─ Core/
│  │  ├─ Router.php
│  │  ├─ Request.php
│  │  └─ Response.php
│  ├─ Controllers/
│  │  ├─ HomeController.php
│  │  ├─ AutoresController.php
│  │  └─ LivrosController.php
│  ├─ Services/
│  │  ├─ AutorService.php
│  │  └─ LivroService.php
│  ├─ Repositories/
│  │  ├─ AutorRepository.php
│  │  └─ LivroRepository.php
│  └─ Utils/
│     └─ Validator.php
└─ database.sqlite (gerado por create_db.php)

# index.php
Arquivo principal da aplicação.
Inicializa o Request, Response e Router, registra as rotas e direciona cada requisição para o Controller correspondente.

# .htaccess
Ativa o mod_rewrite e redireciona todas as requisições para o index.php, permitindo URLs amigáveis e funcionamento do roteamento.

# create_db.php
Script responsável por gerar o arquivo database.sqlite, criar as tabelas (autores e livros) e inserir dados iniciais.

# Pasta /src – Código da Aplicação
# /Config
# Database.php
Classe responsável pela conexão com o banco de dados SQLite utilizando PDO.
Utiliza Singleton, ativa foreign keys e define erros como exceções.

# /Core
# Request.php
Interpreta a requisição HTTP, capturando método, URL, parâmetros, JSON do corpo e headers.

# Response.php
Envia respostas padronizadas em JSON com o código HTTP apropriado.

# Router.php
Gerencia todas as rotas da API.
Compara o caminho da requisição com as rotas registradas, permite parâmetros (ex: {id}), lida com os erros 404 e 405 e chama os Controllers.

# /Controllers
# HomeController.php
Retorna informações iniciais da API, incluindo autores do trabalho e lista de rotas.

# AutoresController.php
Controla todas as operações relacionadas aos autores:
listar, buscar por ID, criar, atualizar (PUT/PATCH) e excluir (com validação no Service).

# LivrosController.php
Controla as operações relacionadas aos livros:
listar (com filtros), buscar, criar (validando ISBN único), atualizar e excluir.

#/Services
# AutorService.php
Contém a regra de negócio que impede a exclusão de autores que possuem livros vinculados.

# LivroService.php
Responsável por validar o ISBN (unicidade) e o ano de publicação antes de criar ou atualizar livros.

# /Repositories
# AutorRepository.php
Executa operações no banco de dados relacionadas aos autores (select, insert, update, delete).

# LivroRepository.php
Executa operações relacionadas aos livros, incluindo validação de ISBN e contagem de livros por autor.

# /Utils
# Validator.php
Classe auxiliar com validações importantes, como campos obrigatórios e verificação de ano válido.
