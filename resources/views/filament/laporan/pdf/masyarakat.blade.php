@extends('filament.laporan.pdf/layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Kecamatan</th>
                <th>No HP</th>
                <th>Pendapatan</th>
                <th>Status Rumah</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->nik }}</td>
                    <td>{{ $row->nama_lengkap }}</td>
                    <td>{{ $row->kecamatan }}</td>
                    <td>{{ $row->no_hp }}</td>
                    <td>{{ number_format((float)$row->pendapatan, 0, ',', '.') }}</td>
                    <td>{{ $row->status_rumah }}</td>
                    <td>{{ optional($row->created_at)->format('Y-m-d') ?? $row->created_at }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

