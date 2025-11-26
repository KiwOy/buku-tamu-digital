<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index()
    {
        // ✅ Gunakan guard 'admin' dan admin_id
        $events = Event::where('admin_id', Auth::guard('admin')->id())
                       ->latest()
                       ->paginate(10);
        
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created event in storage
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'status' => 'required|in:draft,aktif,selesai',
        ], [
            'nama_event.required' => 'Nama event harus diisi',
            'lokasi.required' => 'Lokasi harus diisi',
            'waktu_mulai.required' => 'Waktu mulai harus diisi',
            'waktu_mulai.date' => 'Format waktu mulai tidak valid',
            'waktu_selesai.after_or_equal' => 'Waktu selesai harus setelah waktu mulai',
            'status.required' => 'Status harus dipilih',
        ]);

        try {
            // Parse datetime untuk format database
            $validated['waktu_mulai'] = Carbon::parse($request->waktu_mulai)->format('Y-m-d H:i:s');
            
            if ($request->waktu_selesai) {
                $validated['waktu_selesai'] = Carbon::parse($request->waktu_selesai)->format('Y-m-d H:i:s');
            }
        } catch (\Exception $e) {
            return back()
                ->withErrors(['waktu_mulai' => 'Format tanggal tidak valid. Gunakan format: YYYY-MM-DD HH:MM'])
                ->withInput();
        }

        // ✅ Auto-fill admin_id dari admin yang login (bukan user_id)
        $validated['admin_id'] = Auth::guard('admin')->id();

        // Buat event baru
        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dibuat!');
    }

    /**
     * Display the specified event
     */
    public function show(Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Load relasi guests untuk statistik
        $event->load('guests');
        
        // Hitung statistik
        $totalGuests = $event->guests->count();
        $attendedGuests = $event->guests->where('status_kehadiran', 'hadir')->count();
        $notAttendedGuests = $totalGuests - $attendedGuests;
        $attendanceRate = $totalGuests > 0 ? round(($attendedGuests / $totalGuests) * 100, 2) : 0;

        return view('admin.events.show', compact('event', 'totalGuests', 'attendedGuests', 'notAttendedGuests', 'attendanceRate'));
    }

    /**
     * Show the form for editing the specified event
     */
    public function edit(Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified event in storage
     */
    public function update(Request $request, Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Validasi input
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'required|string|max:255',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'status' => 'required|in:draft,aktif,selesai',
        ], [
            'nama_event.required' => 'Nama event harus diisi',
            'lokasi.required' => 'Lokasi harus diisi',
            'waktu_mulai.required' => 'Waktu mulai harus diisi',
            'waktu_mulai.date' => 'Format waktu mulai tidak valid',
            'waktu_selesai.after_or_equal' => 'Waktu selesai harus setelah waktu mulai',
            'status.required' => 'Status harus dipilih',
        ]);

        try {
            // Parse datetime untuk format database
            $validated['waktu_mulai'] = Carbon::parse($request->waktu_mulai)->format('Y-m-d H:i:s');
            
            if ($request->waktu_selesai) {
                $validated['waktu_selesai'] = Carbon::parse($request->waktu_selesai)->format('Y-m-d H:i:s');
            }
        } catch (\Exception $e) {
            return back()
                ->withErrors(['waktu_mulai' => 'Format tanggal tidak valid. Gunakan format: YYYY-MM-DD HH:MM'])
                ->withInput();
        }

        // Update event
        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diupdate!');
    }

    /**
     * Remove the specified event from storage
     */
    public function destroy(Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Simpan nama event untuk pesan sukses
        $eventName = $event->nama_event;

        // Hapus event (guests akan terhapus otomatis karena cascade)
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event '{$eventName}' berhasil dihapus!");
    }

    /**
     * Duplicate event
     */
    public function duplicate(Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Buat event baru dengan data yang sama
        $newEvent = $event->replicate();
        $newEvent->nama_event = $event->nama_event . ' (Copy)';
        $newEvent->status = 'draft';
        $newEvent->save();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diduplikasi!');
    }

    /**
     * Toggle event status (aktif/draft/selesai)
     */
    public function toggleStatus(Event $event)
    {
        // ✅ Security: Pastikan event milik admin yang login
        if ($event->admin_id !== Auth::guard('admin')->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Toggle status
        $newStatus = match($event->status) {
            'draft' => 'aktif',
            'aktif' => 'selesai',
            'selesai' => 'draft',
            default => 'draft',
        };

        $event->update(['status' => $newStatus]);

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Status event berhasil diubah menjadi '{$newStatus}'!");
    }
}
