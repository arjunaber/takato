<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Accounts | Owner</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Marcellus&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --takato-brown: #4e3726;
            --takato-brown-light: #cbbcb3;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;
            --box-shadow: 0 4px 20px rgba(78, 55, 38, 0.08);
        }

        body {
            font-family: 'Marcellus', serif;
            background-color: var(--takato-beige);
            color: var(--takato-brown);
            overflow-x: hidden;
            font-size: 0.95rem;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .btn,
        .nav-link,
        th {
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* --- Sidebar Styles --- */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: var(--box-shadow);
            z-index: 1040;
            padding-top: 80px;
            border-right: 1px solid rgba(78, 55, 38, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-collapsed {
            margin-left: -250px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: var(--takato-brown);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            font-family: 'Cinzel', serif;
            font-size: 0.85rem;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: var(--takato-beige);
            background-color: var(--takato-brown);
        }

        .sidebar-icon {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        /* --- Main Content --- */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            padding-top: 100px;
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .content-expanded {
            margin-left: 0;
        }

        /* --- Navbar --- */
        .navbar {
            height: 70px;
            background: #ffffff;
            box-shadow: var(--box-shadow);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            padding: 0 25px;
            border-bottom: 1px solid rgba(78, 55, 38, 0.1);
        }

        .navbar-brand {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--takato-brown);
            letter-spacing: 1px;
        }

        /* --- Toggle Button --- */
        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 20px;
            z-index: 1100;
            background: var(--takato-brown);
            color: var(--takato-beige);
            border: 1px solid var(--takato-brown);
            border-radius: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s;
        }

        .sidebar-toggle:hover {
            background-color: var(--takato-gold);
            color: var(--takato-brown);
            border-color: var(--takato-gold);
        }

        /* --- Components --- */
        .card {
            border-radius: 0;
            border: none;
            box-shadow: var(--box-shadow);
        }

        .card-header {
            background-color: var(--takato-light);
            border-bottom: 1px solid var(--takato-brown-light);
        }

        .btn-primary {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            color: var(--takato-beige);
            border-radius: 0;
        }

        .btn-primary:hover {
            background-color: var(--takato-gold);
            border-color: var(--takato-gold);
            color: var(--takato-brown);
        }

        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid #cbbcb3;
            color: var(--takato-brown);
        }

        .form-control:focus {
            border-color: var(--takato-gold);
            box-shadow: none;
        }

        /* Input Group Text untuk Mata Password */
        .input-group-text {
            background-color: white;
            border: 1px solid #cbbcb3;
            border-left: none;
            cursor: pointer;
            color: var(--takato-brown);
        }

        /* Fix border input saat digabung dengan icon mata */
        .password-input {
            border-right: none;
        }

        .badge-role {
            padding: 0.5em 1em;
            border-radius: 0;
            font-family: 'Cinzel', serif;
        }

        .bg-owner {
            background-color: var(--takato-gold);
            color: var(--takato-brown);
        }

        .bg-admin {
            background-color: var(--takato-brown);
            color: var(--takato-beige);
        }
    </style>
</head>

<body>

    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <div class="d-flex align-items-center" style="padding-left: 50px;">
                <a class="navbar-brand" href="#">TAKATO MANAGE ACCOUNT</a>
            </div>
            <div class="ms-auto">
                <span class="me-2 fw-bold font-cinzel text-uppercase small d-none d-md-inline">Owner Access</span>
                <i class="fas fa-user-circle fa-lg" style="color: var(--takato-brown);"></i>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <ul class="list-unstyled p-2">
            <li class="mb-1">
                <a href="{{ route('admin.grand-schedules.index') }}" class="sidebar-link">
                    <span class="sidebar-icon"><i class="fas fa-calendar-alt"></i></span>
                    <span>Schedules</span>
                </a>
            </li>
            <li class="mb-1">
                <a href="{{ route('admin.accounts.index') }}" class="sidebar-link active">
                    <span class="sidebar-icon"><i class="fas fa-users-cog"></i></span>
                    <span>Manage Accounts</span>
                </a>
            </li>
            <li class="mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link w-100 border-0"
                        style="background: transparent; color: var(--takato-brown);">
                        <span class="sidebar-icon"><i class="fas fa-sign-out-alt"></i></span>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div class="container-fluid">

            {{-- Alerts --}}
            @if (session('success'))
                <div class="alert alert-success rounded-0">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger rounded-0">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger rounded-0">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Account List</h6>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="fas fa-plus me-1"></i> Add New Account
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background-color: var(--takato-light);">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="fw-bold">{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if ($user->role == 'owner')
                                                <span class="badge badge-role bg-owner">Owner</span>
                                            @else
                                                <span class="badge badge-role bg-admin">Admin</span>
                                            @endif
                                        </td>
                                        <td class="small">{{ $user->created_at->format('d M Y') }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary edit-btn"
                                                data-bs-toggle="modal" data-bs-target="#editModal"
                                                data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                                data-email="{{ $user->email }}" data-role="{{ $user->role }}">
                                                <i class="fas fa-pen"></i>
                                            </button>

                                            @if (auth()->id() !== $user->id)
                                                <form action="{{ route('admin.accounts.destroy', $user->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        style="border-radius: 0;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-0">
                <div class="modal-header text-white rounded-0" style="background-color: var(--takato-brown);">
                    <h5 class="modal-title font-cinzel">Create New Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.accounts.store') }}" method="POST" id="createForm"
                    onsubmit="return validatePassword('create')">
                    @csrf
                    <div class="modal-body" style="background-color: var(--takato-beige);">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        {{-- Password Create --}}
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="create_password"
                                    class="form-control password-input" required minlength="8">
                                <span class="input-group-text toggle-password" data-target="create_password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="create_password_confirm"
                                    class="form-control password-input" required minlength="8">
                                <span class="input-group-text toggle-password" data-target="create_password_confirm">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <small class="text-danger d-none" id="create_password_error">Passwords do not
                                match!</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: var(--takato-light);">
                        <button type="button" class="btn btn-outline-secondary rounded-0"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-0">
                <div class="modal-header text-white rounded-0" style="background-color: var(--takato-brown);">
                    <h5 class="modal-title font-cinzel">Edit Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="POST" onsubmit="return validatePassword('edit')">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="background-color: var(--takato-beige);">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>

                        {{-- Password Edit --}}
                        <div class="mb-3">
                            <label class="form-label">New Password <small class="text-muted">(Leave blank to keep
                                    current)</small></label>
                            <div class="input-group">
                                <input type="password" name="password" id="edit_password"
                                    class="form-control password-input" minlength="8">
                                <span class="input-group-text toggle-password" data-target="edit_password">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="edit_password_confirm"
                                    class="form-control password-input" minlength="8">
                                <span class="input-group-text toggle-password" data-target="edit_password_confirm">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <small class="text-danger d-none" id="edit_password_error">Passwords do not match!</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" id="edit_role" class="form-select" required>
                                <option value="admin">Admin</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: var(--takato-light);">
                        <button type="button" class="btn btn-outline-secondary rounded-0"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Script untuk mengisi Modal Edit
            $(document).on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var email = $(this).data('email');
                var role = $(this).data('role');

                // Set URL Action Form
                var updateUrl = "{{ route('admin.accounts.update', ':id') }}";
                updateUrl = updateUrl.replace(':id', id);
                $('#editForm').attr('action', updateUrl);

                // Isi Value Input
                $('#edit_name').val(name);
                $('#edit_email').val(email);
                $('#edit_role').val(role);

                // Reset password fields saat modal dibuka
                $('#edit_password').val('');
                $('#edit_password_confirm').val('');
                $('#edit_password_error').addClass('d-none');
            });

            // 2. LOGIKA SIDEBAR TOGGLE
            $('#sidebarToggle').click(function() {
                $('#sidebar').toggleClass('sidebar-collapsed');
                $('#mainContent').toggleClass('content-expanded');

                if ($('#sidebar').hasClass('sidebar-collapsed')) {
                    $(this).html('<i class="fas fa-bars"></i>');
                } else {
                    $(this).html('<i class="fas fa-times"></i>');
                }
            });

            $(document).click(function(e) {
                if ($(window).width() <= 992) {
                    if (!$(e.target).closest('#sidebar, #sidebarToggle').length &&
                        !$('#sidebar').hasClass('sidebar-collapsed')) {
                        $('#sidebar').addClass('sidebar-collapsed');
                        $('#mainContent').addClass('content-expanded');
                        $('#sidebarToggle').html('<i class="fas fa-bars"></i>');
                    }
                }
            });

            // 3. LOGIKA TOGGLE VIEW PASSWORD (MATA)
            $('.toggle-password').click(function() {
                // Ambil ID input target dari data-target
                var targetId = $(this).data('target');
                var input = $('#' + targetId);
                var icon = $(this).find('i');

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });

        // 4. VALIDASI CLIENT SIDE (PASSWORD MATCH)
        function validatePassword(type) {
            var pass = $('#' + type + '_password').val();
            var confirm = $('#' + type + '_password_confirm').val();
            var errorLabel = $('#' + type + '_password_error');

            // Jika form edit dan password kosong (tidak diubah), lolos validasi
            if (type === 'edit' && pass === '') {
                return true;
            }

            if (pass !== confirm) {
                errorLabel.removeClass('d-none');
                return false; // Prevent submit
            } else {
                errorLabel.addClass('d-none');
                return true; // Allow submit
            }
        }
    </script>
</body>

</html>
