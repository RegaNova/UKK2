<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Alat;
use App\Models\LogPetugas;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    /**
     * Display petugas dashboard.
     */
    public function index()
    {
        $pendingCount = Peminjaman::where('status', 'pending_approval')->count();
        $pengembalianCount = Peminjaman::where('status', 'menunggu_pengembalian')->count();
        $todayApproved = LogPetugas::whereDate('created_at', today())
            ->where('aksi', 'approve')
            ->count();
        $todayReturned = LogPetugas::whereDate('created_at', today())
            ->where('aksi', 'pengembalian')
            ->count();

        return view('petugas.dashboard', compact('pendingCount', 'pengembalianCount', 'todayApproved', 'todayReturned'));
    }

    /**
     * Display peminjaman yang perlu diapprove.
     */
    public function approval()
    {
        $peminjamanPending = Peminjaman::where('status', 'pending_approval')
            ->with(['user', 'details.alat'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('petugas.approval.index', compact('peminjamanPending'));
    }

    /**
     * Approve peminjaman.
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::where('status', 'pending_approval')
            ->with('details')
            ->findOrFail($id);

        // Update status peminjaman
        $peminjaman->update(['status' => 'approved']);

        // Kurangi stok alat
        foreach ($peminjaman->details as $detail) {
            $alat = Alat::findOrFail($detail->alat_id);
            $alat->decrement('quantity', $detail->quantity);
        }

        // Catat log aktivitas (Petugas)
        LogPetugas::create([
            'petugas_id' => Auth::id(),
            'peminjaman_id' => $peminjaman->id,
            'aksi' => 'approve',
            'keterangan' => 'Menyetujui peminjaman untuk ' . $peminjaman->user->name,
        ]);
        // Catat log aktivitas (Admin view)
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'peminjaman_disetujui',
            'module' => 'peminjaman',
            'target_type' => Peminjaman::class,
            'target_id' => $peminjaman->id,
            'description' => 'Petugas menyetujui peminjaman #' . $peminjaman->id . ' milik ' . $peminjaman->user->name,
        ]);

        return redirect()->route('petugas.approval')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    /**
     * Tolak peminjaman.
     */
    public function reject(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('status', 'pending_approval')
            ->findOrFail($id);

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255',
        ]);

        $peminjaman->update([
            'status' => 'rejected',
            'keterangan' => 'Ditolak: ' . $request->alasan_penolakan,
        ]);

        // Catat log aktivitas (Petugas)
        LogPetugas::create([
            'petugas_id' => Auth::id(),
            'peminjaman_id' => $peminjaman->id,
            'aksi' => 'reject',
            'keterangan' => 'Menolak peminjaman untuk ' . $peminjaman->user->name . '. Alasan: ' . $request->alasan_penolakan,
        ]);
        // Catat log aktivitas (Admin view)
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'peminjaman_ditolak',
            'module' => 'peminjaman',
            'target_type' => Peminjaman::class,
            'target_id' => $peminjaman->id,
            'description' => 'Petugas menolak peminjaman #' . $peminjaman->id . ' milik ' . $peminjaman->user->name . '. Alasan: ' . $request->alasan_penolakan,
        ]);

        return redirect()->route('petugas.approval')
            ->with('success', 'Peminjaman ditolak.');
    }

    /**
     * Display pengembalian yang perlu diproses.
     */
    public function pengembalian()
    {
        $peminjamanPengembalian = Peminjaman::where('status', 'menunggu_pengembalian')
            ->with(['user', 'details.alat'])
            ->orderBy('updated_at', 'desc')
            ->paginate(10);

        return view('petugas.pengembalian.index', compact('peminjamanPengembalian'));
    }

    /**
     * Proses pengembalian.
     */
    public function prosesPengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('status', 'menunggu_pengembalian')
            ->with('details')
            ->findOrFail($id);

        $request->validate([
            'kondisi' => 'required|in:baik,rusak,hilang',
        ]);

        // Update status peminjaman
        $peminjaman->update(['status' => 'dikembalikan']);

        // Tambah kembali stok alat
        foreach ($peminjaman->details as $detail) {
            $alat = Alat::findOrFail($detail->alat_id);
            $alat->increment('quantity', $detail->quantity);
        }

        // Catat log aktivitas (Petugas)
        LogPetugas::create([
            'petugas_id' => Auth::id(),
            'peminjaman_id' => $peminjaman->id,
            'aksi' => 'pengembalian',
            'keterangan' => 'Memproses pengembalian untuk ' . $peminjaman->user->name . '. Kondisi: ' . $request->kondisi,
        ]);
        // Catat log aktivitas (Admin view)
        AdminLog::createLog([
            'admin_id' => Auth::id(),
            'action' => 'peminjaman_dikembalikan',
            'module' => 'peminjaman',
            'target_type' => Peminjaman::class,
            'target_id' => $peminjaman->id,
            'description' => 'Petugas memproses pengembalian #' . $peminjaman->id . ' milik ' . $peminjaman->user->name . '. Kondisi: ' . $request->kondisi,
        ]);

        return redirect()->route('petugas.pengembalian')
            ->with('success', 'Pengembalian berhasil diproses. Kondisi: ' . ucfirst($request->kondisi));
    }

    /**
     * Display log aktivitas petugas.
     */
    public function log()
    {
        $logs = LogPetugas::with(['petugas', 'peminjaman.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('petugas.log.index', compact('logs'));
    }
}
