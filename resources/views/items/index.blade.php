@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 style="color:#b36b00; font-weight:900;">Sale Items</h2>
    </div>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('items.create') }}" class="btn"
           style="background-color:#b36b00; color:white; font-weight:600;">
           + Add New
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle shadow-sm">
        <thead style="background-color:#b36b00; color:white; font-weight:700;">
            <tr class="text-center">
                <th style="background-color:#b36b00">Id</th>
                <th style="background-color:#b36b00">Item Code</th>
                <th style="background-color:#b36b00">Item Name</th>
                <th style="background-color:#b36b00">Quantity</th>
                <th style="background-color:#b36b00">Expired date</th>
                <th style="background-color:#b36b00">Note</th>
                <th style="width:100px;background-color:#b36b00"></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr class="text-center">
                <td>{{ $item->id }}</td>
                <td>{{ $item->item_code }}</td>
                <td>{{ $item->item_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ \Carbon\Carbon::parse($item->expired_date)->format('d/m/Y') }}</td>
                <td>{{ $item->note }}</td>
                <td>
                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('items.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm" type="submit" onclick="return confirm('Delete this item?');">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No items available</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
