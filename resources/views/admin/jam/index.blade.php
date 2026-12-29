@extends('layouts.admin')

@section('title', 'Jam Operasional')
@section('page-title', 'Kelola Jam Buka Apotek')

@section('content')
<div class="card" style="max-width: 780px;">
    <div class="card-header">
        <h3 style="font-size: 1rem; font-weight: 700; color: #0F172A; margin: 0;">Jadwal Jam Buka Harian</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam Buka</th>
                        <th>Jam Tutup</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwal as $j)
                    <tr>
                        <td style="font-weight: 700; color: #0F172A;">{{ $j->hari }}</td>
                        <td>{{ $j->jam_buka ? substr($j->jam_buka, 0, 5) : '-' }}</td>
                        <td>{{ $j->jam_tutup ? substr($j->jam_tutup, 0, 5) : '-' }}</td>
                        <td>
                            @if($j->libur)
                                <span class="badge badge-danger">Tutup (Libur)</span>
                            @else
                                <span class="badge badge-success">Buka</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.jam.edit', $j->id) }}" class="btn btn-outline btn-sm">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
