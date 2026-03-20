# 🎯 QUICK START GUIDE - EventHub

## ⚡ 60 Second Setup

```bash
# 1. Open terminal in project folder
cd c:\Users\Neil\Herd\heckaton

# 2. Run migrations (if first time)
php artisan migrate

# 3. Seed with sample data (if first time)
php artisan db:seed

# 4. Start server
php artisan serve

# 5. Open browser
# http://localhost:8000/events
```

## 🎯 Main URLs

```
📋 View All Events:      http://localhost:8000/events
➕ Create New Event:     http://localhost:8000/events/create
👁️  View Event Details:  http://localhost:8000/events/1
✏️  Edit Event:          http://localhost:8000/events/1/edit
```

## 🧪 Quick Test

1. Go to http://localhost:8000/events
2. Click "➕ Nieuw Evenement"
3. Fill in form:
   - Title: "My Test Event"
   - Description: "Test description"
   - Location: "Amsterdam"
   - Date: (tomorrow)
   - Max Attendees: 50
4. Click "✅ Aanmaken"
5. Event appears in list!

## 🔍 Test Search

On events page:
1. Type "Amsterdam" in search box
2. Click "🔍 Zoeken"
3. Only Amsterdam events show
4. Click "Alles weergeven" to reset

## 📋 Features to Try

- ✅ Create event
- ✅ View all events
- ✅ View event details
- ✅ Edit event
- ✅ Delete event (with confirmation)
- ✅ Search by title/location
- ✅ See status badges (past/today/future)
- ✅ View max attendees info

## 📱 Device Compatibility

- ✅ Desktop
- ✅ Tablet
- ✅ Mobile

All views are responsive!

## ❌ Port Issues?

If you get "Failed to listen on port 8000":

```bash
# Try different port
php artisan serve --port=3000
php artisan serve --port=5000
php artisan serve --port=8080
```

## 🗑️ Reset Everything

```bash
# Clear all and start fresh
php artisan migrate:refresh --seed
```

## 📊 What's Included

✅ 6 Sample Events Loaded
✅ All CRUD Operations Working
✅ Form Validation
✅ Search Functionality
✅ Status Badges  
✅ Responsive Design
✅ Database Setup

## 🎉 That's It!

Your EventHub is ready to use! 🚀

---

**For detailed info, see:**
- EVENTHUB_GUIDE.md (full documentation)
- IMPLEMENTATION_CHECKLIST.md (what was built)
- README_SETUP.md (troubleshooting)

