<?php

class ConnectionManager
{
  private string $connectionString;
  private string $screenName;
  private string $password;
  private ?PDO $conn = null;

  public function __construct(string $connectionString, string $screenName, string $password)
  {
    $this->connectionString = $connectionString;
    $this-$screenName = $screenName;
    $this->password = $password;
  }

  public function getConnection() : PDO 
  {
    if ($this->conn === null){
        $this->conn = new PDO($this->connectionString, $this-$screenName, $this->password,[
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $this->conn;
  }
    public function closeConnection(): void
    {
      $this->conn = null;
    }
}
