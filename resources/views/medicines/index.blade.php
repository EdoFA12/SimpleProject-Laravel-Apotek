@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Medicines</h2>
        <a href="{{ route('medicines.create') }}" class="btn btn-primary">Add Medicine</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Expiry Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($medicines as $medicine)
                        <tr>
                            <td>{{ $medicine->id }}</td>
                            <td>{{ $medicine->category->name }}</td>
                            <td>{{ $medicine->name }}</td>
                            <td>{{ $medicine->stock }}</td>
                            <td>Rp {{ number_format($medicine->price, 2) }}</td>
                            <td>{{ $medicine->expiry_date }}</td>
                            <td>
                                <a href="{{ route('medicines.edit', $medicine) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
