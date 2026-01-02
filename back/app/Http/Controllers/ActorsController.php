<?php

namespace App\Http\Controllers;

use App\core\actors\use_case\list\cls_use_case_list_actors;
use App\core\actors\use_case\edit\cls_use_case_edit_actors;
use App\core\actors\use_case\find\cls_use_case_find_actors;
use App\core\actors\use_case\new\cls_use_case_new_actors;
use App\core\actors\use_case\new\dto\dto_new_actors_in;
use App\core\actors\use_case\remove\cls_use_case_remove_actors;
use App\core\movies\use_case\edit\dto\dto_edit_actors_in;
use Illuminate\Http\Request;

class ActorsController extends Controller
{

    public function __construct(

        private cls_use_case_list_actors $list_actors,
        private cls_use_case_edit_actors $edit_actors, 
        private cls_use_case_find_actors $find_actors, 
        private cls_use_case_new_actors $new_actors,
        private cls_use_case_remove_actors $remove_actors

    ){
    }
    public function index() {

        return response()->json(
            $this->list_actors->execute()
        , 200);

    }

    public function store(Request $request) {
        
        try{
            $dtoin = new dto_new_actors_in(
                $request->name,
                $request->birth,
                $request->country
            );
            $dtoout = $this->new_actors->execute($dtoin);
            return response()->json($dtoout,201);
        }catch(\Exception $e){
            return response()->json(['error' => $e->getMessage()],400);
        }
    }

    public function show(string $id) {
        try{
            return response()->json(
                $this->find_actors->execute($id), 200);
        }catch(\Exception $e){
            return response()->json(['error' => $e->getMessage()],400);
        }
    }

    public function update(Request $request, string $id) {
        try{
            $dtoin = new dto_edit_actors_in(
                id:$request->id,
                name:$request->name,
                birth:$request->birth,
                country:$request->country
            );
            $out = $this->edit_actors->execute($dtoin);
            return response()->json($out,200);

        }catch(\Exception $e){
            return response()->json(['error' => $e->getMessage()],400);
        }
    }

    public function destroy(string $id) {
        try{
            $this->remove_actors->execute($id);
            return response()->json(['message' => 'Ator deletado com sucesso'],200);
        }catch(\Exception $e){
            return response()->json(['error' =>$e->getMessage()], 400);
        }
    }


}
