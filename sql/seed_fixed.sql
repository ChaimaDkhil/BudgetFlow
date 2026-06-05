USE budgetflow;

-- Catégories par défaut
INSERT INTO categories (nom, icone, couleur, type, is_default) VALUES
('Alimentation',  'fa-utensils',       '#10b981', 'expense', 1),
('Transport',     'fa-car',            '#3b82f6', 'expense', 1),
('Logement',      'fa-home',           '#8b5cf6', 'expense', 1),
('Santé',         'fa-heartbeat',      '#ef4444', 'expense', 1),
('Loisirs',       'fa-gamepad',        '#f59e0b', 'expense', 1),
('Études',        'fa-graduation-cap', '#06b6d4', 'expense', 1),
('Vêtements',     'fa-tshirt',         '#ec4899', 'expense', 1),
('Factures',      'fa-file-invoice',   '#64748b', 'expense', 1),
('Salaire',       'fa-briefcase',      '#10b981', 'income',  1),
('Freelance',     'fa-laptop-code',    '#6366f1', 'income',  1),
('Autres revenus','fa-plus-circle',    '#14b8a6', 'income',  1),
('Divers',        'fa-ellipsis-h',     '#94a3b8', 'both',    1);

-- Note: Le compte admin est créé via setup.php
