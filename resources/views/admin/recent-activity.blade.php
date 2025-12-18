@extends('layouts.admin')

@section('title', 'Recent Activity')

@section('content')
<div class="main-content">
    <div class="dashboard-card">
        <h1 class="dashboard-title">Recent Activity</h1>

        <!-- Activity Filters -->
        <div class="dashboard-controls">
            <select class="filter-select" id="activityFilter">
                <option value="all">All Activity</option>
                <option value="orders">Orders Only</option>
                <option value="messages">Messages Only</option>
            </select>
            <input type="text" class="search-input" id="activitySearch" placeholder="Search activity...">
            <button class="reset-button" onclick="resetFilters()">Reset</button>
        </div>

        <!-- Activity Timeline -->
        <div class="activity-timeline">
            @php
                try {
                    $recentOrders = \App\Models\Order::with('user', 'service')->latest()->take(20)->get();
                    $recentMessages = \App\Models\Message::latest()->take(20)->get();
                    
                    // Merge and sort by created_at
                    $activities = collect();
                    
                    foreach($recentOrders as $order) {
                        if ($order->user) {
                            $activities->push([
                                'type' => 'order',
                                'icon' => '📦',
                                'color' => '#3498db',
                                'title' => 'New Order',
                                'description' => $order->user->name . ' ordered ' . ($order->service_name ?? ($order->service ? $order->service->name : 'Unknown Service')),
                                'status' => ucfirst($order->status),
                                'time' => $order->created_at,
                                'id' => $order->id,
                                'route' => route('admin.orders.show', $order->id)
                            ]);
                        }
                    }
                    
                    foreach($recentMessages as $message) {
                        $activities->push([
                            'type' => 'message',
                            'icon' => '✉️',
                            'color' => '#e74c3c',
                            'title' => 'New Message',
                            'description' => $message->name . ' sent a message: ' . \Str::limit($message->message, 50),
                            'status' => ($message->is_read == 1 || $message->is_read === true) ? 'Read' : 'Unread',
                            'time' => $message->created_at,
                            'id' => $message->id,
                            'route' => route('admin.messages.index')
                        ]);
                    }
                    
                    $activities = $activities->sortByDesc('time')->take(30);
                } catch (\Exception $e) {
                    $activities = collect();
                }            @endphp

            @forelse($activities as $activity)                <div class="timeline-item" data-type="{{ $activity['type'] }}">
                    <div class="timeline-marker" style="background-color: {{ $activity['color'] }}">
                        <span class="timeline-icon">{{ $activity['icon'] }}</span>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <h3 class="timeline-title">{{ $activity['title'] }}</h3>
                            <span class="timeline-time">{{ $activity['time']->diffForHumans() }}</span>
                        </div>
                        <p class="timeline-description">{{ $activity['description'] }}</p>
                        <div class="timeline-footer">
                            <span class="timeline-status" style="background-color: {{ $activity['status'] === 'Unread' || $activity['status'] === 'Pending' ? '#f39c12' : '#27ae60' }}">
                                {{ $activity['status'] }}
                            </span>
                            <a href="{{ $activity['route'] }}" class="timeline-link">View Details →</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="no-activity-message">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#95a5a6" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <p>No recent activity found</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
/* Activity Timeline Styles */
.activity-timeline {
    margin-top: 30px;
    position: relative;
    padding-left: 40px;
}

.timeline-item {
    position: relative;
    padding-bottom: 30px;
    transition: all 0.3s ease;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -25px;
    top: 40px;
    width: 2px;
    height: calc(100% - 20px);
    background-color: #e0e0e0;
}

.timeline-marker {
    position: absolute;
    left: -40px;
    top: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.timeline-icon {
    font-size: 16px;
}

.timeline-content {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.timeline-item:hover .timeline-content {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    transform: translateX(5px);
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.timeline-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.timeline-time {
    font-size: 13px;
    color: #95a5a6;
}

.timeline-description {
    color: #666;
    font-size: 15px;
    margin-bottom: 15px;
    line-height: 1.5;
}

.timeline-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.timeline-status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #ffffff;
}

.timeline-link {
    color: #3498db;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.3s ease;
}

.timeline-link:hover {
    color: #2980b9;
}

.no-activity-message {
    text-align: center;
    padding: 60px 20px;
    color: #95a5a6;
}

.no-activity-message p {
    margin-top: 20px;
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .activity-timeline {
        padding-left: 30px;
    }
    
    .timeline-marker {
        left: -30px;
        width: 28px;
        height: 28px;
    }
    
    .timeline-icon {
        font-size: 14px;
    }
    
    .timeline-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .timeline-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const activityFilter = document.getElementById('activityFilter');
    const activitySearch = document.getElementById('activitySearch');
    const timelineItems = document.querySelectorAll('.timeline-item');

    // Filter by type
    activityFilter.addEventListener('change', function() {
        const filterValue = this.value;
        
        timelineItems.forEach(item => {
            const itemType = item.getAttribute('data-type');
            
            if (filterValue === 'all') {
                item.style.display = 'block';
            } else if (filterValue === 'orders' && itemType === 'order') {
                item.style.display = 'block';
            } else if (filterValue === 'messages' && itemType === 'message') {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Search functionality
    activitySearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        timelineItems.forEach(item => {
            const description = item.querySelector('.timeline-description').textContent.toLowerCase();
            const title = item.querySelector('.timeline-title').textContent.toLowerCase();
            
            if (description.includes(searchTerm) || title.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});

function resetFilters() {
    document.getElementById('activityFilter').value = 'all';
    document.getElementById('activitySearch').value = '';
    
    document.querySelectorAll('.timeline-item').forEach(item => {
        item.style.display = 'block';
    });
}
</script>
@endsection
