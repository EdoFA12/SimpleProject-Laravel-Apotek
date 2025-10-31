@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>New Transaction</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="medicine_id" class="form-label">Medicine</label>
                    <select class="form-select @error('medicine_id') is-invalid @enderror" id="medicine_id" name="medicine_id" required>
                        <option value="">Select Medicine</option>
                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}" data-price="{{ $medicine->price }}" data-stock="{{ $medicine->stock }}" {{ old('medicine_id') == $medicine->id ? 'selected' : '' }}>
                                {{ $medicine->name }} (Stock: {{ $medicine->stock }}) - Rp {{ number_format($medicine->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('medicine_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ old('quantity') }}" required min="1">
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="customer_name" class="form-label">Customer Name</label>
                    <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Total Price</label>
                    <div class="form-control" id="total_price">Rp 0.00</div>
                </div>
                <button type="submit" class="btn btn-primary">Create Transaction</button>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const medicineSelect = document.getElementById('medicine_id');
            const quantityInput = document.getElementById('quantity');
            const totalPriceDisplay = document.getElementById('total_price');

            function updateTotalPrice() {
                const selectedOption = medicineSelect.options[medicineSelect.selectedIndex];
                const price = selectedOption ? parseFloat(selectedOption.dataset.price) : 0;
                const quantity = parseInt(quantityInput.value) || 0;
                const total = price * quantity;
                totalPriceDisplay.textContent = `Rp ${total.toFixed(2)}`;
            }

            medicineSelect.addEventListener('change', updateTotalPrice);
            quantityInput.addEventListener('input', updateTotalPrice);
        });
    </script>
@endsection