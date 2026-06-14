<?php

namespace App\Http\Controllers;

use App\Models\Category;


class CatagoryController extends Controller
{
    public function index()
    {

        // Row sql
        // $catagories = DB::select("SELECT * FROM categories");

        // Query Builder
        // $catagories = DB::table('categories')->get();

        // Eloquent
        $catagories = Category::orderBy('id', 'desc')->get();

        return view('catagories.list', compact('catagories'));
    }
    public function create()
    {
        return view('catagories.create');
    }

    public function store()
    {
        Category::create(
            [
                'name' => request()->name,
                'descripation' => request()->description,
            ]
        );

        // return view('categories.list'); XXXXXX don't do this
        return redirect('/catagories');
    }

    public function edit($id)
    {
        $catagory = Category::findOrFail($id);

        return view('catagories.edit', compact('catagory'));
    }

    public function update($id)
    {
        $catagory = Category::findOrFail($id);

        $catagory->update([
            'name' => request()->name,
            'description' => request()->description,
        ]);

        return redirect('/catagories');
    }

    public function delete($id)
    {
        $catagory = Category::findOrFail($id);
        $catagory->delete();

        return redirect('/catagories');
    }
}
