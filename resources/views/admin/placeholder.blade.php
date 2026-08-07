@extends('layouts.admin.garage_admin_layout')

@section('title', $titre)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-12">
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <div class="icon-shape bg-primary-subtle text-primary mx-auto mb-4" style="width: 80px; height: 80px;">
                    <i class="fe fe-layers fs-1"></i>
                </div>
                <h1 class="h3 fw-bold mb-2">{{ $titre }}</h1>
                <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">
                    Ce module fait partie de votre cahier des charges et sa base de données est prête. L'interface de gestion est en cours de finalisation.
                </p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fe fe-arrow-left me-1"></i> Retour au tableau de bord
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
