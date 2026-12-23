@extends('layouts.app') @section('title','Edit Sale')
@section('content')<h2 class="page-title mb-3">Edit Sales Record</h2><div class="card p-4"><form method="POST" action="{{ route('sales.update',$sale) }}">@csrf @method('PUT') @include('sales._form')</form></div>@endsection
