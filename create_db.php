<?php
// execute: php create_db.php
$dbFile = __DIR__ . '/database.sqlite';
if (file_exists($dbFile)) {
    echo "Arquivo database.sqlite já existe em: $dbFile\n";
    exit;
}

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON;');

    $schema = "
    CREATE TABLE autores (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        nacionalidade TEXT,
        data_nascimento DATE
    );

    CREATE TABLE livros (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        genero TEXT,
        ano_publicacao INTEGER,
        isbn TEXT UNIQUE,
        autor_id INTEGER NOT NULL,
        FOREIGN KEY (autor_id) REFERENCES autores(id) ON DELETE RESTRICT
    );
    ";

    $pdo->exec($schema);

    $seed = "
    INSERT INTO autores (nome, nacionalidade, data_nascimento) VALUES
    ('Machado de Assis','Brasileira','1839-06-21'),
    ('Clarice Lispector','Ucraniana','1920-12-10');

    INSERT INTO livros (titulo,genero,ano_publicacao,isbn,autor_id) VALUES
    ('Dom Casmurro','Romance',1899,'978-85-359-0277-3',1),
    ('Memórias Póstumas de Brás Cubas','Romance',1881,'978-85-359-0280-3',1),
    ('A Hora da Estrela','Romance',1977,'978-85-359-0285-8',2);
    ";

    $pdo->exec($seed);

    echo "Banco criado com sucesso em $dbFile\n";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}