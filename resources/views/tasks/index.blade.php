<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="mb-0">📝 To-Do List</h4>
                </div>
                <div class="card-body">

                    <!-- Form Tambah Tugas -->
                    <form action="/tasks" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="title" class="form-control" placeholder="Tambahkan tugas baru..." required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                    </form>

                    <!-- Daftar Tugas -->
                    <ul class="list-group">
                        @forelse ($tasks as $task)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <!-- Tombol Checklist -->
                                    <form action="/tasks/{{ $task->id }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button 
                                            class="btn btn-sm border-0 p-0" 
                                            title="Tandai selesai"
                                            style="background: none;"
                                        >
                                            @if ($task->completed)
                                                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                                            @else
                                                <i class="bi bi-circle fs-4 text-secondary"></i>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Judul Tugas -->
                                    <span class="fs-6 {{ $task->completed ? 'text-decoration-line-through text-muted' : '' }}">
                                        {{ $task->title }}
                                    </span>
                                </div>

                                <!-- Tombol Hapus dengan SweetAlert2 -->
                                <form id="delete-form-{{ $task->id }}" action="/tasks/{{ $task->id }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="button" 
                                        class="btn btn-sm border-0 p-0 text-danger" 
                                        title="Hapus" 
                                        style="background: none;"
                                        onclick="confirmDelete({{ $task->id }})"
                                    >
                                        <i class="bi bi-trash3-fill fs-5"></i>
                                    </button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">Belum ada tugas.</li>
                        @endforelse
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 Custom Delete Confirmation -->
<script>
    function confirmDelete(taskId) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Tugas ini akan dihapus secara permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan animasi loading sebelum submit
                Swal.fire({
                    title: 'Menghapus...',
                    text: 'Harap tunggu',
                    timer: 1000,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading()
                    }
                });
                setTimeout(() => {
                    document.getElementById('delete-form-' + taskId).submit();
                }, 1000);
            }
        });
    }
</script>

<!-- Animate.css for sweetalert animation (optional but cool) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css"/>

</body>
</html>
