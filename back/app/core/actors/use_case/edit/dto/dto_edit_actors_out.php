<?php

namespace App\core\movies\use_case\edit\dto;

class dto_edit_actors_out {
    public function __construct(public string $id,
                                public string $name,
                                public string $birth,
                                public string $country){}
}
