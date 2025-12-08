<?php

require_once 'repository.php';

class UserRepository extends Repository {
    public function getUsers() : ?array
    {
        $query = $this->database->connect()->prepare('
            SELECT * FROM users
        ');
        $query->execute();

        $users = $query->fetchAll(PDO::FETCH_ASSOC);

        return $users;
    }

    public function createUser(
        string $email,
        string $hashedPassword,
        string $fisrtname,
        string $lastname,
        string $bio = ''
    ): void{
        $query = $this->database->connect()->prepare('
            INSERT INTO users (email, password, firstName, lastName, bio)
            VALUES (?, ?, ?, ?, ?);
        ');
        $query->execute([$email, $hashedPassword, $fisrtname, $lastname, $bio]);
    }

    public function getUserByEmail(string $email) : ?array
    {
        $query = $this->database->connect()->prepare('
            SELECT * FROM users WHERE email = :email
        ');
        $query->bindParam(':email', $email);
        $query->execute();

        $users = $query->fetch(PDO::FETCH_ASSOC);

        return $users;
    }
}