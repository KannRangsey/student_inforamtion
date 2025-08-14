@extends('layouts.app')

@section('title', 'Books')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addbookModal">
        + Add Book
    </button>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        {{-- Success message --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Error message --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->name }}</td>
                        <td>
                            @if($book->image)
                                <img src="{{ asset($book->image) }}" alt="Book Image" width="60">
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>{{ $book->description }}</td>
                        <td>
                            @if($book->file)
                                <a href="{{ asset($book->file) }}" target="_blank" class="btn btn-sm btn-info">Open File</a>
                            @else
                                <span class="text-muted">No file</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-{{ $book->status ? 'success' : 'danger' }}">
                                {{ $book->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $book->created_at->format('Y-m-d H:i') }}</td>
                        <td>{{ $book->updated_at->format('Y-m-d H:i') }}</td>
                        <td>
                            {{-- Delete form --}}
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this book?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                
                            </form>
                            {{-- Edit button --}}
                                <button type="button" class="btn btn-sm btn-primary edit-book-btn"
                                data-id="{{ $book->id }}"
                                data-name="{{ $book->name }}"
                                data-description="{{ $book->description }}"
                                data-file="{{ $book->file }}"
                                data-status="{{ $book->status ? 1 : 0 }}">
                                <i class="fas fa-edit"></i>
                            </button>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No books found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $books->links() }}
    </div>
</div>

{{-- Modal: Add Book --}}
<div class="modal fade" id="addbookModal" tabindex="-1" role="dialog" aria-labelledby="addbookModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                {{-- Book Name --}}
                <div class="form-group">
                    <label for="name">Book Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                {{-- Book Image --}}
                <div class="form-group">
                    <label for="image">Book Image</label>
                    <input type="file" name="image" id="image" class="form-control" required accept="image/*">
                </div>

                {{-- Document File --}}
                <div class="form-group">
                    <label for="file">Document File</label>
                    <input type="link" name="file" id="file" class="form-control" required accept=".pdf,.doc,.docx">
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="2" required></textarea>
                </div>

                {{-- Status Checkbox --}}
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" checked>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Book</button>
            </div>
        </form>
    </div>
</div>
{{-- Modal: Edit Book --}}
<div class="modal fade" id="editBookModal" tabindex="-1" role="dialog" aria-labelledby="editBookModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editBookForm" method="POST" class="modal-content" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                {{-- Hidden ID --}}
                <input type="hidden" name="id" id="editBookId">

                {{-- Book Name --}}
                <div class="form-group">
                    <label for="editName">Book Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>

                {{-- Book Image --}}
                <div class="form-group">
                    <label for="editImage">Book Image (optional)</label>
                    <input type="file" name="image" id="editImage" class="form-control" accept="image/*">
                </div>

                {{-- Document Link --}}
                <div class="form-group">
                    <label for="editFile">Document Link (URL)</label>
                    <input type="url" name="file" id="editFile" class="form-control" required>
                </div>

                {{-- Description --}}
                <div class="form-group">
                    <label for="editDescription">Description</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="2" required></textarea>
                </div>

                {{-- Status --}}
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="editStatus" name="status" value="1">
                    <label class="form-check-label" for="editStatus">Active</label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Book</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editBookForm');
        const editModal = $('#editBookModal');

        document.querySelectorAll('.edit-book-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;
                const file = this.dataset.file;
                const status = this.dataset.status === '1';

                document.getElementById('editBookId').value = id;
                document.getElementById('editName').value = name;
                document.getElementById('editDescription').value = description;
                document.getElementById('editFile').value = file;
                document.getElementById('editStatus').checked = status;

                editForm.action = `/books/${id}`;
                editModal.modal('show');
            });
        });
    });
</script>
@endpush

@endsection
