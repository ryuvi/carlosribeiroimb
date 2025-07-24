<?php

class Database
{
    private static $instance = null;

    public function __construct() {}
    public function __clone() {}
    public function __wakeup() {}

    public static function getInstance()
    {
        if (self::$instance === null) {
            $host = DB_HOST;
            $database = DB_NAME;
            $user = DB_USER;
            $password = DB_PASS;
            $charset = DB_CHARSET;

            $dsn = "mysql:host=$host;dbname=$database;charset=$charset";
            $options = array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_AUTOCOMMIT => 1,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            );

            try {
                self::$instance = new PDO($dsn, $user, $password, $options);
                self::criarTabelasSeNaoExistem(self::$instance);
                self::seedInitialData(self::$instance);
            } catch (PDOException $e) {
                die("Erro na conexão: " . $e->getMessage());
            }
        }

        return self::$instance;
    }

    private static function criarTabelasSeNaoExistem($pdo) {
        $queries = array(
            // Tabela users
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                username VARCHAR(150) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                profile_picture VARCHAR(255) DEFAULT NULL,
                telefone VARCHAR(20) DEFAULT NULL,
                status TINYINT DEFAULT 1,
                slug VARCHAR(255) NOT NULL UNIQUE,
                role ENUM('admin','user','moderator') DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Tabela categories
            "CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                parent_id INT DEFAULT NULL,
                name VARCHAR(100) NOT NULL,
                slug VARCHAR(150) NOT NULL UNIQUE,
                cover VARCHAR(255) DEFAULT NULL,
                FOREIGN KEY (parent_id) REFERENCES categories(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Tabela ads
            "CREATE TABLE IF NOT EXISTS ads (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                category_id INT DEFAULT NULL,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                status TINYINT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                slug VARCHAR(255) NOT NULL UNIQUE,
                FOREIGN KEY (user_id) REFERENCES users(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                FOREIGN KEY (category_id) REFERENCES categories(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Tabela attributes
            "CREATE TABLE IF NOT EXISTS attributes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                input_type ENUM('text','select','number','date','checkbox') NOT NULL,
                options TEXT DEFAULT NULL,
                filtro TINYINT DEFAULT 0,
                category_id INT DEFAULT NULL,
                FOREIGN KEY (category_id) REFERENCES categories(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Tabela ad_attribute_values
            "CREATE TABLE IF NOT EXISTS ad_attribute_values (
                id INT AUTO_INCREMENT PRIMARY KEY,
                ad_id INT NOT NULL,
                attribute_id INT NOT NULL,
                value VARCHAR(255) NOT NULL,
                FOREIGN KEY (ad_id) REFERENCES ads(id)
                    ON DELETE CASCADE ON UPDATE CASCADE,
                FOREIGN KEY (attribute_id) REFERENCES attributes(id)
                    ON DELETE CASCADE ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Tabela ad_media
            "CREATE TABLE IF NOT EXISTS ad_media (
                id INT AUTO_INCREMENT PRIMARY KEY,
                ad_id INT NOT NULL,
                file_path VARCHAR(255) NOT NULL,
                file_type ENUM('image','video') NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (ad_id) REFERENCES ads(id)
                    ON DELETE CASCADE ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            // Índices adicionais para performance
            "CREATE INDEX idx_ads_user ON ads(user_id);",
            "CREATE INDEX idx_ads_category ON ads(category_id);",
            "CREATE INDEX idx_categories_parent ON categories(parent_id);",
            "CREATE INDEX idx_attributes_category ON attributes(category_id);",
            "CREATE INDEX idx_ad_attr_values_ad ON ad_attribute_values(ad_id);",
            "CREATE INDEX idx_ad_attr_values_attr ON ad_attribute_values(attribute_id);"

        );

        foreach ($queries as $sql) {
            try {
                $pdo->exec($sql);
            } catch (PDOException $e) {
                // Pode logar ou ignorar, conforme desejar
                // error_log("Erro ao criar tabela: " . $e->getMessage());
            }
        }
    }

    private static function seedInitialData($pdo)
    {
        try {
            // Verifica se já tem usuários (para evitar duplicação)
            $stmt = $pdo->query("SELECT COUNT(*) FROM users");
            $count = $stmt->fetchColumn();
            if ($count > 0) {
                return; // Já existem dados
            }

            // Hash simples só pra exemplo, use algo mais seguro em produção
            $passwordHash = md5('admin');

            // Inserir usuário admin
            $stmt = $pdo->prepare("INSERT INTO users (name, email, username, password, profile_picture, telefone, slug, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute(array(
                'Admin',                     // name
                'admin@example.com',         // email
                'admin',                     // username
                $passwordHash,               // password
                null,                        // profile_picture
                null,                        // telefone
                'admin',                     // slug
                'admin'                      // role
            ));


            // Inserir categorias básicas
            $categories = array(
                array('name' => 'Veículos', 'slug' => 'veiculos', 'parent_id' => null, 'cover' => null),
                array('name' => 'Imóveis', 'slug' => 'imoveis', 'parent_id' => null, 'cover' => null),
                array('name' => 'Eletrônicos', 'slug' => 'eletronicos', 'parent_id' => null, 'cover' => null),
            );

            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, parent_id, cover) VALUES (?, ?, ?, ?)");
            foreach ($categories as $cat) {
                $stmt->execute(array($cat['name'], $cat['slug'], $cat['parent_id'], $cat['cover']));
            }

            // Pega id da categoria 'Veículos'
            $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
            $stmt->execute(array('veiculos'));
            $veiculosId = $stmt->fetchColumn();

            if ($veiculosId) {
                $attributes = array(
                    array('name' => 'Marca', 'input_type' => 'text', 'category_id' => $veiculosId),
                    array('name' => 'Ano', 'input_type' => 'number', 'category_id' => $veiculosId),
                    array('name' => 'Cor', 'input_type' => 'text', 'category_id' => $veiculosId),
                );

                $stmt = $pdo->prepare("INSERT INTO attributes (name, input_type, category_id) VALUES (?, ?, ?)");
                foreach ($attributes as $attr) {
                    $stmt->execute(array($attr['name'], $attr['input_type'], $attr['category_id']));
                }
            }

        } catch (PDOException $e) {
            error_log("Erro ao inserir seed inicial: " . $e->getMessage());
        }
    }
}
