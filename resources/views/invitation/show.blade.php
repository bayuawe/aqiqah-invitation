@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-b from-pink-100 to-purple-200 relative overflow-hidden">
        <!-- Wrapper scroll horizontal -->
        <div class="w-screen h-screen snap-y snap-mandatory overflow-y-scroll">

            @include('invitation.event')
            @include('invitation.rsvp')
            @include('invitation.map')
            @include('invitation.gift')
            @include('invitation.thank')

        </div>

        @include('invitation.partials.navigation')

    </div>
@endsection

@push('scripts')
    @include('invitation.partials.scripts')
@endpush

@push('styles')
    @include('invitation.partials.styles')
@endpush
