@extends('layouts.app')

@section('title', 'Queue')

@section('content')
    <h1>Help queue</h1>

    <p>
        <a href="{{ route('tickets.index') }}">@if (! $currentTopic)<strong>All</strong>@else All @endif</a>
        @foreach ($topics as $topic)
            ·
            <a href="{{ route('tickets.index', ['topic' => $topic]) }}">@if ($currentTopic === $topic)<strong>{{ $topic }}</strong>@else {{ $topic }} @endif</a>
        @endforeach
    </p>

    <p>{{ $tickets->count() }} waiting</p>

    @forelse ($tickets as $ticket)
        <article class="ticket">
            <strong>{{ $loop->iteration }}. {{ $ticket->name }}</strong>
            <span class="topic">{{ $ticket->topic }}</span>
            <p>{{ $ticket->description }}</p>
            <a href="{{ route('tickets.show', $ticket) }}">Details</a>
        </article>
    @empty
        <p>Nobody is waiting.</p>
    @endforelse
@endsection
