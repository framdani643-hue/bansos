@extends('filament.laporan.pdf/layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Survey</th>
                <th>Masyarakat</th>
                <th>NIK</th>
                <th>Petugas</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ optional($row->tanggal_survey)->format('Y-m-d') ?? $row->tanggal_survey }}</td>
                    <td>{{ $row->masyarakat?->nama_lengkap }}</td>
                    <td>{{ $row->masyarakat?->nik }}</td>
                    <td>{{ $row->petugas?->name }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->catatan }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

