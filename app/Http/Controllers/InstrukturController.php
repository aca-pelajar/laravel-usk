<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Majore;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Models\Student;



class InstrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pendaftaran_web.instruktur.dashboard');
    }
    public function indexManageStudent(){
        $students = Student::all();
        return view('pendaftaran_web.instruktur.manage_students.index',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $majores = Majore::all();
        return view('pendaftaran_web.instruktur.manage_students.create' , compact('majores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
        'id_majore' => 'nullable',
        'nama_lengkap' => 'required',
        'nik' => 'required',
        'kartu_keluarga' => 'required',
        'jenis_kelamin' => ['required',Rule::in(['Laki-laki', 'Perempuan'])],
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'pendidikan_terakhir' => 'required',
        'nama_sekolah', 'kejuruan',
        'nomor_hp' => 'required',
        'email' => 'required',
        'aktivitas_saat_ini' => 'nullable',
        'status'=> ['required',Rule::in(['daftar', 'lolos', 'tidak lolos'])],
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
    }
     Student::create($request->all());

     return redirect()->to('index/instruktur')->with('success','Data Berhasil di Simpan');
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
        $majore = Majore::all();
        $student = Student::find($id);
        return view('pendaftaran_web.instruktur.manage_students.edit', compact('student', 'majore'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        $rules = [
        'id_majore' => 'nullable',
        'nama_lengkap' => 'required',
        'nik' => 'required',
        'kartu_keluarga' => 'required',
        'jenis_kelamin' => ['required',Rule::in(['Laki-laki', 'Perempuan'])],
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required',
        'pendidikan_terakhir' => 'required',
        'nama_sekolah', 'kejuruan',
        'nomor_hp' => 'required',
        'email' => 'required',
        'aktivitas_saat_ini' => 'nullable',
        'status'=> ['required',Rule::in(['daftar', 'lolos', 'tidak lolos'])],
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
    }
     $student->fill($request->all());
     $student->save();
     return redirect()->to('index/instruktur')->with('success','Data Lu Udah di Ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        $student->delete();
        return redirect()->to('index/instruktur'); 
   }
}
