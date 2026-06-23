<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Holiday;

class HolidayController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function index()
    {
        $this->authorizeAdmin();
        $holidays = Holiday::orderBy('date', 'desc')->get();
        return view('admin.holidays.index', compact('holidays'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.holidays.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Holiday::create($validated);

        return redirect()->route('admin.holidays.index')->with('success', 'Tanggal libur berhasil ditambahkan.');
    }

    public function edit(Holiday $holiday)
    {
        $this->authorizeAdmin();
        return view('admin.holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $holiday->update($validated);

        return redirect()->route('admin.holidays.index')->with('success', 'Tanggal libur berhasil diperbarui.');
    }

    public function destroy(Holiday $holiday)
    {
        $this->authorizeAdmin();

        $holiday->delete();

        return redirect()->route('admin.holidays.index')->with('success', 'Tanggal libur berhasil dihapus.');
    }
}
