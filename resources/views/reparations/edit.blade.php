@extends('templates.layout')


@section('content')
    <h1>Edit Repair Booking ✏️</h1>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reparations.update', $reparation->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('reparations._form', ['reparation' => $reparation, 'buttonText' => 'Update Repair booking'])

    </form>

    <p><a href="{{ route('reparations.index') }}">Back to Repair bookings List</a></p>

@endsection