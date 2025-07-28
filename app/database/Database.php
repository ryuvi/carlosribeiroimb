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

            $mysqli = new mysqli($host, $user, $password, $database);

            if ($mysqli->connect_error) {
                die("Erro na conexão: " . $mysqli->connect_error);
            }

            $mysqli->set_charset($charset);

            self::$instance = $mysqli;
            self::criarTabelasSeNaoExistem($mysqli);
            self::seedInitialData($mysqli);
        }

        return self::$instance;
    }

    private static function criarTabelasSeNaoExistem($mysqli)
    {
        $queries = array(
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

            "CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                parent_id INT DEFAULT NULL,
                name VARCHAR(100) NOT NULL,
                slug VARCHAR(150) NOT NULL UNIQUE,
                cover VARCHAR(255) DEFAULT NULL,
                FOREIGN KEY (parent_id) REFERENCES categories(id)
                    ON DELETE SET NULL ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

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

            "CREATE TABLE IF NOT EXISTS ad_media (
                id INT AUTO_INCREMENT PRIMARY KEY,
                ad_id INT NOT NULL,
                file_path VARCHAR(255) NOT NULL,
                file_type ENUM('image','video') NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (ad_id) REFERENCES ads(id)
                    ON DELETE CASCADE ON UPDATE CASCADE
            ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;",

            "CREATE INDEX idx_ads_user ON ads(user_id);",
            "CREATE INDEX idx_ads_category ON ads(category_id);",
            "CREATE INDEX idx_categories_parent ON categories(parent_id);",
            "CREATE INDEX idx_attributes_category ON attributes(category_id);",
            "CREATE INDEX idx_ad_attr_values_ad ON ad_attribute_values(ad_id);",
            "CREATE INDEX idx_ad_attr_values_attr ON ad_attribute_values(attribute_id);"
        );

        foreach ($queries as $sql) {
            if (!$mysqli->query($sql)) {
                //error_log("Erro ao criar tabela: " . $mysqli->error);
            }
        }
    }

    private static function seedInitialData($mysqli)
    {
        try {
            $result = $mysqli->query("SELECT COUNT(*) as count FROM users");
            $row = $result->fetch_assoc();
            if ($row['count'] > 0) return;

            $passwordHash = md5('admin');

            $name = 'Admin';
            $email = 'admin@example.com';
            $username = 'admin';
            $password = $passwordHash;
            $profile_picture = null;
            $telefone = null;
            $slug = 'admin';
            $role = 'admin';

            $stmt = $mysqli->prepare("INSERT INTO users (name, email, username, password, profile_picture, telefone, slug, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $name, $email, $username, $password, $profile_picture, $telefone, $slug, $role);

            $stmt->execute();

            $categories = [
                ['Veículos', 'veiculos', null, null],
                ['Imóveis', 'imoveis', null, null],
                ['Eletrônicos', 'eletronicos', null, null],
            ];

            $stmt = $mysqli->prepare("INSERT INTO categories (name, slug, parent_id, cover) VALUES (?, ?, ?, ?)");
            foreach ($categories as $cat) {
                $stmt->bind_param("ssis", $cat[0], $cat[1], $cat[2], $cat[3]);
                $stmt->execute();
            }

            $stmt = $mysqli->prepare("SELECT id FROM categories WHERE slug = ?");
            $slugVeiculos = 'veiculos';
            $stmt->bind_param("s", $slugVeiculos);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $veiculosId = $row ? $row['id'] : null;

            if ($veiculosId) {
                $attributes = [
                    ['Marca', 'text', $veiculosId],
                    ['Ano', 'number', $veiculosId],
                    ['Cor', 'text', $veiculosId],
                ];

                $stmt = $mysqli->prepare("INSERT INTO attributes (name, input_type, category_id) VALUES (?, ?, ?)");
                foreach ($attributes as $attr) {
                    $stmt->bind_param("ssi", $attr[0], $attr[1], $attr[2]);
                    $stmt->execute();
                }
            }
        } catch (Exception $e) {
            error_log("Erro ao inserir seed inicial: " . $e->getMessage());
        }
    }
}
