@extends('layouts.admin')
@section('title', 'Tambah Perabot')

@section('content')
<div class="card"><div class="card-body">
    <h5 class="fw-bold mb-4">Tambah Data Perabot</h5>
    <form action="{{ route('admin.perabot.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @include('admin.perabot._form')
    </form>
</div></div>
@endsection
