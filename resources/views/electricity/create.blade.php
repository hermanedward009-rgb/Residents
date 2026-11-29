@extends('layouts.app')
@section('page-title', 'Record electricity payment')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-portal p-4">
            <p class="small text-muted">All residents can see every transaction after you submit.</p>
            <form method="POST" action="{{ route('electricity.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" value="{{ $user->name }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Room number</label><input class="form-control" value="{{ $user->roomLabel() }}" disabled></div>
                    <div class="col-md-6"><label class="form-label">Amount (TZS)</label><input type="number" step="1" min="1" name="amount" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Payment date</label><input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    <div class="col-md-6"><label class="form-label">Payment method</label>
                        <select name="payment_method" class="form-select" required>
                            @foreach(['Mobile Money','Bank','Cash','Other'] as $m)<option value="{{ $m }}">{{ $m }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Electricity token <span class="text-danger">*</span></label><input name="meter_token" class="form-control" required placeholder="Token from your receipt"></div>
                    <div class="col-12"><label class="form-label">Transaction screenshot <span class="text-danger">*</span></label><input type="file" name="receipt" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required></div>
                    <div class="col-12"><label class="form-label">Reference (optional)</label><input name="transaction_reference" class="form-control"></div>
                </div>
                <button type="submit" class="btn btn-navy mt-4">Submit payment record</button>
            </form>
        </div>
    </div>
</div>
@endsection