@extends('filament.laporan.pdf.layout')

@section('content')
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Penerima</th>
                <th>NIK</th>
                <th>Paket Bantuan</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($records ?? []) as $i => $row)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ optional($row->tanggal_distribusi)->format('Y-m-d') ?? $row->tanggal_distribusi }}</td>
                    <td>{{ $row->penerimaBantuan?->hasilSaw?->masyarakat?->nama_lengkap }}</td>
                    <td>{{ $row->penerimaBantuan?->hasilSaw?->masyarakat?->nik }}</td>
                    <td>{{ $row->penerimaBantuan?->bantuan?->nama_bantuan }} ({{ $row->penerimaBantuan?->bantuan?->periode }})</td>
                    <td>{{ $row->petugas?->name }}</td>
                    <td>{{ $row->catatan }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection

