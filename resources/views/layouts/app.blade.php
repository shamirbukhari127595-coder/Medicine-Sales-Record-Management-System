<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Medicine Sales') | Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f6f7f9;color:#252a31;font-family:Arial,sans-serif}.navbar{background:#fff;border-bottom:1px solid #e5e7eb}
        .brand{font-weight:700;color:#202833;text-decoration:none}.nav-link{color:#46515e}.card{border:1px solid #e6e9ed;box-shadow:0 2px 8px #17203308}
        .page-title{font-weight:700}.table thead th{background:#f2f4f7;color:#46515e;font-size:.88rem}.form-label{font-weight:600}
        .money{font-variant-numeric:tabular-nums}.content{max-width:1180px}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
 <div class="container content"><a class="brand navbar-brand" href="{{ route('dashboard') }}">Pharmacy Sales</a>
 <div class="navbar-nav ms-auto"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a><a class="nav-link" href="{{ route('sales.index') }}">Sales Records</a><a class="nav-link" href="{{ route('medicines.index') }}">Medicines</a></div>
 </div>
</nav>
<main class="container content py-4">
 @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
 @if(session('error'))<div class="alert alert-warning">{{ session('error') }}</div>@endif
 @yield('content')
</main>
<script>
function calculateTotal(){const q=Number(document.getElementById('quantity')?.value||0);const p=Number(document.getElementById('unit_price')?.value||0);const out=document.getElementById('total_preview');if(out)out.textContent='₹'+(q*p).toFixed(2)}
document.addEventListener('input',e=>{if(e.target.id==='quantity'||e.target.id==='unit_price')calculateTotal()});document.addEventListener('DOMContentLoaded',calculateTotal);
</script>
</body></html>
