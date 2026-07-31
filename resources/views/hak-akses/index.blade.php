@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <!-- HEADER + BUTTON TAMBAH -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Hak Akses</h4>

        <a href="{{ route('create-hak-akses') }}" class="btn btn-light btn-sm">
            + Tambah Data
        </a>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover text-center">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Role</th>
                    <th>Deskripsi</th>
                    <th>View</th>
                    <th>Create</th>
                    <th>Update</th>
                    <th>Delete</th>
                    <th>Manage User</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($hakakses as $h)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $h->role }}</td>
                    <td>{{ $h->deskripsi }}</td>

                    <td>{{ $h->view ? '✅' : '❌' }}</td>
                    <td>{{ $h->create ? '✅' : '❌' }}</td>
                    <td>{{ $h->update ? '✅' : '❌' }}</td>
                    <td>{{ $h->delete ? '✅' : '❌' }}</td>
                    <td>{{ $h->manage_user ? '✅' : '❌' }}</td>

                    <td>
                        @if($h->status == 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>

                    <td class="d-flex justify-content-center gap-1">

                        <a href="{{ route('edit-hak-akses', $h->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('delete-hak-akses', $h->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus data ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        Belum ada data
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection