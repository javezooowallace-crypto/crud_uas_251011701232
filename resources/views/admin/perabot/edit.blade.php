@extends('layouts.admin')
@section('title', 'Edit Perabot')

@section('content')
<div class="card"><div class="card-body">
    <h5 class="fw-bold mb-4">Edit Data Perabot <span class="badge bg-light text-secondary border">{{ $perabot->kode }}</span></h5>
    <form action="{{ route('admin.perabot.update', $perabot) }}" method="POST" enctype="multipart/form-data" novalidate>
        @method('PUT')
        @include('admin.perabot._form')
    </form>
</div></div>
@endsection
