@extends('layouts.admin-layout')
@section('title', 'Create Category')
@section('content')
<h2  class="text-center">Add Category</h2>
<form method="POST" action="{{route('categories.store') }}">
@csrf
<div class="mb-3">
@error('name')
 <div class="alert alert-danger m-3">{{ $message }}</div>
@enderror
{{-- here we just adds the name only so we will use it in the store controller to make the slug as a copy from the name but starts with small letter  --}}
<label>Name</label>
<input type="text" name="name"
class="form-control @error('name') is-invalid @enderror" >
</div>
<button class="btn btn-success" type="submit"> Save </button>
</form>
@endsection
