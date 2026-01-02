<?php

namespace app\core\actors\use_case\new\dto;

class dto_new_actors_out{
    public function __construct(
        public string $name,
        public string $birth,
        public string $country
    ){}
}