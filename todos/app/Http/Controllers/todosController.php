<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\todos; // or App\Models\Todo if renamed

class TodosController extends Controller
{
    public function index(){
        $todos = todos::all();
        return view("welcome", compact('todos'));
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'work' => 'required',
            'dueDate' => 'required',
        ]);

        $todo = new todos;
        $todo->name = $request->name;
        $todo->work = $request->work;
        $todo->dueDate = $request->dueDate;
        $todo->save();

        return redirect()->route("todo.home");
    }

    public function delete($id){
        todos::find($id)->delete();
        return redirect()->route("todo.home");
    }

    // ✅ Corrected edit method
    public function edit($id){
        $todo = todos::find($id);
        return view("layouts.edit", compact('todo'));
    }

    // ✅ Added update method
    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'work' => 'required',
            'dueDate' => 'required',
        ]);

        $todo = todos::find($id);
        $todo->name = $request->name;
        $todo->work = $request->work;
        $todo->dueDate = $request->dueDate;
        $todo->save();

        return redirect()->route("todo.home");
    }
}