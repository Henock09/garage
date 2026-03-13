@extends('templates.layout')


@section('content')

    <h1>Repair Bookings ➕</h1>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reparations.store') }}" method="POST">
        @csrf

        {{-- @include('reparations._form', ['vehicles' => $vehicles, 'techniciens' => $techniciens]) --}}
        @include('reparations._form', ['reparation' => null, 'buttonText' => 'Create Repair Booking'])

    </form>

    <p><a href="{{ route('reparations.index') }}">Back to Repair bookings List</a></p>

@endsection