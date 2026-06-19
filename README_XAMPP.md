# Gestão de Eventos - Configuração XAMPP

Este projeto foi convertido para usar MySQL/XAMPP em vez de SQLite.

## Requisitos
- XAMPP instalado
- Apache e MySQL activos no XAMPP

## Configuração da Base de Dados

### Opção 1: Usar o script SQL (Recomendado)
1. Abra o phpMyAdmin (http://localhost/phpmyadmin)
2. Clique em "Importar"
3. Seleccione o ficheiro `setup_mysql.sql`
4. Clique em "Executar"

### Opção 2: Usar o script PHP
1. Certifique-se que o MySQL está activo no XAMPP
2. Execute no terminal: `php db_setup.php`

## Configuração da Ligação

A configuração da base de dados está em `includes/db.php`. Se necessário, altere as credenciais:

```php
return [
    'host' => 'localhost',
    'dbname' => 'eventos_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];
```

## Utilizador Admin

Após a configuração, pode fazer login com:
- **Username**: admin
- **Password**: admin123

## Dados dos Eventos

O sistema já inclui 6 eventos reais:
1. Web Summit 2026 - Altice Arena, Lisboa
2. Conferência de Inteligência Artificial - Centro de Congressos de Lisboa
3. Workshop de UX Design - Sala de Workshops, Porto
4. Hackathon Portugal 2026 - Fábrica de Startups, Lisboa
5. Summit de E-commerce - Hotel Sheraton, Lisboa
6. Festival de Criatividade - Culturgest, Lisboa

## Estrutura do Projecto

- `includes/db.php` - Ligação à base de dados MySQL
- `includes/eventos.php` - Funções para gestão de eventos
- `includes/utilizadores.php` - Funções para gestão de utilizadores
- `includes/auth.php` - Autenticação de sessões
- `setup_mysql.sql` - Script SQL para criar a base de dados
- `db_setup.php` - Script PHP para criar a base de dados

## Páginas Principais

- `index.php` - Página inicial (index.html redireciona para index.php)
- `eventos.php` - Catálogo de eventos
- `detalhes.php` - Detalhes do evento e inscrição
- `dashboard.php` - Dashboard do gestor
- `login.php` - Login
- `registo.php` - Registo de utilizadores
- `consultar_acessos.php` - Consultar registos de acesso

## Notas

- Todos os dados são agora armazenados em MySQL em vez de SQLite
- O dashboard mostra dados reais da base de dados
- O sistema usa PDO para segurança contra SQL injection
- As passwords são encriptadas com password_hash
