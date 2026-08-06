@extends('client.layout')

@section('title', 'Notifications')

@section('content')
<div class="flex justify-end mb-4">
    <form action="{{ route('client.notifications.mark-all-read') }}" method="POST">
        @csrf
        <button type="submit" class="text-sm text-primary font-medium hover:underline">
            Tout marquer comme lu
        </button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100">
    @forelse ($notifications as $notification)
        <div class="flex items-start justify-between px-5 py-4 {{ $notification->lu ? '' : 'bg-primary/5' }}">
            <div>
                <p class="font-medium text-slate-800">{{ $notification->titre }}</p>
                <p class="text-sm text-slate-500 mt-0.5">{{ $notification->message }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ $notification->created_at?->diffForHumans() }}</p>
            </div>

            @unless ($notification->lu)
                <form action="{{ route('client.notifications.mark-read', $notification) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-primary font-medium hover:underline whitespace-nowrap">
                        Marquer comme lu
                    </button>
                </form>
            @endunless
        </div>
    @empty
        <p class="px-5 py-8 text-center text-slate-500 text-sm">Aucune notification.</p>
    @endforelse
</div>

<div class="mt-4">
    {{ $notifications->links() }}
</div>
@endsection
