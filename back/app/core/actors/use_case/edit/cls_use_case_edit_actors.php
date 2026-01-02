<?php

namespace App\core\actors\use_case\edit;

use App\core\actors\entity\cls_actors;
use App\core\actors\resource\interface\int_resource_actors;
use App\core\movies\use_case\edit\dto\dto_edit_actors_in;
use App\core\movies\use_case\edit\dto\dto_edit_actors_out;

class cls_use_case_edit_actors{
 public function __construct(private int_resource_actors $resource_actors){}

    public function de_entidade_para_dto(cls_actors $entidade): dto_edit_actors_out
    {
        return new dto_edit_actors_out(
            $entidade->id(),
            $entidade->name(),
            $entidade->birth(),
            $entidade->country()

        );
    }

    public function de_dto_para_entidade(dto_edit_actors_in $dtoin): cls_actors
    {
        return new cls_actors(
            $dtoin->id,
            $dtoin->name,
            $dtoin->birth,
            $dtoin->country
            
        );
    }

    public function execute(dto_edit_actors_in $in): dto_edit_actors_out
    {
        $entidade = $this->de_dto_para_entidade($in);
        return $this->de_entidade_para_dto(
            $this->resource_actors->edit($entidade)
        );
    }
}