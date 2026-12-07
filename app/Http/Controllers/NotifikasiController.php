<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $query = Notifikasi::where('user_id', auth()->id());

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('pesan', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'belum') {
            $query->where('is_read', false);
        } elseif ($request->input('status') === 'sudah') {
            $query->where('is_read', true);
        }

        if ($tipe = $request->input('tipe')) {
            $query->where('tipe', $tipe);
        }

        $allowedSorts = ['created_at', 'judul', 'tipe', 'is_read'];
        $sort = in_array($request->input('sort'), $allowedSorts, true) ? $request->input('sort') : 'created_at';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $notifikasis = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();

        return view('notifikasi.index', compact('notifikasis'));
    }

    public function markRead(Notifikasi $notifikasi): RedirectResponse
    {
        if ($notifikasi->user_id !== auth()->id()) {
            abort(403, 'Anda tidak berhak mengakses notifikasi ini.');
        }

        $notifikasi->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        Notifikasi::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
