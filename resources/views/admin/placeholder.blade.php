@extends('layouts.admin.garage_admin_layout')

@section('title', $titre)

@section('content')
  <div class="row mb-4">
    <div class="col">
      <h1 class="h2 fw-bold mb-1">{{ $titre }}</h1>
      <p class="text-muted mb-0">Cette section est en cours de développement.</p>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body text-center py-6 text-muted">
      <i class="fe fe-tool fs-1 d-block mb-3"></i>
      La page « {{ $titre }} » n'a pas encore de contenu.
    </div>
  </div>
@endsection