@extends('layouts.admin')

@section('content')
<h2>Messages</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($messages as $message)
        <tr>
            <td>{{ $message->name }}</td>
            <td>{{ $message->email }}</td>

            {{-- Message preview --}}
            <td style="max-width:300px">
                {{ \Illuminate\Support\Str::limit($message->message, 80) }}

                @if(strlen($message->message) > 80)
                    <button class="btn btn-sm btn-outline-info ms-2"
                            data-bs-toggle="modal"
                            data-bs-target="#messageModal{{ $message->id }}">
                        View
                    </button>
                @endif
            </td>

            <td>{{ $message->created_at->format('Y-m-d') }}</td>

            <td>
                <form method="POST"
                      action="{{ route('admin.messages.destroy', $message) }}"
                      onsubmit="return confirm('Delete this message?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger">
                        Delete
                    </button>
                </form>
            </td>
        </tr>

        <!-- Modal -->
        <div class="modal fade" id="messageModal{{ $message->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-dark text-light">

                    <div class="modal-header border-secondary">
                        <h5 class="modal-title">
                            Message from {{ $message->name }}
                        </h5>
                        <button type="button"
                                class="btn-close btn-close-white"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p><strong>Email:</strong> {{ $message->email }}</p>
                        <p><strong>Date:</strong> {{ $message->created_at->format('Y-m-d H:i') }}</p>
                        <hr class="border-secondary">

                        <p style="white-space: pre-line;">
                            {{ $message->message }}
                        </p>
                    </div>

                    <div class="modal-footer border-secondary">
                        <button class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

        @endforeach
    </tbody>
</table>
@endsection
