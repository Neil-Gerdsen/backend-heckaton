<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuw Evenement - EventHub</title>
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
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .form-header {
            margin-bottom: 30px;
        }
        
        .form-header h1 {
            color: #333;
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-error {
            color: #dc3545;
            font-size: 0.9em;
            margin-top: 5px;
            display: block;
        }
        
        .form-group.error input,
        .form-group.error textarea,
        .form-group.error select {
            border-color: #dc3545;
        }
        
        .form-buttons {
            display: flex;
            gap: 15px;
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
            flex: 1;
            text-align: center;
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
        
        .validation-errors {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .validation-errors h5 {
            margin-bottom: 10px;
        }
        
        .validation-errors ul {
            list-style-position: inside;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>➕ Nieuw Evenement</h1>
                <p>Vul alle velden in om een nieuw evenement aan te maken</p>
            </div>
            
            @if ($errors->any())
                <div class="validation-errors">
                    <h5>⚠️ Er zijn validatiefouten opgetreden:</h5>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('events.store') }}" method="POST">
                @csrf
                
                <div class="form-group @error('title') error @enderror">
                    <label for="title">📋 Titel</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Bijv. My Awesome Conference" required>
                    @error('title')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group @error('description') error @enderror">
                    <label for="description">📝 Beschrijving</label>
                    <textarea id="description" name="description" placeholder="Beschrijf je evenement..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group @error('location') error @enderror">
                    <label for="location">📍 Locatie</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Bijv. Amsterdam, Convention Center" required>
                    @error('location')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group @error('event_date') error @enderror">
                    <label for="event_date">🗓️ Datum en Tijd</label>
                    <input type="datetime-local" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
                    @error('event_date')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group @error('max_attendees') error @enderror">
                    <label for="max_attendees">👥 Max Bezoekers</label>
                    <input type="number" id="max_attendees" name="max_attendees" value="{{ old('max_attendees') }}" min="1" placeholder="Bijv. 100" required>
                    @error('max_attendees')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">✅ Aanmaken</button>
                    <a href="{{ route('events.index') }}" class="btn btn-secondary">❌ Annuleren</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
