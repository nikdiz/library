<?
class DB
{
    private $conn;

    public function __construct($config)
    {
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        $this->conn = new PDO($dsn, $config['username'], $config['pass'], $config['options']);
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function findAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    public function find($sql, $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }
}
?>