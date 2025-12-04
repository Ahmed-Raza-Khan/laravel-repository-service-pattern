<?php

namespace App\Repositories;

use App\Interfaces\TodoInterface;
use App\Models\Todo;

class TodoRepository implements TodoInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getTodos()
    {
        return Todo::all();
    }

    public function saveTodo($request)
    {
        return Todo::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);  
    }

    // this function is showing the form fields data that are enterned in form and submitting it it will dd and show all the data in view.
    // public function saveTodo($request){
    //     dd($request->all());
    // }

    // this function is only for testing that todo Interface & todo Repository is bined with controller and showing the dd message in view if its visible it mean its successfully tested.
    // public function getTodos(){
    //     dd('Fetching All Todos');
    // }
}
