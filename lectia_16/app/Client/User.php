<?php
    namespace App\Client;
    class User{
        public function __construct(
            public string $name,
            public string $email,
        ){}

        public function info(){
            return "Client";
        }
    }