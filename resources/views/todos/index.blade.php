@extends('layouts')

@section('content')

<div class="row bg-info-subtle text-info-emphasis rounded-2">
    <div class="col-xl-12 m-auto mt-3">

        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @elseif ($message = Session::get('error'))
            <div class="alert alert-danger">{{ $message }}</div>
        @endif

        <form action="{{ route('todos.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-3 text-black">
                <label for="title">Title </label>
                <input type="text" name="title" id="title" class="form-control bg-body-secondary text-black" placeholder="Title">

                @error('title')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group mb-3 text-black">
                <label for="description">Description </label>
                <textarea name="description" id="description" class="form-control bg-body-secondary text-black" placeholder="Description"></textarea>

                @error('description')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary col-12">Submit</button>
            </div><br><br><br>
        </form>

        <h3 class="bg-dark text-white text-center">All Todos</h3>
        <table class="table table-striped-columns table-dark table-hover">
            <thead>
                <tr>
                    <th>Sl</th>
                    <th>Title</th>
                    <th>Description</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($todos as $todo)
                    <tr>
                        <td>{{ $loop->index }}</td>
                        <td>{{ $todo->title }}</td>
                        <td>{{ $todo->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No Todo Found!</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
</div>

@endsection
