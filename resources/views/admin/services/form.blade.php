@extends('admin.layout')

@section('content')
    <h1>{{ isset($service) ? 'Edit' : 'Add' }} Service</h1>

    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($service) ? route('services.update', $service) : route('services.store') }}">
        @csrf
        <label>Title</label>
        <input name="title" value="{{ old('title', $service->title ?? '') }}">

        <label>Short Description</label>
        <input name="short_description" value="{{ old('short_description', $service->short_description ?? '') }}">

        <label>Description</label>
        <textarea name="description" rows="6">{{ old('description', $service->description ?? '') }}</textarea>

        <label>Image</label>
        <input type="file" name="image">

        <button type="submit">Save</button>
    </form>
@endsection