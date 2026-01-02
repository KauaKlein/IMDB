<?php

namespace App\core\actors\use_case\new;

use App\core\actors\entity\cls_actors;
use App\core\actors\resource\interface\int_resource_actors;
use App\core\actors\use_case\new\dto\dto_new_actors_in;
use App\core\actors\use_case\new\dto\dto_new_actors_out;

class cls_use_case_new_actors{
    public function __construct(private int_resource_actors $resource_actors)
    {
    }

    public function de_dto_para_entidade(dto_new_actors_in $dtoin): cls_actors
    {
        return new cls_actors(
            id: 0,
            name: $dtoin->name,
            birth:$dtoin->birth,
            country: $dtoin->country
 
        );
    }

    private function de_entidade_para_dto($entity): dto_new_actors_out
    {
        return new dto_new_actors_out(
                $entity->id(),
                $entity->name(),
                $entity->birth(),
                $entity->country()
   
            );
    }

    public function execute(dto_new_actors_in $dtoin): dto_new_actors_out
    {
        $entity = $this->resource_actors->create(
            $this->de_dto_para_entidade($dtoin)
        );
        return $this->de_entidade_para_dto($entity);
    }
}