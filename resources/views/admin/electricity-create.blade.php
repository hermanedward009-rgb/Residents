@extends('layouts.app')
@section('page-title', 'Record electricity payment')
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.electricity') }}" class="small fw-semibold"><i class="bi bi-arrow-left me-1"></i>Back to electricity</a>
</div>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-portal p-4">
            <h2 class="h6 fw-bold mb-1">Add transaction for a resident</h2>
            <p class="text-muted small mb-4">Submit on behalf of any resident. Receipt screenshot is stored permanently in the database.</p>
            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('admin.electricity.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Resident <span class="text-danger">*</span></label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Select resident</option>
                            @foreach($residents as $resident)
                                <option value="{{ $resident->id }}" @selected(old('user_id') == $resident->id)>
                                    {{ $resident->name }} — {{ $resident->roomLabel() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount (TZS)</label>
                        <input type="number" step="1" min="1" name="amount" class="form-control" value="{{ old('amount') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payment date</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payment method</label>
                        <select name="payment_method" class="form-select" required>
                            @foreach(['Mobile Money','Bank','Cash','Other'] as $m)
                                <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Electricity token</label>
                        <input name="meter_token" class="form-control" required value="{{ old('meter_token') }}" autocomplete="off">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Transaction screenshot</label>
                        <input type="file" name="receipt" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="mark_verified" value="1" id="mark_verified" @checked(old('mark_verified'))>
                            <label class="form-check-label" for="mark_verified">Mark as verified immediately</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-navy mt-4">Save electricity payment</button>
            </form>
        </div>
    </div>
</div>
@endsection