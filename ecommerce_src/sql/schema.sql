CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom)
VALUES
    ('Men''s'),
    ('Women''s'),
    ('Kid''s');

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);