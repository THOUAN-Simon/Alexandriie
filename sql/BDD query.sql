Use assoce_alexandriie;

CREATE TABLE IF NOT EXISTS Livre (
    Isbn VARCHAR(200) PRIMARY KEY,
    Titre VARCHAR(1000),
    Editeur VARCHAR(200),
    LivreDescription VARCHAR(5000)
);

CREATE TABLE IF NOT EXISTS Genre (
    IdGenre INT AUTO_INCREMENT PRIMARY KEY,
    NomGenre VARCHAR(500)
);

CREATE TABLE IF NOT EXISTS Meuble (
    IdMeuble INT AUTO_INCREMENT PRIMARY KEY,
    NomMeuble VARCHAR(200)
);

CREATE TABLE IF NOT EXISTS Rangement (
    IdRangement INT AUTO_INCREMENT PRIMARY KEY,
    NomRangement VARCHAR(200),
    FkMeuble INT NOT NULL,
    FOREIGN KEY (FkMeuble) REFERENCES Meuble(IdMeuble)
);

CREATE TABLE IF NOT EXISTS ExemplaireLivre (
    IdExemplaire INT AUTO_INCREMENT PRIMARY KEY,
    EtatExemplaire VARCHAR(1000),
    StatutExemplaire VARCHAR(500),
    FkLivre VARCHAR(200) NOT NULL,
    FkRangement INT NOT NULL,
    FOREIGN KEY (FkLivre) REFERENCES Livre(Isbn),
    FOREIGN KEY (FkRangement) REFERENCES Rangement(IdRangement)
);

CREATE TABLE IF NOT EXISTS Etudiant (
    AriseId VARCHAR(50) PRIMARY KEY,
    NomEtudiant VARCHAR(200),
    PrenomEtudiant VARCHAR(200),
    PseudoEtudiant VARCHAR(500),
    PromoEtudiant VARCHAR(10),
    PermissionEtudiant ENUM('Admin', 'User')
);

CREATE TABLE IF NOT EXISTS LivreEtudiantEmprunt (
    IdEmprunt INT AUTO_INCREMENT,
    FkEtudiantEmprunt VARCHAR(50),
    FkExemplaireLivreEmprunt INT,
    DateDebutEmprunt DATETIME,
    DateRetourEmprunt DATETIME,
    PRIMARY KEY (IdEmprunt, FkEtudiantEmprunt, FkExemplaireLivreEmprunt),
    FOREIGN KEY (FkEtudiantEmprunt) REFERENCES Etudiant(AriseId),
    FOREIGN KEY (FkExemplaireLivreEmprunt) REFERENCES ExemplaireLivre(IdExemplaire)
);

CREATE TABLE IF NOT EXISTS LivreEtudiantReserve (
    IdReservation INT,
    FkEtudiantReservation VARCHAR(50),
    FkExemplaireLivreReservation INT,
    DateDebutReservation DATETIME,
    DateFinReservation DATETIME,
    PRIMARY KEY (IdReservation, FkEtudiantReservation, FkExemplaireLivreReservation),
    FOREIGN KEY (FkEtudiantReservation) REFERENCES Etudiant(AriseId),
    FOREIGN KEY (FkExemplaireLivreReservation) REFERENCES ExemplaireLivre(IdExemplaire)
);

CREATE TABLE IF NOT EXISTS GenreLivre (
    FkLivre VARCHAR(200),
    FkGenre INT,
    PRIMARY KEY (FkLivre, FkGenre),
    FOREIGN KEY (FkLivre) REFERENCES Livre(Isbn),
    FOREIGN KEY (FkGenre) REFERENCES Genre(IdGenre)
);

CREATE TABLE IF NOT EXISTS LivreAuteur (
    FkISBN VARCHAR(200),
    FkOLID VARCHAR(30),
    PRIMARY KEY (FkISBN, FkOLID),
    FOREIGN KEY (FkISBN) REFERENCES Livre(Isbn),
    FOREIGN KEY (FkOLID) REFERENCES Auteur(AuteurOLID)
);

CREATE TABLE IF NOT EXISTS Auteur (
    AuteurName VARCHAR(100),
    AuteurOLID VARCHAR(30) PRIMARY KEY
);

