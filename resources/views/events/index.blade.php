<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evenementen - EventHub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2.5em;
        }
        
        .header-controls {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
            flex: 1;
            min-width: 300px;
        }
        
        .search-form input {
            flex: 1;
            padding: 10px 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .search-form input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .event-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        
        .event-header {
            padding: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .event-title {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 8px;
        }
        
        .event-location {
            color: #666;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .event-body {
            padding: 20px;
            flex: 1;
        }
        
        .event-date {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 0.9em;
            color: #666;
        }
        
        .event-description {
            color: #555;
            line-height: 1.6;
            font-size: 0.95em;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .event-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-future {
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .status-today {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .status-past {
            background: #f3e5f5;
            color: #6a1b9a;
        }
        
        .attendees-info {
            font-size: 0.9em;
            color: #666;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-small {
            padding: 8px 12px;
            font-size: 0.85em;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background: #138496;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .empty-state h2 {
            color: #999;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #bbb;
            margin-bottom: 20px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 30px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        
        .pagination span.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 EventHub</h1>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="header-controls">
                <form class="search-form" action="{{ route('events.index') }}" method="GET">
                    <input type="text" name="search" placeholder="Zoek op titel of locatie..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">🔍 Zoeken</button>
                    @if (request('search'))
                        <a href="{{ route('events.index') }}" class="btn btn-secondary">Alles weergeven</a>
                    @endif
                </form>
                <a href="{{ route('events.create') }}" class="btn btn-primary">➕ Nieuw Evenement</a>
            </div>
        </div>
        
        @if ($events->count() > 0)
            <div class="events-grid">
                @foreach ($events as $event)
                    <div class="event-card">
                        <div class="event-header">
                            <div class="event-title">{{ $event->title }}</div>
                            <div class="event-location">📍 {{ $event->location }}</div>
                        </div>
                        
                        <div class="event-body">
                            <div class="event-date">
                                📅 {{ $event->event_date->format('d M Y H:i') }}
                            </div>
                            <div class="event-description">
                                {{ Str::limit($event->description, 100) }}
                            </div>
                            <div class="attendees-info">
                                👥 Max {{ $event->max_attendees }} bezoekers
                            </div>
                        </div>
                        
                        <div class="event-footer">
                            <span class="status-badge status-{{ $event->status }}">
                                @if ($event->status === 'future')
                                    Toekomst
                                @elseif ($event->status === 'today')
                                    Vandaag
                                @else
                                    Voorbij
                                @endif
                            </span>
                            
                            <div class="action-buttons">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-info btn-small">Bekijken</a>
                                <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-small">Bewerken</a>
                                <form action="{{ route('events.destroy', $event) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je dit evenement wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-small">Verwijderen</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="pagination">
                {{ $events->links() }}
            </div>
        @else
            <div class="empty-state">
                <h2>Geen evenementen gevonden</h2>
                <p>@if (request('search')) Probeer een ander zoekwoord @else Maak je eerste evenement aan! @endif</p>
                <a href="{{ route('events.create') }}" class="btn btn-primary">Evenement aanmaken</a>
            </div>
        @endif
    </div>
</body>
</html>
