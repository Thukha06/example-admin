@extends('admin.layout.layout')
@section('title', 'Add a new user')
@section('main-content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h5>View all users</h5>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active">User Management</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">DataTable with all users' infos</h3>

                                <a href="/add-user" class="btn btn-sm btn-primary ml-auto" style="max-width: 100px;">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add User
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="user-table" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Date of Birth</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Subjects</th>
                                            <th>Biography</th>
                                            <th>Status</th>
                                            <th class="no-export">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td class="text-center">
                                                    @if ($user->profile && $user->profile->pfimage)
                                                        <img src="{{ asset('storage/' . $user->profile->pfimage) }}"
                                                            width="50" height="50" class="rounded-circle">
                                                    @else
                                                        <span class="text-muted">No Image</span>
                                                    @endif
                                                </td>

                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>

                                                <td>{{ $user->profile?->date_of_birth ?? 'N/A' }}</td>

                                                <td>
                                                    @foreach ($user->roles as $role)
                                                        <span class="badge badge-primary">{{ $role->name }}</span>
                                                    @endforeach
                                                </td>

                                                <td>{{ $user->profile?->department ?? '-' }}</td>

                                                <td>
                                                    @foreach ($user->subjects as $subject)
                                                        <span class="badge badge-info">{{ $subject->code }}</span>
                                                    @endforeach
                                                </td>

                                                <td>{{ $user->profile?->bio ?? '-' }}</td>

                                                <td>
                                                    @if ($user->profile && $user->profile->status)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="no-export">
                                                    <div class="d-flex flex-wrap">
                                                        <a href="{{ route('users.edit', $user->id) }}"
                                                            class="btn btn-sm btn-outline-primary flex-fill mr-2 mb-2"
                                                            style="max-width: 50px;">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" data-toggle="modal"
                                                            data-target="#ConfirmDeleteModal"
                                                            class="btn btn-sm btn-outline-danger flex-fill mb-2"
                                                            style="max-width: 50px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Profile</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Date of Birth</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Subjects</th>
                                            <th>Biography</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    @include('admin.components.ConfirmDeleteModal')
@endsection

@push('styles')
    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
@endpush

@push('scripts')
    <!-- DataTables  & Plugins -->
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <!-- Page specific script -->
    <script>
        $(function() {
            $("#user-table").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "columnDefs": [{
                        targets: [7],
                        visible: false
                    } // Hide 2nd and 4th columns
                ],
                "buttons": [{
                        extend: 'copy',
                        exportOptions: {
                            columns: ':not(.no-export)' // exclude columns with class 'no-export'
                        }
                    },
                    {
                        extend: 'csv',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'pdf',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    {
                        extend: 'print',
                        exportOptions: {
                            columns: ':not(.no-export)'
                        }
                    },
                    'colvis'
                ]
            }).buttons().container().appendTo('#user-table_wrapper .col-md-6:eq(0)');
        });
    </script>
@endpush
