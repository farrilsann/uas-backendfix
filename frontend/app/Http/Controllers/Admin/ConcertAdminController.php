<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use Illuminate\Http\Request;

class ConcertAdminController extends Controller
{
    private function checkAdmin()
    {
        if (auth()->user()->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized');
        }
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.concerts.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'title' => 'required',
            'artist' => 'required',
            'date' => 'required|date',
            'location' => 'required',
            'price' => 'required|numeric',
            'quota' => 'required|integer|min:1',
        ]);

        Concert::create($request->all());

        return redirect()->route('concerts.index')
            ->with('success', 'Konser berhasil ditambahkan 🎉');
    }
}
