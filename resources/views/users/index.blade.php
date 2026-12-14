
@extends('layouts.app')

@section('title', 'User Management | NEBEL LMS')
@section('page_title', 'User Management')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Registered Users</h3>

        <div class="card-tools">
            <a href="{{ route('users.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus"></i> Add User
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
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Institution</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>

                            <td>{{ $user->name }}</td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @php
                                    $roleColors = [
                                        'institution_admin' => 'primary',
                                        'instructor' => 'success',
                                        'student' => 'info',
                                    ];
                                @endphp

                                <span class="badge badge-{{ $roleColors[$user->role] ?? 'secondary' }}">
                                    {{ ucwords(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>

                            <td>
                                {{ $user->institution->institution_name ?? 'Not Assigned' }}
                            </td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Una uhakika unataka kufuta mtumiaji huyu?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No users registered yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection
