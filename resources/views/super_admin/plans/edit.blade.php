@extends('super_admin.layouts.app')

@section('title', 'Modifier plan')

@section('content')
<h1 class="mb-4">Modifier le plan</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('super_admin.plans.update', $plan) }}" method="POST">
            @csrf @method('PUT')
            @include('super_admin.plans._form', ['plan' => $plan])
            <button class="btn btn-primary">Mettre à jour</button>
        </form>
    </div>
</div>
@endsection