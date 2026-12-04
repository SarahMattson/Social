<?php

class User
{
    private ?int $UserId;
    private ?string $UserName;
    private ?string $Password;
    private ?string $FirstName;
    private ?string $LastName;
    private ?string $Address;
    private ?string $Province;
    private ?string $PostalCode;
    private ?string $PhoneNumber;
    private ?string $Email;
    private ?string $DateAdded;
    private ?string $ProfImage;
    private ?string $Location;


    public function __construct(
        ?int $UserId = null,
        ?string $UserName = null,
        ?string $Password = null,
        ?string $FirstName = null,
        ?string $LastName = null,
        ?string $Address = null,
        ?string $Province = null,
        ?string $PostalCode = null,
        ?string $PhoneNumber = null,
        ?string $Email = null,
        ?string $DateAdded = null,
        ?string $ProfImage = "elonsilouette.jpg",
        ?string $Location = "null"
    ) {
        $this->UserId = $UserId;
        $this->UserName = $UserName;
        $this->Password = $Password;
        $this->FirstName = $FirstName;
        $this->LastName = $LastName;
        $this->Address = $Address;
        $this->Province = $Province;
        $this->PostalCode = $PostalCode;
        $this->PhoneNumber = $PhoneNumber;
        $this->Email = $Email;
        $this->DateAdded = $DateAdded;
        $this->ProfImage = $ProfImage;
        $this->Location = $Location;
    }

    public function getUserId(): ?int
    {
        return $this->UserId;
    }

    public function setUserId(int $UserId): void
    {
        $this->UserId = $UserId;
    }

    public function getUserName(): ?string
    {
        return $this->UserName;
    }

    public function setUserName(string $UserName): void
    {
        $this->UserName = $UserName;
    }

    public function getPassword(): ?string
    {
        return $this->Password;
    }

    public function setPassword(string $Password): void
    {
        $this->Password = $Password;
    }

    public function getFirstName(): ?string
    {
        return $this->FirstName;
    }

    public function setFirstName(string $FirstName): void
    {
        $this->FirstName = $FirstName;
    }

    public function getLastName(): ?string
    {
        return $this->LastName;
    }

    public function setLastName(string $LastName): void
    {
        $this->LastName = $LastName;
    }

    public function getAddress(): ?string
    {
        return $this->Address;
    }

    public function setAddress(?string $Address): void 
    {
        $this->Address = $Address;
    }

    public function getProvince(): ?string
    {
        return $this->Province;
    }

    public function setProvince(?string $Province): void 
    {
        $this->Province = $Province;
    }

    
    public function getPostalCode(): ?string
    {
        return $this->PostalCode;
    }

    public function setPostalCode(?string $PostalCode): void 
    {
        $this->PostalCode = $PostalCode;
    }

    
    public function getPhoneNumber(): ?string
    {
        return $this->PhoneNumber;
    }

    public function setPhoneNumber(?string $PhoneNumber): void 
    {
        $this->PhoneNumber = $PhoneNumber;
    }

    
    public function getEmail(): ?string
    {
        return $this->Email;
    }

    public function setEmail(?string $Email): void 
    {
        $this->Email = $Email;
    }

    
    public function getDateAdded(): ?string
    {
        return $this->DateAdded;
    }

    public function setDateAdded(?string $DateAdded): void 
    {
        $this->DateAdded = $DateAdded;
    }

    
    public function getProfImage(): ?string
    {
        return $this->ProfImage;
    }

    public function setProfImage(?string $ProfImage): void 
    {
        $this->ProfImage = $ProfImage;
    }

    public function getLocation(): ?string
    {
        return $this->Location;
    }

    public function setLocation(?string $Location): void 
    {
        $this->Location = $Location;
    }

    public function Login (PDO $conn, string $screenName, string $rawPassword) : bool {
            $stmt = $conn->prepare("SELECT user_id, screen_name, password FROM users
                                    WHERE screen_name = :screen_name");
            $stmt->execute(["screen_name" => $screenName]);
            $userData = $stmt->fetch();

            if ($userData && password_verify($rawPassword, $userData["password"])){
                $this->UserId = (int) $userData["user_id"];
                $this->UserName = $userData["screen_name"];
                return true;
        }
        return false;
    }

    public function Signup (PDO $conn): bool {
        $rawPassword = $this->getPassword() ?? "";
        $hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO 
            users (first_name, last_name, screen_name, password, address, province, postal_code, contact_number, email, location) 
            VALUES (:first, :last, :screen_name, :password, :address, :province, :postal_code, :contact_number, :email, :location)");
        return $stmt->execute([
            "first" => $this->getFirstName(),
            "last" => $this->getLastName(),
            "screen_name" => $this->getUserName(),
            "password" => $hashedPassword,
            "address" => $this->getAddress(),
            "province" => $this->getProvince(),
            "postal_code" => $this->getPostalCode(),
            "contact_number" => $this->getPhoneNumber(),
            "email" => $this->getEmail(),
            "location" => $this->getLocation()
    ]);
    }
}
