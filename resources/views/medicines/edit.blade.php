@extends('layouts.app') @section('title','Edit Medicine')
@section('content')<h2 class="page-title mb-3">Edit Medicine</h2><div class="card p-4"><form method="POST" action="{{ route('medicines.update',$medicine) }}">@csrf @method('PUT') @include('medicines._form')</form></div>@endsection
