SET client_encoding TO 'UTF8';

-- Seed de Categorias Iniciais para Workaholic
INSERT INTO categories (name, slug, type, sort_order) VALUES
('Tecnologia e Programação', 'tecnologia-e-programacao', 'both', 1),
('Design e Criatividade', 'design-e-criatividade', 'both', 2),
('Escrita e Tradução', 'escrita-e-traducao', 'both', 3),
('Marketing e Vendas', 'marketing-e-vendas', 'both', 4),
('Vídeo e Animação', 'video-e-animacao', 'both', 5),
('Administrativo e Suporte', 'administrativo-e-suporte', 'both', 6),
('Consultoria e Jurídico', 'consultoria-e-juridico', 'both', 7),
('Engenharia e Arquitetura', 'engenharia-e-arquitetura', 'both', 8),
('Saúde e Bem-estar', 'saude-e-bem-estar', 'both', 9),
('Eventos e Gastronomia', 'eventos-e-gastronomia', 'both', 10)
ON CONFLICT (slug) DO NOTHING;

-- Subcategorias de Tecnologia (Exemplo)
INSERT INTO categories (parent_id, name, slug, type, sort_order) VALUES
((SELECT id FROM categories WHERE slug='tecnologia-e-programacao'), 'Desenvolvimento Web', 'desenvolvimento-web', 'both', 1),
((SELECT id FROM categories WHERE slug='tecnologia-e-programacao'), 'Mobile Apps', 'mobile-apps', 'both', 2),
((SELECT id FROM categories WHERE slug='tecnologia-e-programacao'), 'Data Science', 'data-science', 'both', 3),
((SELECT id FROM categories WHERE slug='tecnologia-e-programacao'), 'Segurança da Informação', 'seguranca-da-informacao', 'both', 4)
ON CONFLICT (slug) DO NOTHING;

-- Subcategorias de Design
INSERT INTO categories (parent_id, name, slug, type, sort_order) VALUES
((SELECT id FROM categories WHERE slug='design-e-criatividade'), 'Logotipos e Branding', 'logotipos-e-branding', 'both', 1),
((SELECT id FROM categories WHERE slug='design-e-criatividade'), 'UI/UX Design', 'ui-ux-design', 'both', 2),
((SELECT id FROM categories WHERE slug='design-e-criatividade'), 'Ilustração', 'ilustracao', 'both', 3)
ON CONFLICT (slug) DO NOTHING;
