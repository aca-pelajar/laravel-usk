<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Crud;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;

class CrudController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cruds = Crud::orderBy('id','DESC')->get();
        return view('crud.index', compact('cruds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('crud.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $filePath = null;
        if ($request->hasFile('file_field')) {
            $filePath = $request->file('file_field')->store('upload','public');
        }

        Crud::create([
        'text_field' => $request->text_field,
        'radio_field'=> $request->radio_field,
        'checkbox' => $request->checkbox,
        'select_field' => $request->select_field,
        'date_field' => $request->date_field,
        'textarea_field' => $request->textarea_field,
        'file_field' => $filePath

        ]);
        return redirect()->to('index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $crud = Crud::find($id);
       return view('crud.edit', compact('crud'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $crud = Crud::find($id);

        $crud->text_field = $request->text_field;
        $crud->radio_field = $request->radio_field;
        $crud->checkbox = $request->checkbox;
        $crud->select_field = $request->select_field;
        $crud->date_field = $request->date_field;
        $crud->textarea_field = $request->textarea_field;                   

        if( $request->hasFile('file_field')){

            if($crud->file_field && Storage::exists('public/'. $crud->file_field)){
                Storage::delete('public/'. $crud->file_field);
        }
        $crud->file_field = $request->file('file_field')->store('update', 'public');

    }
       $crud->save();
      return redirect()->to('index');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $crud = Crud::find($id);
        $crud->delete();
        return redirect()->to('index');
    }
}

