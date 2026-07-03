<?php

namespace App\Http\Controllers;

use App\Models\StaffData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffDataController extends Controller
{
    public function index(): View
    {
        $query = StaffData::with('user')->latest();

        if (! Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        return view('staff-data.index', [
            'items' => $query->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('staff-data.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['user_id'] = Auth::id();

        StaffData::create($validated);

        return redirect()->route('staff-data.index')->with('success', 'Data berhasil disimpan.');
    }
}
