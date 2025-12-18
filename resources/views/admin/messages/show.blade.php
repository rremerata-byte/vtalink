@extends('layouts.admin')

@section('title', 'Message Details')

@section('content')
<div class="dashboard-card">
    <div class="message-header">
        <h2 class="dashboard-title">Message Details</h2>
        <a href="{{ route('admin.messages.index') }}" class="btn-back">← Back to Messages</a>
    </div>

    <div class="message-details-grid">
        <!-- Sender Information -->
        <div class="detail-section">
            <h3 class="section-title">Sender Information</h3>
            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span class="detail-value">{{ $message->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value">{{ $message->email }}</span>
            </div>
            @if($message->phone)
            <div class="detail-row">
                <span class="detail-label">Phone:</span>
                <span class="detail-value">{{ $message->phone }}</span>
            </div>
            @endif
        </div>

        <!-- Message Information -->
        <div class="detail-section">
            <h3 class="section-title">Message Information</h3>
            <div class="detail-row">
                <span class="detail-label">Subject:</span>
                <span class="detail-value">{{ $message->subject ?? 'No Subject' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value">
                    @if($message->is_read)
                        <span class="status-badge status-read">Read</span>
                    @else
                        <span class="status-badge status-unread">Unread</span>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Received:</span>
                <span class="detail-value">{{ $message->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Time Ago:</span>
                <span class="detail-value">{{ $message->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <!-- Message Content -->
        <div class="detail-section full-width">
            <h3 class="section-title">Message Content</h3>
            <div class="message-content">
                {{ $message->message }}
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        @if(!$message->is_read)
            <form method="POST" action="{{ route('admin.messages.read', $message) }}" style="display: inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-mark-read">Mark as Read</button>
            </form>
        @endif
        
        <a href="mailto:{{ $message->email }}" class="btn-reply">Reply via Email</a>
        
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this message?')">Delete Message</button>
        </form>
    </div>
</div>

<style>
    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }

    .btn-back:hover {
        background: #5a6268;
    }

    .message-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .detail-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .detail-section.full-width {
        grid-column: 1 / -1;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ddd;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 500;
        color: #666;
    }

    .detail-value {
        font-weight: 400;
        color: #333;
        text-align: right;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-read {
        background: #d1e7dd;
        color: #0a3622;
    }

    .status-unread {
        background: #fff3cd;
        color: #856404;
    }

    .message-content {
        background: white;
        padding: 20px;
        border-radius: 4px;
        line-height: 1.8;
        color: #555;
        min-height: 150px;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 2px solid #e0e0e0;
    }

    .btn-mark-read {
        background: #0dcaf0;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-mark-read:hover {
        background: #0bb5d6;
    }

    .btn-reply {
        background: #28a745;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .btn-reply:hover {
        background: #218838;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-delete:hover {
        background: #c82333;
    }
</style>
@endsection
