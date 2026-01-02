<?php

namespace App\core\actors\use_case\remove;

use App\core\actors\resource\interface\int_resource_actors;

class cls_use_case_remove_actors {
  public function __construct(private int_resource_actors $resource)
    {
    }

    public function execute(int $id): void
    {
        $this->resource->remove($id);
    }
}