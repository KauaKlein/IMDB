<?php

namespace App\core\actors\use_case\new\dto;

class dto_new_actors_in{
    public function __construct(
        public string $name,
        public string $birth,
        public string $country
    ){}
}