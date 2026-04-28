<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
    public function index()
    {
        return response()->json(Note::all());
    }

    public function store(Request $request)
    {
        $note = Note::create($request->all());

        return response()->json([
            'message'=>'Note berhasil ditambah',
            'data'=>$note
        ]);
    }

    public function show($id)
    {
        return response()->json(Note::find($id));
    }

    public function update(Request $request,$id)
    {
        $note = Note::find($id);
        $note->update($request->all());

        return response()->json([
            'message'=>'Note berhasil diupdate',
            'data'=>$note
        ]);
    }

    public function destroy($id)
    {
        Note::destroy($id);

        return response()->json([
            'message'=>'Note berhasil dihapus'
        ]);
    }

    public function search($keyword)
    {
        return Note::where('title','like',"%$keyword%")->get();
    }
}