<?php 
class User{
    private ?int $id;
    private string $fullName;
    private string $email;
    private string $passwordHash;
    private string $createdAt;

    function __construct(?int $id,string $fullName,string $email,string $passwordHash,string $createdAt)
    {
        $this->id = $id;
        $this->fullName = $fullName;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->createdAt = $createdAt; 
    }

    public function getId() : ?int
    {
        return $this->id;
    }
    public function getFullName() : string
    {
        return $this->fullName;
    }
    public function getEmail() :string
    {
        return $this->email;
    }
    public function getPasswordHash():string
    {
        return $this->passwordHash;
    }
    public function getCreatedAt():string
    {
        return $this->createdAt;
    }
    public function verifyPassword(string $password):bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
?>