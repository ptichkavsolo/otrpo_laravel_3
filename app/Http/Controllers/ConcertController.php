<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertController extends Controller
{
    public function index()
    {
        // Получаем все концерты из базы
        $concerts = Concert::orderBy('id')->get();
        return view('concerts.index', compact('concerts'));
    }

    public function create()
    {
        return view('concerts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'modal_description' => 'nullable|string',
            'image' => 'nullable|url',
            'date' => 'required|date',
        ]);

        Concert::create($data);
        return redirect()->route('concerts.index');
    }

    public function show(Concert $concert)
    {
        return view('concerts.show', compact('concert'));
    }

    public function edit(Concert $concert)
    {
        return view('concerts.edit', compact('concert'));
    }

    public function update(Request $request, Concert $concert)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'modal_description' => 'nullable|string',
            'image' => 'nullable|url',
            'date' => 'required|date',
        ]);

        $concert->update($data);
        return redirect()->route('concerts.show', $concert);
    }

    public function destroy(Concert $concert)
    {
        $concert->delete();
        return redirect()->route('concerts.index');
    }

    public function restore($id)
    {
    $concert = Concert::withTrashed()->findOrFail($id);
    $concert->restore($id);
    return redirect()->route('concerts.index')->with('success', 'Концерт восстановлен!');
    }

}
