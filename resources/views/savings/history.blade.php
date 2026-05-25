@extends('layouts.app')

@section('content')

<h3 class="fw-bold mb-4">Riwayat Menabung</h3>
<div class="card card-custom p-4">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Target</th>
                <th>Tanggal</th>
                <th>Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Beli Mainan</td>
                <td>25 Mei 2026</td>
                <td>Rp 2.000</td>
                <td>
                    <span class="badge bg-success">
                        Berhasil
                    </span>
                </td>
            </tr>
            <tr>
                <td>Beli Mainan</td>
                <td>24 Mei 2026</td>
                <td>Rp 5.000</td>
                <td>
                    <span class="badge bg-success">
                        Berhasil
                    </span>
                </td>
            </tr>
            <tr>
                <td>Beli Mainan</td>
                <td>23 Mei 2026</td>
                <td>Rp 1.000</td>
                <td>
                    <span class="badge bg-success">
                        Berhasil
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection