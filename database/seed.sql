-- Helpdesk : données de démonstration (fictives)
-- Mot de passe de tous les comptes : MotDePasseTest123!  (stocké haché)
-- A exécuter après schema.sql, sur une base vide.

USE helpdesk;

INSERT INTO users (firstname, lastname, email, password, role) VALUES
('Alice', 'Martin', 'alice@helpdesk.test',
 '$2y$10$NwgjDuWfKkxHjQvBIIa27OR.k9s1etiT5LNWCxklytaDlqvbNDIAC', 'user'),
('Bob', 'Durand', 'bob@helpdesk.test',
 '$2y$10$NwgjDuWfKkxHjQvBIIa27OR.k9s1etiT5LNWCxklytaDlqvbNDIAC', 'user'),
('Tom', 'Technicien', 'tech@helpdesk.test',
 '$2y$10$NwgjDuWfKkxHjQvBIIa27OR.k9s1etiT5LNWCxklytaDlqvbNDIAC', 'technician'),
('Admin', 'Helpdesk', 'admin@helpdesk.test',
 '$2y$10$NwgjDuWfKkxHjQvBIIa27OR.k9s1etiT5LNWCxklytaDlqvbNDIAC', 'admin');

INSERT INTO tickets (title, description, priority, status, user_id) VALUES
('Écran noir au démarrage', 'Le poste de l''accueil reste sur un écran noir.', 'urgent', 'open',
 (SELECT id FROM users WHERE email = 'alice@helpdesk.test')),
('Problème de messagerie', 'Impossible d''envoyer des e-mails depuis ce matin.', 'normal', 'in_progress',
 (SELECT id FROM users WHERE email = 'alice@helpdesk.test')),
('Imprimante hors service', 'Bourrage papier permanent au 2e étage.', 'high', 'waiting',
 (SELECT id FROM users WHERE email = 'bob@helpdesk.test')),
('Souris défectueuse', 'La souris ne répond plus du tout.', 'low', 'closed',
 (SELECT id FROM users WHERE email = 'bob@helpdesk.test'));