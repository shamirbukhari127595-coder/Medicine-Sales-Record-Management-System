@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h2 class="page-title mb-1">Dashboard</h2><p class="text-muted mb-0">Overview of pharmacy medicine sales.</p></div><a href="{{ route('sales.create') }}" class="btn btn-dark">+ Add Sale</a></div>
<div class="row g-3 mb-4">
 @foreach([['Total Medicines',$medicineCount],['Sales Records',$saleCount],['Total Sales Value','₹'.number_format($revenue,2)]] as $stat)
 <div class="col-md-4"><div class="card p-3 h-100"><div class="text-muted">{{ $stat[0] }}</div><div class="fs-3 fw-bold money">{{ $stat[1] }}</div></div></div>
 @endforeach
</div>
<div class="card p-3"><div class="d-flex justify-content-between mb-3"><h5 class="mb-0">Recent Sales</h5><a href="{{ route('sales.index') }}">View all</a></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Medicine</th><th>Date</th><th>Qty</th><th class="text-end">Total</th></tr></thead><tbody>
@forelse($recentSales as $sale)<tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->medicine->name }}</td><td>{{ $sale->sale_date->format('d M Y') }}</td><td>{{ $sale->quantity }}</td><td class="text-end money">₹{{ number_format($sale->total_amount,2) }}</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">No sales records yet.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
