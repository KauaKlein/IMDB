<?php

namespace App\core\actors\use_case\find;

use App\core\actors\resource\interface\int_resource_actors;
use App\core\actors\use_case\list\dto\dto_list_actors_out;

class cls_use_case_find_actors{
     public function __construct(private int_resource_actors $resource_actors)
    {
    }

    private function de_entidade_para_dto($entity): dto_list_actors_out
    {
        return new dto_list_actors_out(
                $entity->id(),
                $entity->title(),
                $entity->genre(),
                $entity->year(),
                $entity->rating()
            );
    }

    public function execute($id)
    {
        return $this->de_entidade_para_dto(
            $this->resource_actors->find($id)
        );
    }
}