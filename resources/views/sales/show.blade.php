@extends('layouts.app') @section('title','Sale Details')
@section('content')<div class="d-flex justify-content-between mb-3"><h2 class="page-title">Sales Details</h2><a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Back</a></div>
<div class="card p-4"><div class="row g-3">
@foreach(['Invoice Number'=>$sale->invoice_number,'Medicine'=>$sale->medicine->name,'Quantity'=>$sale->quantity,'Unit Price'=>'₹'.number_format($sale->unit_price,2),'Sale Date'=>$sale->sale_date->format('d-m-Y'),'Customer / Prescription Reference'=>$sale->customer_reference ?: 'Not provided','Total Amount'=>'₹'.number_format($sale->total_amount,2)] as $label=>$value)
<div class="col-md-6"><div class="text-muted small">{{ $label }}</div><div class="fw-semibold">{{ $value }}</div></div>
@endforeach
</div><div class="mt-4"><a href="{{ route('sales.edit',$sale) }}" class="btn btn-dark">Edit Record</a></div></div>@endsection
