<?php

class BaseModel
{
    protected static $table = '';
    protected static $mysqli;
    protected static $queryParts = array();
    protected static $bindings = array();

    public $id;

    public function __construct($dados = array())
    {
        self::$mysqli = Database::getInstance();
        foreach ($dados as $chave => $valor) {
            $this->$chave = $valor;
        }
    }

    public function save()
    {
        $props = get_object_vars($this);

        if ($this->id) {
            $propsCopy = $props;
            unset($propsCopy['id']);

            $sets = array();
            $values = array();
            foreach ($propsCopy as $chave => $valor) {
                $sets[] = "$chave = ?";
                $values[] = $valor;
            }
            $values[] = $this->id;
            $sql = "UPDATE " . static::$table . " SET " . implode(', ', $sets) . " WHERE id = ?";
            $stmt = self::prepareAndExecute($sql, $values);
            return $stmt !== false;
        } else {
            if (!isset($this->id) || $this->id == NULL) {
                unset($props['id']);
            }

            $campos = array_keys($props);
            $values = array_values($props);
            $placeholders = array_fill(0, count($values), '?');

            $sql = "INSERT INTO " . static::$table . " (" . implode(', ', $campos) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = self::prepareAndExecute($sql, $values);

            if ($stmt) {
                $this->id = self::$mysqli->insert_id;
                return true;
            }

            return false;
        }
    }

    public function delete()
    {
        if (!$this->id) return false;
        $sql = "DELETE FROM " . static::$table . " WHERE id = ?";
        $stmt = self::prepareAndExecute($sql, [$this->id]);
        return $stmt !== false;
    }

    public static function find($id)
    {
        self::$mysqli = Database::getInstance();
        $stmt = self::prepareAndExecute("SELECT * FROM " . static::$table . " WHERE id = ?", [$id]);
        $res = $stmt->get_result();
        $dados = $res->fetch_assoc();
        return $dados ? new static($dados) : null;
    }

    public static function findBySlug($slug)
    {
        self::$mysqli = Database::getInstance();
        $stmt = self::prepareAndExecute("SELECT * FROM " . static::$table . " WHERE slug = ?", [$slug]);
        $res = $stmt->get_result();
        $dados = $res->fetch_assoc();
        return $dados ? new static($dados) : null;
    }

    public static function all()
    {
        self::$mysqli = Database::getInstance();
        $result = self::$mysqli->query("SELECT * FROM " . static::$table);
        $resultados = [];
        while ($row = $result->fetch_assoc()) {
            $resultados[] = new static($row);
        }
        return $resultados;
    }

    public static function first($qtd = 1)
    {
        self::$mysqli = Database::getInstance();
        $result = self::$mysqli->query("SELECT * FROM " . static::$table . " LIMIT " . intval($qtd));
        $resultados = [];
        while ($row = $result->fetch_assoc()) {
            $resultados[] = new static($row);
        }
        return $resultados;
    }

    // --- Query builder ---

    public static function where($campo, $valor)
    {
        static::$queryParts['where'][] = "$campo = ?";
        static::$bindings[] = $valor;
        return new static;
    }

    public static function lessThen($campo, $valor)
    {
        static::$queryParts['where'][] = "$campo < ?";
        static::$bindings[] = $valor;
        return new static;
    }

    public static function greaterThen($campo, $valor)
    {
        static::$queryParts['where'][] = "$campo > ?";
        static::$bindings[] = $valor;
        return new static;
    }

    public static function whereIn($campo, $array)
    {
        if (empty($array)) return new static;

        $placeholders = array_fill(0, count($array), '?');
        static::$queryParts['where'][] = "$campo IN (" . implode(', ', $placeholders) . ")";
        static::$bindings = array_merge(static::$bindings, $array);
        return new static;
    }

    public static function like($campo, $valor)
    {
        static::$queryParts['where'][] = "$campo LIKE ?";
        static::$bindings[] = $valor;
        return new static;
    }

    public function orderBy($campo, $direction = 'ASC')
    {
        static::$queryParts['order'] = "ORDER BY $campo " . strtoupper($direction);
        return $this;
    }

    public function limit($quantidade)
    {
        static::$queryParts['limit'] = "LIMIT " . intval($quantidade);
        return $this;
    }

    public function offset($quantidade)
    {
        static::$queryParts['offset'] = "OFFSET " . intval($quantidade);
        return $this;
    }

    public function get()
    {
        $sql = "SELECT * FROM " . static::$table;

        if (!empty(static::$queryParts['where'])) {
            $sql .= " WHERE " . implode(' AND ', static::$queryParts['where']);
        }

        if (!empty(static::$queryParts['order'])) {
            $sql .= " " . static::$queryParts['order'];
        }

        if (!empty(static::$queryParts['limit'])) {
            $sql .= " " . static::$queryParts['limit'];
        }

        if (!empty(static::$queryParts['offset'])) {
            $sql .= " " . static::$queryParts['offset'];
        }

        $stmt = self::prepareAndExecute($sql, static::$bindings);
        $res = $stmt->get_result();

        $resultados = [];
        while ($row = $res->fetch_assoc()) {
            $resultados[] = new static($row);
        }

        static::$queryParts = [];
        static::$bindings = [];

        return $resultados;
    }

    public static function count($campo = null, $valor = null)
    {
        self::$mysqli = Database::getInstance();
        $tabela = static::$table;

        if ($campo && $valor !== null) {
            $stmt = self::prepareAndExecute("SELECT COUNT(*) as total FROM `$tabela` WHERE `$campo` = ?", [$valor]);
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            return (int)$row['total'];
        } else {
            $res = self::$mysqli->query("SELECT COUNT(*) as total FROM `$tabela`");
            $row = $res->fetch_assoc();
            return (int)$row['total'];
        }
    }

    public function hasMany($relatedClass, $foreignKey)
    {
        require_once $relatedClass . '.php';
        return call_user_func([ $relatedClass, 'where' ], $foreignKey, $this->id)->get();
    }

    public function belongsTo($relatedClass, $foreignKey)
    {
        require_once $relatedClass . '.php';
        return call_user_func([ $relatedClass, 'find' ], $this->$foreignKey);
    }

    // Função de suporte para preparar e bindar
    private static function prepareAndExecute($sql, $params = [])
    {
        $stmt = self::$mysqli->prepare($sql);
        if (!$stmt) return false;

        if (!empty($params)) {
            $types = str_repeat('s', count($params)); // pode adaptar pra int/float se quiser
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            return false;
        }

        return $stmt;
    }

    public function gerarUUIDv4()
    {
        $dados = '';
        for ($i = 0; $i < 16; $i++) {
            $dados .= chr(mt_rand(0, 255));
        }

        $dados[6] = chr(ord($dados[6]) & 0x0f | 0x40);
        $dados[8] = chr(ord($dados[8]) & 0x3f | 0x80);

        $hex = bin2hex($dados);

        return sprintf('%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12)
        );
    }
}
