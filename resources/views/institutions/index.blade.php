
@extends('layouts.app')

@section('title', 'Institutions | NEBEL LMS')
@section('page_title', 'Institution Management')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Registered Institutions</h3>

        <div class="card-tools">
            <a href="{{ route('institutions.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Institution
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
                        <th>Institution</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($institutions as $institution)

                    <tr>
                        <td>{{ $institutions->firstItem() + $loop->index }}</td>

                        <td>{{ $institution->institution_name }}</td>

                        <td>{{ $institution->institution_code }}</td>

                        <td>{{ $institution->institution_type }}</td>

                        <td>{{ $institution->phone }}</td>

                        <td>
                            @if($institution->status == 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('institutions.edit', $institution->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>

                            @if($institution->status == 'active')
                                <form action="{{ route('institutions.deactivate', $institution->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-secondary btn-sm"
                                            title="Deactivate">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('institutions.activate', $institution->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-success btn-sm"
                                            title="Activate">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('institutions.destroy', $institution->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Una uhakika unataka kufuta taasisi hii?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Hakuna taasisi iliyosajiliwa.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        {{ $institutions->links() }}

    </div>
</div>

@endsection
