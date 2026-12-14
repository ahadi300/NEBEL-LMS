
@extends('layouts.app')

@section('title', 'Dashboard | NEBEL LMS')
@section('page_title', 'Super Admin Dashboard')

@section('content')

<div class="row">

    <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalInstitutions }}</h3>
                <p>Total Institutions</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('institutions.index') }}"
               class="small-box-footer">
                View Institutions <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $activeInstitutions }}</h3>
                <p>Active Institutions</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="{{ route('institutions.index') }}"
               class="small-box-footer">
                View Details <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $inactiveInstitutions }}</h3>
                <p>Inactive Institutions</p>
            </div>
            <div class="icon">
                <i class="fas fa-ban"></i>
            </div>
            <a href="{{ route('institutions.index') }}"
               class="small-box-footer">
                View Details <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-school mr-2"></i>
            Recently Registered Institutions
        </h3>

        <div class="card-tools">
            <a href="{{ route('institutions.create') }}"
               class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Institution
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Institution Name</th>
                    <th>Institution Code</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentInstitutions as $institution)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $institution->institution_name }}</td>

                        <td>{{ $institution->institution_code }}</td>

                        <td>{{ $institution->institution_type }}</td>

                        <td>
                            @if($institution->status == 'active')
                                <span class="badge badge-success">
                                    Active
                                </span>
                            @else
                                <span class="badge badge-danger">
                                    Inactive
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No institutions registered yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
