CREATE TABLE Usuarios(
    id_User INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE Personagens(
    id_Personagem INT AUTO_INCREMENT PRIMARY KEY ,
    id_User INT NOT NULL,
    stamina INT NOT NULL,
    vida INT NOT NULL,
    forca INT NOT NULL,
    velocidade INT NOT NULL,
    FOREIGN KEY (id_User) REFERENCES Usuarios(id_User)
    ON DELETE CASCADE
);

CREATE TABLE Poder(
    id_Poder INT AUTO_INCREMENT PRIMARY KEY,
    id_Personagem INT NOT NULL,
    nome VARCHAR (50),
    dano INT NOT NULL,
    Descricao VARCHAR (100),
    FOREIGN KEY (id_Personagem) REFERENCES Personagens(id_Personagem)
    ON DELETE CASCADE
);