@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Thêm Item mới</h2>

    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        <div class="mb-3">
            <label>Item Code</label>
            <input type="text" name="item_code" class="form-control" value="{{ old('item_code') }}">
            @error('item_code') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" value="{{ old('item_name') }}">
            @error('item_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" step="0.01" name="quantity" class="form-control">
        </div>

        <div class="mb-3">
            <label>Expired Date</label>
            <input type="date" name="expired_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Note</label>
            <input type="text" name="note" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
