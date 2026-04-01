@extends('layouts.template')

@section('styles')
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }
    </style>
@endsection

@section('content')
<div class="container mt-3">
    <div class="card border-primary">
    <div class="card-header bg-primary text-white">
        <h3>Elkar | Tabel Data Lokasi</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Elkar Point 1</td>
                    <td>Lokasi A</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Elkar Point 2</td>
                    <td>Lokasi B</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Elkar Line 1</td>
                    <td>Jalur Utama</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Elkar Polygon 1</td>
                    <td>Area Z</td>
                </tr>
            </thead>
            <tbody>
            </table>
    </div>
</div>
</div>
@endsection
