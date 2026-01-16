create database digital_garden_poo;

use digital_garden_poo;

create table utilisateurs (
    id int primary key auto_increment,
    nomComplet varchar(50) not null,
    nomUtilisateur varchar(50) unique,
    motDePasse varchar(50) not null,
    statut varchar(50) check (
        statut in (
            'en_attente',
            'actif',
            'bloque'
        )
    ) default 'en_attente',
    dateInscription date default(curdate())
);

delete from utilisateurs;
delete from themes

delete from notes;

create table roles (
    id int primary key auto_increment,
    role varchar(50) check (
        role in ('gardener', 'admine')
    ) default 'gardener'
);

create table utilisateurRoles (
    id int primary key auto_increment,
    idUtilisateur int,
    idRole int,
    constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs (id),
    constraint FK_roles foreign key (idRole) references roles (id)
);

drop table utilisateurRoles;

create table themes (
    id int primary key auto_increment,
    idUtilisateur int,
    titre varchar(50) not null,
    couleur varchar(50) not null,
    description varchar(200) not null,
    constraint FK_utilisateurs foreign key (idUtilisateur) references utilisateurs (id)
);

alter table themes modify titre varchar(50) unique;

create table notes (
    id int primary key auto_increment,
    idTheme int,
    titre varchar(50) not null,
    importance int,
    contenu text not null,
    dateCreation date default(curdate()),
    constraint CK_importance check (importance between 0 and 5),
    constraint FK_themes foreign key (idTheme) references themes (id)
);

insert into roles (role) values ('gardener'), ('admine');

use digital_garden_poo;

select * from themes;

delete from themes where id = 14;

insert into utilisateurs (nomComplet, nomUtilisateur, motDePasse, statut) values ('Aissa Benaissa', 'aissa123', 'aissa123', 'actif');

select t.*, count(n.id) as 'nbrNotes'
from themes t
join notes n on t.id = n.idTheme
group by t.id;


select * from notes;

select * from themes;

select * from utilisateurs;

update utilisateurs
set
    statut = 'actif',
    nomComplet = 'Morad Benaissa'
where
    nomUtilisateur = 'ffff';
;

select * from utilisateurRoles;

insert into
    themes (
        idUtilisateur,
        titre,
        description,
        couleur
    )
values (
        10,
        'Travail',
        'Notes professionnelles',
        '#3fe51eff'
    ),
    (
        10,
        'Etudes',
        'Notes professionnelles',
        '#1E88E5'
    ),
    (
        10,
        'Personnel',
        'Notes professionnelles',
        '#d41ee5ff'
    ),
    (
        10,
        'Youcode',
        'Notes professionnelles',
        '#1ee53fff'
    );

select u.id, u.nomComplet, u.nomUtilisateur, r.role
from
    utilisateurs u
    join utilisateurroles ur on u.id = ur.idUtilisateur
    join roles r on ur.idRole = r.id;

select n.*
from
    utilisateurs u
    join themes t on u.id = t.idUtilisateur
    join notes n on t.id = n.idTheme
    where u.id = 10;

select n.* 
from themes t 
where t.idUtilisateur = 10 
join notes n on t.id = n.idTheme;

update notes 
set titre = 'love'
where id = 1;

select * from utilisateurRoles;

insert into utilisateurRoles (idUtilisateur, idRole) values (13,2);



select u.id, count(t.id) as 'nbrTheme', count(n.id) as 'nbrNote'
from utilisateurs u
join themes t on u.id = t.idUtilisateur
join notes n on t.id = n.idTheme
group by u.id;




INSERT INTO utilisateurs (nomComplet, nomUtilisateur, motDePasse, statut) VALUES
('Morad Benaissa', 'morad22', 'pass123', 'actif'),
('Aissa Benaissa', 'aissa123', 'aissa123', 'actif'),
('Fatima Zahra', 'fatimaZ', 'fz123', 'en_attente'),
('Ahmed ElM', 'ahmedM', 'ahmed123', 'bloque'),
('Sara Ben', 'saraB', 'sb123', 'actif'),
('Omar Khalid', 'omarK', 'ok123', 'actif'),
('Hassan El', 'hassanE', 'he123', 'en_attente'),
('Khadija A', 'khadijaA', 'ka123', 'actif'),
('Youssef M', 'youssefM', 'ym123', 'bloque'),
('Leila S', 'leilaS', 'ls123', 'actif'),
('Samir T', 'samirT', 'st123', 'actif'),
('Nora H', 'noraH', 'nh123', 'actif'),
('Imane R', 'imaneR', 'ir123', 'en_attente'),
('Reda F', 'redaF', 'rf123', 'actif'),
('Meryem B', 'meryemB', 'mb123', 'actif'),
('Karim L', 'karimL', 'kl123', 'actif'),
('Jihane C', 'jihaneC', 'jc123', 'bloque'),
('Anas D', 'anasD', 'ad123', 'actif'),
('Hiba E', 'hibaE', 'he123', 'actif'),
('Yassine F', 'yassineF', 'yf123', 'actif');

-- ID 1 = admine, les autres = gardener
INSERT INTO utilisateurRoles (idUtilisateur, idRole) VALUES
(1, 2),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1);


INSERT INTO themes (idUtilisateur, titre, description, couleur) VALUES
(18, 'Etudes', 'Notes études', '#1E88E5'),
(18, 'Personnel', 'Notes personnelles', '#d41ee5ff'),
(18, 'Projets', 'Projets en cours', '#1ee53fff'),
(18, 'Loisirs', 'Notes loisirs', '#FF5733'),
(18, 'Youcode', 'Notes YouCode', '#9C27B0'),
(18, 'Voyage', 'Plans de voyage', '#FF9800'),
(18, 'Santé', 'Notes santé', '#4CAF50'),
(18, 'Finances', 'Notes finances', '#03A9F4'),
(18, 'Famille', 'Notes famille', '#E91E63'),
(18, 'Musique', 'Notes musique', '#00BCD4'),
(18, 'Lecture', 'Notes lecture', '#8BC34A'),
(18, 'Sport', 'Notes sport', '#FFEB3B'),
(18, 'Cuisine', 'Notes cuisine', '#FF5722'),
(18, 'ProjetsPerso', 'Notes projets perso', '#795548'),
(18, 'Travail2', 'Notes travail', '#607D8B'),
(18, 'Etudes2', 'Notes études', '#9E9E9E'),
(18, 'Personnel2', 'Notes personnelles', '#673AB7'),
(18, 'Projets2', 'Projets en cours', '#3F51B5'),
(18, 'Loisirs2', 'Notes loisirs', '#CDDC39');

select * from themes;

INSERT INTO notes (idTheme, titre, importance, contenu) VALUES
(73, 'Réunion client', 4, 'Préparer les points pour la réunion avec le client'),
(73, 'Planning semaine', 3, 'Organisation des tâches de la semaine'),

(74, 'Révision Java', 5, 'Réviser les concepts OOP et collections'),
(74, 'Cours SQL', 4, 'Revoir les jointures et sous-requêtes'),

(75, 'Objectifs personnels', 3, 'Fixer des objectifs clairs pour le mois'),
(75, 'Routine quotidienne', 2, 'Améliorer la discipline quotidienne'),

(76, 'Projet Digital Garden', 5, 'Finaliser la gestion des thèmes et notes'),
(76, 'Mini projet JS', 4, 'Créer un CRUD avec fetch API'),

(77, 'Temps libre', 1, 'Regarder un film ce weekend'),
(77, 'Jeux vidéo', 2, 'Jouer 1h après le travail'),

(78, 'YouCode devoir', 5, 'Terminer le devoir PHP MVC'),
(78, 'Préparation examen', 4, 'Réviser Java avancé'),

(79, 'Voyage été', 3, 'Choisir une destination pour l’été'),
(79, 'Budget voyage', 2, 'Estimer les dépenses'),

(80, 'Sport', 4, 'Aller à la salle 3 fois par semaine'),
(80, 'Sommeil', 3, 'Dormir au moins 7 heures'),

(81, 'Budget mensuel', 5, 'Suivre les dépenses mensuelles'),
(81, 'Épargne', 4, 'Mettre de côté 20% des revenus'),

(82, 'Famille appel', 2, 'Appeler la famille ce dimanche'),
(82, 'Événement familial', 3, 'Préparer une réunion familiale'),

(83, 'Musique chill', 1, 'Créer une playlist relaxante'),
(83, 'Guitare', 2, 'Apprendre un nouvel accord'),

(84, 'Livre Java', 4, 'Lire 20 pages par jour'),
(84, 'Article tech', 3, 'Lire un article sur l’IA'),

(85, 'Entraînement cardio', 5, 'Courir 30 minutes'),
(85, 'Étirements', 2, 'Faire des étirements après le sport'),

(86, 'Recette tajine', 3, 'Essayer une nouvelle recette'),
(86, 'Liste courses', 2, 'Acheter les ingrédients nécessaires'),

(87, 'Idée startup', 4, 'Noter une idée de projet perso'),
(87, 'Objectifs projet', 5, 'Définir les fonctionnalités'),

(88, 'Tâches urgentes', 4, 'Terminer les tâches en retard'),

(89, 'Révision maths', 3, 'Revoir les probabilités'),

(90, 'Journal personnel', 2, 'Écrire ses pensées du jour'),

(91, 'Planification projet', 5, 'Découper le projet en étapes'),

(92, 'Détente', 1, 'Prendre du temps pour se reposer');
