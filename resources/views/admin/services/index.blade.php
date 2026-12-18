@extends('admin.layout')

@section('content')
    <h1>Services</h1>
    <a class="btn" href="{{ route('services.create') }}">Add Service</a>

    <table>
        <tr><th>Image</th><th>Title</th><th>Slug</th><th>Action</th></tr>
        @foreach ($services as $service)
            <tr>
                <td>@if ($service->image) <img src="{{ asset('storage/' . $service->image) }}" width="70" alt=""> @endif</td>
                <td>{{ $service->title }}</td>
                <td>{{ $service->slug }}</td>
                <td><a href="{{ route('services.edit', $service) }}">Edit</a></td>
            </tr>
        @endforeach
    </table>
@endsection