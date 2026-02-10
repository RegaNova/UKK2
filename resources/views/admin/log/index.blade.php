@extends('layouts.app')

@section('title', 'Log Aktivitas Admin')

@section('content')
<div class="container mt-3">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="mb-3">Log Aktivitas Admin</h4>

                    <form method="GET" class="row g-2 mb-3 align-items-end">
                        <div class="col-md-3">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari deskripsi/module/action">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="module" value="{{ request('module') }}" class="form-control form-control-sm" placeholder="Module">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="action" value="{{ request('action') }}" class="form-control form-control-sm" placeholder="Action">
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-primary" type="submit">Filter</button>
                                <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                                <a href="{{ route('admin.logs.export', request()->query()) }}" class="btn btn-sm btn-success">Download</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Waktu</th>
                                    <th>Admin</th>
                                    <th>Action</th>
                                    <th>Module</th>
                                    <th>Target</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $i => $log)
                                    <tr>
                                        <td>{{ $logs->firstItem() + $i }}</td>
                                        <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td>{{ $log->admin?->name ?? '-' }}</td>
                                        <td>
                                            @php
                                                $action = $log->action;
                                                $badge = 'text-bg-secondary';
                                                // Mapping warna badge
                                                if (in_array($action, ['alat_ditambah', 'peminjaman_disetujui'])) $badge = 'text-bg-success';
                                                elseif (in_array($action, ['alat_diubah', 'peminjaman_diajukan'])) $badge = 'text-bg-primary';
                                                elseif (in_array($action, ['alat_dihapus', 'peminjaman_ditolak'])) $badge = 'text-bg-danger';
                                                elseif (in_array($action, ['peminjaman_dikembalikan'])) $badge = 'text-bg-info';
                                            @endphp
                                            <span class="badge {{ $badge }}">{{ $log->action }}</span>
                                        </td>
                                        <td>{{ $log->module ?? '-' }}</td>
                                        <td>
                                            @if($log->target_type && $log->target_id)
                                                {{ class_basename($log->target_type) }} #{{ $log->target_id }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="max-width: 380px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $log->description }}">
                                            {{ $log->description }}
                                        </td>
                                                                            </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Belum ada log.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
