<?php

namespace App\Http\Controllers;

use App\Models\Console;
use Illuminate\Http\Request;

class ConsoleController extends Controller
{
    /**
     * Tampilkan semua console
     */
    public function index()
    {
        $consoles = Console::all();
        return view('console.index', compact('consoles'));
    }

    /**
     * Form tambah console
     */
    public function create()
    {
        return view('console.create');
    }

    /**
     * Simpan console baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'nullable|string',
            'lokasi' => 'nullable|string',
            'status' => 'nullable|in:idle,running,off',
        ]);

        $kodeBaru = $this->generateKodeConsole();

        Console::create([
            'kode'   => $kodeBaru,
            'nama'   => $request->nama,
            'lokasi' => $request->lokasi,
            'status' => 'idle',
        ]);

        return redirect()->route('console.index')->with('success', 'Console berhasil ditambahkan.');
    }

    /**
     * Form edit console
     */
    public function edit(Console $console)
    {
        return view('console.edit', compact('console'));
    }

    /**
     * Update console
     */
    public function update(Request $request, Console $console)
    {
        $request->validate([
            'kode'   => "required|unique:consoles,kode,{$console->id},id",
            'nama'   => 'nullable|string',
            'lokasi' => 'nullable|string',
            'status' => 'required|in:idle,running,off',
        ]);

        $console->update([
            'kode'   => $request->kode,
            'nama'   => $request->nama,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
        ]);

        return redirect()->route('console.index')->with('success', 'Console berhasil diperbarui.');
    }

    /**
     * Hapus console
     */
    public function destroy(Console $console)
    {
        $console->delete();
        return redirect()->route('console.index')->with('success', 'Console berhasil dihapus.');
    }

    private function generateKodeConsole(): string
    {
        // Ambil console terakhir berdasarkan kode
        $lastConsole = Console::orderBy('kode', 'desc')->first();

        $lastNumber = 0;

        if ($lastConsole && preg_match('/PS(\d+)/', $lastConsole->kode, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $nextNumber = $lastNumber + 1;

        return 'PS' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
