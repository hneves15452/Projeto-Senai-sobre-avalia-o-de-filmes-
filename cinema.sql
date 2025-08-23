create table cadastro_usuario(
UsuarioID INT AUTO_INCREMENT PRIMARY KEY,
Nome_Usuario VARCHAR(100) NOT NULL,
Email VARCHAR(100) UNIQUE,
Senha VARCHAR(255) NOT NULL,
Interesses varchar,
Foto varchar
);

create table filmes (
FilmeID INT AUTO_INCREMENT PRIMARY KEY,
Titulo_Filme VARCHAR(100) NOT NULL,
Ano_Lancamento YEAR,
Nome_genero VARCHAR(100) NOT NULL,
Elenco VARCHAR(255) NOT NULL,
Diretor VARCHAR(100) NOT NULL,
Produtora VARCHAR(100) NOT NULL,
Descricao VARCHAR(255) NOT NULL
);

create table series (
SerieID INT AUTO_INCREMENT PRIMARY KEY,
Titulo_Serie VARCHAR(100) NOT NULL,
Ano_Lancamento YEAR,
Nome_genero VARCHAR(100) NOT NULL,
Elenco VARCHAR(255) NOT NULL,
Diretor VARCHAR(100) NOT NULL,
Produtora VARCHAR(100) NOT NULL,
Descricao VARCHAR(255) NOT NULL
);

create table generos (
GeneroID INT AUTO_INCREMENT PRIMARY KEY,
Nome_genero VARCHAR(100) NOT NULL
); 

create table avaliacao (
AvaliacaoID INT AUTO_INCREMENT PRIMARY KEY,
Nome_avaliacao VARCHAR(100) NOT NULL
);