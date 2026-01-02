<?php

namespace App\core\infra\laravel\resources;

use App\core\actors\entity\cls_actors;
use App\core\actors\resource\interface\int_resource_actors;
use App\core\base\interface\int_entidade;
use App\Models\Actors;

class cls_resource_actors implements int_resource_actors{
    public function __construct(private Actors $model){
    }

    public function modelo_para_entidades($rowsData){
        $out=[];

        foreach($rowsData as $row){
            array_push($out, new cls_actors(
                $row->id,
                $row->name,
                $row->birth,
                $row->country
            ));
        }
        return $out;
    }

    public function modelo_para_entidade($rowData){
        return new cls_actors(
            id:$rowData->id,
            name:$rowData->name,
            birth:$rowData->birth,
            country:$rowData->country
        );
    }

public function list(array $filter=[]):array{
        $rowsData = $this->model->orderBy('id')->get(); //SELECT * FROM actors ORDER BY id
        return $this->modelo_para_entidades($rowsData);
    }

    public function find($id): ?int_entidade {
        $rowData = $this->model->find($id);
        // $rowData = $this->model->where('id', $id)->first();

        return $this->modelo_para_entidade($rowData);
    }

    public function create(int_entidade $entidade): ?int_entidade {
        $newactors = $this->model->create([
                                            'name' => $entidade->name(),
                                            'birth' => $entidade->birth(),
                                            'country' => $entidade->country()

        ]);
        return $this->modelo_para_entidade($newactors);
    }

    public function edit(int_entidade $entidade): ?int_entidade {
        $this->model->find($entidade->id())->update([
            'name' => $entidade->name(),
            'birth' => $entidade->birth(),
            'country' => $entidade->country()
        ]);

        if ($entidade->actors()) {
            $this->model->find($entidade->id())->actors()->sync($entidade->actors());
        }

        return $entidade;
    }

    public function remove($id): bool {
        return $this->model->destroy($id);
    }


}
