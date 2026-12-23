@extends('layouts.app') @section('title','Add Medicine')
@section('content')<h2 class="page-title mb-3">Add Medicine</h2><div class="card p-4"><form method="POST" action="{{ route('medicines.store') }}">@csrf @include('medicines._form')</form></div>@endsection
