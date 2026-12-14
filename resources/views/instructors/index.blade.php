
@extends('layouts.app')

@section('title', 'Instructor Management')

@section('content')

<div class="container-fluid">

    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">Instructor Management</h3>

            <div class="card-tools">
                <a href="{{ route('instructors.create') }}"
                   class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Add Instructor
                </a>
            </div>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            @if(auth()->user()->isSuperAdmin())
                                <th>Institution</th>
                            @endif
                            <th>Role</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($instructors as $instructor)
                            <tr>
                                <td>{{ $loop->iteration + $instructors->firstItem() - 1 }}</td>

                                <td>{{ $instructor->name }}</td>

                                <td>{{ $instructor->email }}</td>

                                @if(auth()->user()->isSuperAdmin())
                                    <td>
                                        {{ $instructor->institution->institution_name ?? 'N/A' }}
                                    </td>
                                @endif

                                <td>
                                    <span class="badge badge-info">
                                        Instructor
                                    </span>
                                </td>

                                <td>
                                    {{ $instructor->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    <a href="{{ route('instructors.edit', $instructor->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('instructors.destroy', $instructor->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this instructor?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isSuperAdmin() ? 7 : 6 }}"
                                    class="text-center">
                                    No instructors found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $instructors->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
