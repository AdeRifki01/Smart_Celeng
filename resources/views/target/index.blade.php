@extends('layouts.app')

@section('content')

<h3 class="fw-bold mb-4">
    Target Menabung
</h3>

<div class="row">

    <div class="col-lg-6">

        <div class="card card-custom p-4">

            <h5 class="fw-bold">
                Sepeda Baru 🚲
            </h5>

            <p class="text-muted">
                Target Rp 500.000
            </p>

            <div class="progress"
                 style="height: 12px; border-radius:20px;">

                <div class="progress-bar bg-success"
                     style="width:70%">
                </div>

            </div>

            <small class="mt-3 d-block text-muted">
                Terkumpul Rp 350.000
            </small>

        </div>

    </div>

</div>

@endsection