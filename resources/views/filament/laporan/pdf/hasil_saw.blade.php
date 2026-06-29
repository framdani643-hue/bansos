@extends('filament.laporan.pdf/layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Ranking</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Nilai Akhir</th>
                <th>Kelayakan</th>
                <th>Periode</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $row->ranking }}</td>
                    <td>{{ $row->masyarakat?->nama_lengkap }}</td>
                    <td>{{ $row->masyarakat?->nik }}</td>
                    <td>{{ number_format($row->nilai_akhir, 4) }}</td>
                    <td>{{ $row->status_layak ? 'Layak' : 'Tidak Layak' }}</td>
                    <td>{{ $row->periode }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

