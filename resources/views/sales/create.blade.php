@extends('layouts.app') @section('title','Add Sale')
@section('content')<h2 class="page-title mb-3">Add Sales Record</h2><div class="card p-4"><form method="POST" action="{{ route('sales.store') }}">@csrf @include('sales._form')</form></div>@endsection
