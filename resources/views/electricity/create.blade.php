@extends('layouts.app')
@section('page-title', 'Record electricity payment')
@section('page-subtitle', 'Submit your contribution with the meter token from your receipt')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-portal p-4 p-lg-4 form-shell">
            <div class="form-shell-head mb-3">
                <div class="form-shell-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                <div>
                    <h2 class="h6 fw-bold mb-1">Payment details</h2>
                    <p class="small text-muted mb-0">All residents can see every transaction after you submit.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('electricity.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" value="{{ $user->name }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Room number</label><input class="form-control" value="{{ $user->roomLabel() }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Amount (TZS)</label><input type="number" step="1" min="1" name="amount" class="form-control" value="{{ old('amount') }}" required></div>
                    <div class="col-md-6"><label class="form-label">Payment date</label><input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Payment method</label>
                        <select name="payment_method" class="form-select" required>
                            @foreach(['Mobile Money','Bank','Cash','Other'] as $m)
                                <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Electricity token <span class="text-danger">*</span></label>
                        <input name="meter_token" class="form-control @error('meter_token') is-invalid @enderror" required placeholder="Token from your receipt" value="{{ old('meter_token') }}" autocomplete="off">
                        <div class="form-text">Each token can only be used once across the whole block.</div>
                        @error('meter_token')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Transaction screenshot <span class="text-danger">*</span></label>
                        <input type="file" name="receipt" class="form-control @error('receipt') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" required>
                        @error('receipt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-navy mt-4 px-4">
                    <i class="bi bi-check2-circle me-1"></i>Submit payment record
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
