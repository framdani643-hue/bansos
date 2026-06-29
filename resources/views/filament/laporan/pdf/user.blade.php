@extends('filament.laporan.pdf/layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->username }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->role }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ optional($row->created_at)->format('Y-m-d') ?? $row->created_at }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

