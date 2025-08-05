<!-- resources/views/admin/events/create.blade.php -->

@extends('layouts.admin')

@section('content')

<h1>Add Event</h1>

<form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label for="name">Event Name:</label>
    <input type="text" name="name" required><br><br>

    <label for="price">Price:</label>
    <input type="number" name="price" required><br><br>

    <label for="image">Image:</label>
    <input type="file" name="image"><br><br>

    <button type="submit">Submit</button>
</form>

@endsection
