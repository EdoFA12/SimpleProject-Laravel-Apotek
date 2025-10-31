@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .low-stock-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    }

    .stock-warning {
        background-color: #fff3cd;
        color: #856404;
        padding: 0.3rem 0.8rem;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .card-title {
        color: var(--primary-color);
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .welcome-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
</style>

<div class="welcome-section">
    <h1 class="h3 mb-0">Dashboard</h1>
    <p class="mb-0">Welcome to Apotek Management System</p>
</div>

<div class="row">
    <!-- Total Medicines -->
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: #3498db;">
                <i class="fas fa-pills"></i>
            </div>
            <div class="stat-number">{{ $totalMedicines }}</div>
            <div class="stat-label">Total Medicines</div>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
                <i class="fas fa-th-large"></i>
            </div>
            <div class="stat-number">{{ $totalCategories }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>

    <!-- Total Transactions -->
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(155, 89, 182, 0.1); color: #9b59b6;">
                <i class="fas fa-cash-register"></i>
            </div>
            <div class="stat-number">{{ $totalTransactions }}</div>
            <div class="stat-label">Total Transactions</div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="col-md-3 mb-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-number">{{ $lowStock->count() }}</div>
            <div class="stat-label">Low Stock Items</div>
        </div>
    </div>
</div>

<!-- Low Stock Medicines Table -->
<div class="low-stock-card">
    <h3 class="card-title">
        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
        Low Stock Medicines
    </h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStock as $medicine)
                <tr>
                    <td>{{ $medicine->name }}</td>
                    <td>{{ $medicine->category->name }}</td>
                    <td>
                        <span class="stock-warning">
                            {{ $medicine->stock }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($medicine->price, 2) }}</td>
                    <td>
                        <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit me-1"></i>Update Stock
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection