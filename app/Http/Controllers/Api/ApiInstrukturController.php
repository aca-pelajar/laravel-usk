<?php

namespace App\Http\Controllers\Api;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class   ApiInstrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $student = Student::all();
        return response()->json([
            'status' => 'true',
            'data' => $student
        ],200);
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
        'nama_sekolah' => 'required', 
        'kejuruan' => 'required',
        'nomor_hp' => 'required',
        'email' => 'required',
        'aktivitas_saat_ini' => 'nullable',
        'status'=> ['required',Rule::in(['daftar', 'lolos', 'tidak lolos'])],
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ], 422);
    }
     $student = Student::create($request->all());
     return response()->json([
         'status' => true,
         'message' => 'Student created successfully',
         'data' => $student
     ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found',
            ], 404);
        }
        return response()->json([
            'status' => 'true',
            'data' => $student,
        ]);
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
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ], 422);
    }
     $student->fill($request->all());
     $student->save();
        return response()->json([
            'status' => true,
            'message' => 'Student updated successfully',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        $student->delete();
        if (!$student) {
            return response()->json([
                'status' => false,
                'message' => 'Student not found',
            ], 404);
        }
        return response()->json([
            'status' => true,
            'message' => 'Student deleted successfully',
        ]);
    }
}
