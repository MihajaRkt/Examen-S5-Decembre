INSERT INTO categorie(libelle) VALUES
('4 roues'),
('2 roues');

INSERT INTO marque(libelle) VALUES
('TOYOTA'),
('Volswagen');

insert into statutEntretien(libelle) VALUES 
('PLANIFIEE'),
('EN COURS'),
('TERMINEE');

insert into typeEntretien(libelle) VALUES
('Revision moteur'),
('Vidange'),
('Freinage'),
('Pneumatique'),
('Diagnostic');


select ev.id, ev.dateEntretien, v.nom, s.libelle, t.libelle from entretienVehicule ev join vehicule v on ev.id = v.id
join statutEntretien s on s.id = ev.id
join  typeEntretien t on t.id = ev.id;