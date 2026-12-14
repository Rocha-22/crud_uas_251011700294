<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::latest('tanggal')->get();

        return view('public.home', compact('events'));
    }

    public function index()
    {
        $events = Event::orderBy('id_event')->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_event' => ['required', 'string', 'max:50', 'unique:events,id_event'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_event' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'tempat' => ['required', 'string', 'max:150'],
            'penanggung_jawab' => ['required', 'string', 'max:120'],
        ], [
            'id_event.required' => 'ID Event wajib diisi.',
            'id_event.unique' => 'ID Event sudah digunakan.',
            'gambar.required' => 'Gambar wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_event.required' => 'Nama Event wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tempat.required' => 'Tempat wajib diisi.',
            'penanggung_jawab.required' => 'Penanggung Jawab wajib diisi.',
        ]);

        $pathGambar = $request->file('gambar')->store('events', 'public');

        Event::create([
            'id_event' => $validated['id_event'],
            'gambar' => $pathGambar,
            'nama_event' => $validated['nama_event'],
            'tanggal' => $validated['tanggal'],
            'tempat' => $validated['tempat'],
            'penanggung_jawab' => $validated['penanggung_jawab'],
        ]);

        return redirect()->route('events.index')->with('success', 'Data event berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'id_event' => ['required', 'string', 'max:50', 'unique:events,id_event,' . $event->id],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_event' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'tempat' => ['required', 'string', 'max:150'],
            'penanggung_jawab' => ['required', 'string', 'max:120'],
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

        $dataUpdate = [
            'id_event' => $validated['id_event'],
            'nama_event' => $validated['nama_event'],
            'tanggal' => $validated['tanggal'],
            'tempat' => $validated['tempat'],
            'penanggung_jawab' => $validated['penanggung_jawab'],
        ];

        if ($request->hasFile('gambar')) {
            if ($event->gambar && Storage::disk('public')->exists($event->gambar)) {
                Storage::disk('public')->delete($event->gambar);
            }
            $dataUpdate['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $event->update($dataUpdate);

        return redirect()->route('events.index')->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->gambar && Storage::disk('public')->exists($event->gambar)) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Data event berhasil dihapus.');
    }

    public function exportPdf()
    {
        $events = Event::orderBy('id_event')->get();

        $pdf = Pdf::loadView('admin.events.pdf', compact('events'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-event-olahraga-251011700294.pdf');
    }

    public function dashboard()
    {
        $totalEvents = Event::count();
        $totalVenues = Event::whereNotNull('tempat')->where('tempat', '!=', '')->distinct('tempat')->count('tempat');
        $upcomingEvents = Event::whereDate('tanggal', '>=', now()->toDateString())->count();
        $users = User::select('id', 'name', 'username', 'created_at')->get();

        return view('admin.dashboard', compact('totalEvents', 'totalVenues', 'upcomingEvents', 'users'));
    }

    public function publicEvents(Request $request)
    {
        $query = Event::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_event', 'like', "%{$search}%")
                    ->orWhere('tempat', 'like', "%{$search}%")
                    ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                    ->orWhere('id_event', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('tanggal', 'asc')->paginate(6)->withQueryString();
        
        return view('pages.events', compact('events'));
    }
}