<?php

namespace App\Http\Controllers;

use App\Models\PemainOlahraga;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PemainOlahragaController extends Controller
{
    public function index(): View
    {
        $items = PemainOlahraga::latest()->get();

        return view('pemain-olahraga.index', compact('items'));
    }

    public function create(): View
    {
        return view('pemain-olahraga.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_event' => ['required', 'string', 'max:50', 'unique:pemain_olahragas,id_event'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_event' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'tempat' => ['required', 'string', 'max:150'],
            'penanggung_jawab' => ['required', 'string', 'max:150'],
        ], [
            'id_event.required' => 'ID Event wajib diisi.',
            'id_event.unique' => 'ID Event sudah digunakan.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_event.required' => 'Nama Event wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tempat.required' => 'Tempat wajib diisi.',
            'penanggung_jawab.required' => 'Penanggung Jawab wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('pemain-olahraga', 'public');
        }

        PemainOlahraga::create($validated);

        return redirect()
            ->route('pemain-olahraga.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(PemainOlahraga $pemainOlahraga): View
    {
        return view('pemain-olahraga.show', [
            'item' => $pemainOlahraga,
        ]);
    }

    public function edit(PemainOlahraga $pemainOlahraga): View
    {
        return view('pemain-olahraga.edit', [
            'item' => $pemainOlahraga,
        ]);
    }

    public function update(Request $request, PemainOlahraga $pemainOlahraga): RedirectResponse
    {
        $validated = $request->validate([
            'id_event' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pemain_olahragas', 'id_event')->ignore($pemainOlahraga->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_event' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'tempat' => ['required', 'string', 'max:150'],
            'penanggung_jawab' => ['required', 'string', 'max:150'],
        ], [
            'id_event.required' => 'ID Event wajib diisi.',
            'id_event.unique' => 'ID Event sudah digunakan.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_event.required' => 'Nama Event wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tempat.required' => 'Tempat wajib diisi.',
            'penanggung_jawab.required' => 'Penanggung Jawab wajib diisi.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($pemainOlahraga->gambar && Storage::disk('public')->exists($pemainOlahraga->gambar)) {
                Storage::disk('public')->delete($pemainOlahraga->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('pemain-olahraga', 'public');
        }

        $pemainOlahraga->update($validated);

        return redirect()
            ->route('pemain-olahraga.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(PemainOlahraga $pemainOlahraga): RedirectResponse
    {
        if ($pemainOlahraga->gambar && Storage::disk('public')->exists($pemainOlahraga->gambar)) {
            Storage::disk('public')->delete($pemainOlahraga->gambar);
        }

        $pemainOlahraga->delete();

        return redirect()
            ->route('pemain-olahraga.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function previewPdf(): View
    {
        $items = PemainOlahraga::latest()->get();

        return view('pemain-olahraga.preview-pdf', compact('items'));
    }

    public function exportPdf()
    {
        $items = PemainOlahraga::latest()->get();

        $pdf = Pdf::loadView('pemain-olahraga.pdf', compact('items'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-pemain-olahraga-251011700294.pdf');
    }
}