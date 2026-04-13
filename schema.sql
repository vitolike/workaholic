SET client_encoding TO 'UTF8';

-- Tabela de Roles
CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT
);

-- Inserindo Roles Padrão
INSERT INTO roles (name, description) VALUES
('super_admin', 'Acesso irrestrito ao sistema'),
('admin', 'Administrador com escopo geral'),
('moderator', 'Acesso a moderação e reportes'),
('professional', 'Conta profissional/freelancer'),
('client', 'Cliente que contrata'),
('company', 'Conta empresarial')
ON CONFLICT (name) DO NOTHING;

-- Tabela de Usuários
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    role_id INTEGER REFERENCES roles(id),
    account_type VARCHAR(20) DEFAULT 'client', -- 'professional', 'client', 'company'
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    avatar VARCHAR(255),
    cover_image VARCHAR(255),
    bio TEXT,
    headline VARCHAR(200),
    city VARCHAR(100),
    state VARCHAR(50),
    country VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    is_verified BOOLEAN DEFAULT FALSE,
    risk_score INTEGER DEFAULT 0,
    last_login_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL
);

-- Tabela de Contatos Externos (Tentativas)
CREATE TABLE IF NOT EXISTS contact_violation_attempts (
    id SERIAL PRIMARY KEY,
    user_id INTEGER REFERENCES users(id),
    conversation_id VARCHAR(50),
    raw_content TEXT,
    detected_pattern VARCHAR(50),
    action_taken VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir usuário Admin de Teste
INSERT INTO users (role_id, account_type, first_name, last_name, username, email, password_hash)
VALUES (
    (SELECT id FROM roles WHERE name='super_admin'), 'company', 'Super', 'Admin', 'super_admin', 'admin@workaholic.app',
    '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm' -- senha padrao: secret
) ON CONFLICT (email) DO NOTHING;
