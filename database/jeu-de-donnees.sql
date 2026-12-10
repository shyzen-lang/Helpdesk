USE helpdesk;

INSERT INTO users (firstname, lastname, email, password, role) VALUES
('Alice', 'Martin', 'alice.martin@helpdesk.fr',
 '$2y$10$vjzcGPkEO37KkdGVHeCXWuHa2Q6MRmRzjaglCWLMKH/BIky52MhMe', 'user'),
('Karim', 'Dupont', 'karim.dupont@helpdesk.fr',
 '$2y$10$vjzcGPkEO37KkdGVHeCXWuHa2Q6MRmRzjaglCWLMKH/BIky52MhMe', 'technician');

INSERT INTO tickets (title, description, priority, status, user_id) VALUES
('Écran noir au démarrage', 'Le poste reste sur un écran noir.', 'high', 'open',
 (SELECT id FROM users WHERE email = 'alice.martin@helpdesk.fr')),
('Problème de messagerie', 'Impossible denvoyer des e-mails.', 'normal', 'in_progress',
 (SELECT id FROM users WHERE email = 'alice.martin@helpdesk.fr'));