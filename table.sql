CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    telephone TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Table catégorie (référencée par vehicule)
CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- Table marque (référencée par vehicule)
CREATE TABLE marque (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- Table statutEntretien (référencée par entretienVehicule et entretienVehiculeHistorique)
CREATE TABLE statutEntretien (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- Table typeEntretien (référencée par entretienVehicule)
CREATE TABLE typeEntretien (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

-- Table vehicule
CREATE TABLE vehicule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    categorie INTEGER,
    marque INTEGER,
    FOREIGN KEY (categorie) REFERENCES categorie (id),
    FOREIGN KEY (marque) REFERENCES marque (id)
);

-- Table entretienVehicule
CREATE TABLE entretienVehicule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    vehicule INTEGER NOT NULL,
    dateEntretien TEXT,
    typeEntretien INTEGER,
    statutEntretien INTEGER,
    FOREIGN KEY (vehicule) REFERENCES vehicule (id),
    FOREIGN KEY (typeEntretien) REFERENCES typeEntretien (id),
    FOREIGN KEY (statutEntretien) REFERENCES statutEntretien (id)
);

-- Table entretienVehiculeHistorique
CREATE TABLE entretienVehiculeHistorique (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idvehicule INTEGER NOT NULL,
    idstatutEntretien INTEGER,
    dateDebut TEXT,
    dateFin TEXT,
    FOREIGN KEY (idvehicule) REFERENCES vehicule (id),
    FOREIGN KEY (idstatutEntretien) REFERENCES statutEntretien (id)
);