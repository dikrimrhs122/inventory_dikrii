@extends('layouts.master')

@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Barang Masuk</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Barang Masuk</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            @if (session('success'))
                                <div class="alert alert-info" id="success-alert">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title text-bold" style="font-size: 1.5rem;">Tabel Barang Masuk</h2>
                                <a class="btn btn-primary" href="{{ route('barang_masuk.create') }}">+ Tambah Barang Masuk</a>
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Nama Supplier</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangMasuk as $bm)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bm->barang->nama_barang ?? $bm->id_barang }}</td>
                                            <td>{{ $bm->supplier->nama_supplier ?? $bm->id_supplier }}</td>
                                            <td>{{ $bm->jumlah }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alertBox = document.getElementById('success-alert');
            if (alertBox) {
                setTimeout(function () {
                    alertBox.style.transition = "opacity 0.5s ease";
                    alertBox.style.opacity = "0";

                    setTimeout(function () {
                        alertBox.remove();
                    }, 500);
                }, 5000);
            }
        });

        $(function () {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": [
                    "copy",
                    "csv",
                    "excel",
                    "pdf",
                    {
                        extend: 'print',
                        exportOptions: {
                            stripHtml: false // Mencegah DataTables menghapus tag <img> saat di-print
                        },
                        customize: function (win) {
                            // Memastikan seluruh path gambar diubah menjadi absolute URL saat pencetakan
                            $(win.document.body).find('img').each(function() {
                                var src = $(this).attr('src');
                                if (src && !src.startsWith('http://') && !src.startsWith('https://')) {
                                    $(this).attr('src', window.location.origin + '/' + src.replace(/^\//, ''));
                                }
                                $(this).css({'max-width': '80px', 'height': 'auto'});
                            });
                        }
                    },
                    "colvis"
                ]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush
