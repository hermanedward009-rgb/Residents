@extends('layouts.app')
@section('page-title', 'Record internet payment')
@section('page-subtitle', 'Name and room come from your profile')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-portal p-4 form-shell">
            <form method="POST" action="{{ route('internet.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input class="form-control" value="{{ $user->name }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Room</label>
                        <input class="form-control" value="{{ $user->roomLabel() }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount (TZS)</label>
                        <input type="number" step="1" min="1" name="amount" class="form-control" value="{{ old('amount') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payment date</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required max="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-navy mt-4 px-4">
                    <i class="bi bi-wifi me-1"></i>Save payment
                </button>
            </form>
        </div>
    </div>
</div>
@endsection