<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - EventHub</title>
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
            max-width: 900px;
            margin: 0 auto;
        }
        
        .back-link {
            display: inline-block;
            color: white;
            margin-bottom: 20px;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s;
        }
        
        .back-link:hover {
            opacity: 0.8;
        }
        
        .detail-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
        }
        
        .detail-title {
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .detail-location {
            font-size: 1.2em;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .detail-meta {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .meta-item-label {
            opacity: 0.9;
        }
        
        .detail-body {
            padding: 40px;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.3em;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-content {
            color: #555;
            line-height: 1.8;
            font-size: 1em;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .info-box-label {
            color: #999;
            font-size: 0.9em;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .info-box-value {
            color: #333;
            font-size: 1.2em;
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 20px;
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
        
        .action-buttons {
            display: flex;
            gap: 15px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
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
        
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        
        .success-alert {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('events.index') }}" class="back-link">← Terug naar alle evenementen</a>
        
        <div class="detail-card">
            <div class="detail-header">
                <div class="detail-title">{{ $event->title }}</div>
                <div class="detail-location">
                    📍 {{ $event->location }}
                </div>
                <div class="detail-meta">
                    <div class="meta-item">
                        <span>📅</span>
                        <span>{{ $event->event_date->format('d M Y H:i') }}</span>
                    </div>
                    <div class="meta-item">
                        <span>👥</span>
                        <span>{{ $event->max_attendees }} bezoekers</span>
                    </div>
                </div>
            </div>
            
            <div class="detail-body">
                @if (session('success'))
                    <div class="success-alert">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                
                <span class="status-badge status-{{ $event->status }}">
                    @if ($event->status === 'future')
                        🚀 Toekomst
                    @elseif ($event->status === 'today')
                        ⭐ Vandaag
                    @else
                        ✔️ Voorbij
                    @endif
                </span>
                
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-box-label">Locatie</div>
                        <div class="info-box-value">{{ $event->location }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">Datum & Tijd</div>
                        <div class="info-box-value">{{ $event->event_date->format('d M Y H:i') }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">Max Bezoekers</div>
                        <div class="info-box-value">{{ $event->max_attendees }}</div>
                    </div>
                </div>
                
                <div class="section">
                    <div class="section-title">📝 Beschrijving</div>
                    <div class="section-content">
                        {{ $event->description }}
                    </div>
                </div>
                
                <div class="section">
                    <div class="section-title">📊 Details</div>
                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-box-label">Aangemaakt op</div>
                            <div class="info-box-value">{{ $event->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="info-box">
                            <div class="info-box-label">Laatst gewijzigd</div>
                            <div class="info-box-value">{{ $event->updated_at->format('d M Y H:i') }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">✏️ Bewerken</a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je dit evenement wilt verwijderen? Dit kan niet ongedaan gemaakt worden.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">🗑️ Verwijderen</button>
                    </form>
                    <a href="{{ route('events.index') }}" class="btn btn-secondary">← Terug</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
