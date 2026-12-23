@extends('layouts.app')
@section('title','Sales Records')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h2 class="page-title mb-1">Sales Records</h2><p class="text-muted mb-0">Search and manage pharmacy transactions.</p></div><a href="{{ route('sales.create') }}" class="btn btn-dark">+ Add Sale</a></div>
<div class="card p-3 mb-3"><form class="row g-2 align-items-end" method="GET">
 <div class="col-md-3"><label class="form-label">Invoice Search</label><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Invoice number"></div>
 <div class="col-md-2"><label class="form-label">Medicine</label><select name="medicine_id" class="form-select"><option value="">All medicines</option>@foreach($medicines as $medicine)<option value="{{ $medicine->id }}" @selected(request('medicine_id')==$medicine->id)>{{ $medicine->name }}</option>@endforeach</select></div>
 <div class="col-md-2"><label class="form-label">From Date</label><input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}"></div>
 <div class="col-md-2"><label class="form-label">To Date</label><input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}"></div>
 <div class="col-md-3 d-flex gap-2"><button class="btn btn-dark">Filter</button><a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form></div>
<div class="card p-3"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Medicine</th><th>Date</th><th>Qty</th><th>Unit Price</th><th>Total</th><th>Actions</th></tr></thead><tbody>
@forelse($sales as $sale)<tr><td class="fw-semibold">{{ $sale->invoice_number }}</td><td>{{ $sale->medicine->name }}</td><td>{{ $sale->sale_date->format('d-m-Y') }}</td><td>{{ $sale->quantity }}</td><td class="money">₹{{ number_format($sale->unit_price,2) }}</td><td class="fw-semibold money">₹{{ number_format($sale->total_amount,2) }}</td><td><div class="d-flex gap-1"><a class="btn btn-sm btn-outline-secondary" href="{{ route('sales.show',$sale) }}">View</a><a class="btn btn-sm btn-outline-primary" href="{{ route('sales.edit',$sale) }}">Edit</a><form method="POST" action="{{ route('sales.destroy',$sale) }}" onsubmit="return confirm('Delete this sales record?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">No sales records found.</td></tr>@endforelse
</tbody></table></div>{{ $sales->links() }}</div>
@endsection
