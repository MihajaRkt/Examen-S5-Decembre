PRAGMA foreign_keys = ON;

CREATE TABLE bungalow (
    id        INTEGER PRIMARY KEY,
    nom       TEXT    NOT NULL,
    capacite  INTEGER NOT NULL CHECK (capacite > 0),
    prix_base INTEGER NOT NULL CHECK (prix_base > 0)   -- en ariary, par nuit
);

-- Période de fermeture : nuits de `debut` (inclus) à `fin` (exclu).
-- `fin` est donc le premier jour où une arrivée redevient possible.
CREATE TABLE fermeture (
    id          INTEGER PRIMARY KEY,
    id_bungalow INTEGER NOT NULL REFERENCES bungalow(id),
    debut       TEXT NOT NULL,
    fin         TEXT NOT NULL,
    motif       TEXT,
    CHECK (fin > debut)
);

CREATE TABLE reservation (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    id_bungalow   INTEGER NOT NULL REFERENCES bungalow(id),
    nom_client    TEXT    NOT NULL,
    email         TEXT    NOT NULL,
    arrivee       TEXT    NOT NULL,
    depart        TEXT    NOT NULL,
    adultes       INTEGER NOT NULL CHECK (adultes >= 1),
    enfants       INTEGER NOT NULL DEFAULT 0 CHECK (enfants >= 0),
    statut        TEXT    NOT NULL DEFAULT 'CONFIRMEE' CHECK (statut IN ('CONFIRMEE','ANNULEE')),
    net           INTEGER NOT NULL,          -- nuits après remise (hors taxe)
    taxe          INTEGER NOT NULL,          -- taxe de séjour, payée sur place
    adultes_taxables INTEGER NOT NULL DEFAULT 0 CHECK (adultes_taxables >= 0),
    nuits_taxables INTEGER NOT NULL DEFAULT 0 CHECK (nuits_taxables BETWEEN 0 AND 7),
    verse         INTEGER NOT NULL,          -- somme déjà versée en ligne
    penalite      INTEGER,                   -- renseignée à l'annulation
    remboursement INTEGER,                   -- renseigné à l'annulation
    cree_le       TEXT    NOT NULL,
    annulee_le    TEXT,
    CHECK (depart > arrivee)
);
CREATE INDEX idx_reservation_bungalow ON reservation(id_bungalow, arrivee, depart);

CREATE TABLE IF NOT EXISTS configuration (
    cle TEXT PRIMARY KEY,
    valeur INTEGER NOT NULL CHECK (valeur >= 0)
);

CREATE TABLE remise(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT,
    valeur DOUBLE,
    unite TEXT,
    nombreNuit INTEGER
);

CREATE TABLE remiseSejour(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT,
    valeur DOUBLE,
    unite TEXT,
    sejour INTEGER
);

create table type_saison(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT,
    valeur DOUBLE
);

CREATE TABLE saison(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_type INTEGER NOT NULL REFERENCES type_saison(id),
    date_debut TEXT NOT NULL,
    date_fin TEXT NOT NULL
);
