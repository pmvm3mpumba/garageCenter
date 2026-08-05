@extends('super_admin.layouts.app')

@section('title', 'Nouveau plan')

@section('content')
<h1 class="mb-4">Nouveau plan d'abonnement</h1>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('super_admin.plans.store') }}" method="POST">
            @csrf
            @include('super_admin.plans._form')
            <button class="btn btn-primary">Créer</button>
        </form>
    </div>
</div>
@endsection