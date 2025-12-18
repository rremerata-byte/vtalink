@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
<div class="messages-container">
    <h2 class="messages-title">CUSTOMER MESSAGES</h2>
    
    <div class="messages-list">
        @forelse($messages as $message)
            <div class="message-entry {{ $message->is_read ? '' : 'unread-message' }}">
                <div class="message-header">
                    <h3 class="customer-name">{{ $message->name }}</h3>
                    <span class="timestamp">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <div class="message-bubble">
                    <p><strong>{{ $message->subject ?? 'No Subject' }}</strong></p>
                    <p>{{ $message->message }}</p>
                </div>
                <div class="message-actions">
                    @if(!$message->is_read)
                        <form method="POST" action="{{ route('admin.messages.read', $message) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-mark-read">Mark as Read</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.messages.show', $message) }}" class="btn-view">View Details</a>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this message?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="no-messages">
                <p>No messages found</p>
            </div>
        @endforelse
    </div>
    
    @if($messages->hasPages())
    <div class="pagination-container">
        {{ $messages->links() }}
    </div>
    @endif
</div>

@push('styles')
<style>
    .messages-container {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        padding: 40px;
    }

    .messages-title {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        text-align: center;
        margin-bottom: 40px;
        font-family: sans-serif;
        text-transform: uppercase;
    }

    .messages-list {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .message-entry {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .message-entry.unread-message .message-bubble {
        background-color: #fff3cd;
        border-left: 4px solid #ffc107;
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .customer-name {
        font-size: 20px;
        font-weight: bold;
        color: #333;
        font-family: sans-serif;
        margin: 0;
    }

    .timestamp {
        font-size: 14px;
        color: #333;
        font-family: sans-serif;
    }

    .message-bubble {
        background-color: #F0F0F0;
        border-radius: 15px;
        padding: 15px 20px;
        max-width: 100%;
        transition: background-color 0.3s ease;
    }

    .message-bubble:hover {
        background-color: #E8E8E8;
    }

    .message-bubble p {
        margin: 0;
        font-size: 15px;
        color: #333;
        font-family: sans-serif;
        line-height: 1.6;
    }

    .message-bubble p:first-child {
        margin-bottom: 8px;
    }

    .message-actions {
        display: flex;
        gap: 10px;
        margin-top: 5px;
        flex-wrap: wrap;
    }

    .btn-mark-read,
    .btn-view,
    .btn-delete {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-mark-read {
        background-color: #0dcaf0;
        color: white;
    }

    .btn-mark-read:hover {
        background-color: #0bb5d6;
        transform: translateY(-2px);
    }

    .btn-view {
        background-color: #FFD700;
        color: #000000;
    }

    .btn-view:hover {
        background-color: #FFC107;
        transform: translateY(-2px);
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background-color: #c82333;
        transform: translateY(-2px);
    }

    .no-messages {
        text-align: center;
        padding: 60px 20px;
        background-color: #F0F0F0;
        border-radius: 15px;
    }

    .no-messages p {
        font-size: 18px;
        color: #666;
        margin: 0;
    }

    .pagination-container {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .messages-title {
            font-size: 24px;
        }
        
        .customer-name {
            font-size: 18px;
        }
        
        .message-bubble {
            padding: 12px 16px;
        }
        
        .message-bubble p {
            font-size: 14px;
        }

        .message-actions {
            flex-direction: column;
        }

        .btn-mark-read,
        .btn-view,
        .btn-delete {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush
@endsection
