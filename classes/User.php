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
}
?>