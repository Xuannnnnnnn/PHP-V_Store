@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2>Edit Item</h2>
    </div>

    <form method="POST" action="{{ route('items.update', $item->id) }}" class="p-4 border rounded shadow-sm bg-white">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-bold">Item Code</label>
            <input type="text" name="item_code" class="form-control" value="{{ old('item_code', $item->item_code) }}">
            @error('item_code') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Item Name</label>
            <input type="text" name="item_name" class="form-control" value="{{ old('item_name', $item->item_name) }}">
            @error('item_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Quantity</label>
            <input type="number" step="0.01" name="quantity" class="form-control" value="{{ $item->quantity }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Expired Date</label>
            <input type="date" name="expired_date" class="form-control" value="{{ $item->expired_date }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Note</label>
            <input type="text" name="note" class="form-control" value="{{ $item->note }}">
        </div>

        <div class="text-center">
            <button type="submit" class="btn" style="background-color:#b36b00; color:white; font-weight:600;">Update</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary ms-2">Back</a>
        </div>
    </form>
</div>
@endsection
