<?php
    namespace App\Admin;
    class User{
        public function __construct(
            public string $name,
            public string $email,
        ){}

        public function info(){
            return "Admin";
        }
    }