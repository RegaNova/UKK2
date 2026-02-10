<div class="sidebar bg-dark text-white p-3">
    <h5 class="mb-4">MENU</h5>

    {{-- ADMIN --}}
    @if (auth()->user()->role === 'admin')
        <ul class="nav flex-column gap-2">
            <li><a href="/admin/dashboard" class="nav-link text-white">Dashboard</a></li>
            <li><a href="/admin/user" class="nav-link text-white">Manajemen User</a></li>
            <li><a href="/admin/alat" class="nav-link text-white">Manajemen Alat</a></li>
            <li><a href="/admin/kategori" class="nav-link text-white">Manajemen Kategori</a></li>
            <li><a href="/admin/log-aktivitas" class="nav-link text-white">Log Aktivitas</a></li>
        </ul>
    @endif

    {{-- PEMINJAM --}}
    @if (auth()->user()->role === 'peminjam')
        <ul class="nav flex-column gap-2">
            <li><a href="/peminjam/dashboard" class="nav-link text-white">Dashboard</a></li>
            <li><a href="/peminjam/peminjaman" class="nav-link text-white">Manajemen Peminjaman</a></li>
            <li><a href="/peminjam/pengembalian" class="nav-link text-white">Manajemen Pengembalian</a></li>
            <li><a href="/peminjam/log" class="nav-link text-white">Log Aktivitas</a></li>
            <li><a href="/peminjam/alat" class="nav-link text-white">List Alat</a></li>
        </ul>
    @endif

{{-- USER --}}
    @if (auth()->user()->role === 'user')
        <ul class="nav flex-column gap-2">
            <li><a href="/user/dashboard" class="nav-link text-white">Dashboard</a></li>
            <li><a href="/user/alat" class="nav-link text-white">List Alat</a></li>
            <li><a href="/user/peminjaman" class="nav-link text-white">Peminjaman Saya</a></li>
        </ul>
    @endif

    {{-- PETUGAS --}}
    @if (auth()->user()->role === 'petugas')
        <ul class="nav flex-column gap-2">
            <li><a href="/petugas/dashboard" class="nav-link text-white">Dashboard</a></li>
            <li><a href="/petugas/approval" class="nav-link text-white">Persetujuan Peminjaman</a></li>
            <li><a href="/petugas/pengembalian" class="nav-link text-white">Pengembalian Alat</a></li>
            <li><a href="/petugas/log" class="nav-link text-white">Log Aktivitas</a></li>
        </ul>
    @endif
</div>
