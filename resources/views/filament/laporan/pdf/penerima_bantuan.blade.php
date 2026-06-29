@extends('filament.laporan.pdf.layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Tetap</th>
                <th>Ranking</th>
                <th>Penerima</th>
                <th>NIK</th>
                <th>Paket Bantuan</th>
                <th>Status</th>
                <th>Kode Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ optional($row->tanggal_tetap)->format('Y-m-d') ?? $row->tanggal_tetap }}</td>
                    <td>{{ $row->hasilSaw?->ranking }}</td>
                    <td>{{ $row->hasilSaw?->masyarakat?->nama_lengkap }}</td>
                    <td>{{ $row->hasilSaw?->masyarakat?->nik }}</td>
                    <td>{{ $row->bantuan?->nama_bantuan }} ({{ $row->bantuan?->periode }})</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->verifikasi_token }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

