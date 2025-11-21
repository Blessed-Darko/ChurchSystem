# Quick Start - Setup & Testing Guide

## 30-Second Setup

### Step 1: Database Migration (2 minutes)
```sql
-- Copy the contents of DATABASE_MIGRATION_INSTRUCTIONS.sql
-- Or run directly:
source database/migration_add_visitors_table.sql;
```

### Step 2: Verify Installation (1 minute)
```
✓ Login to the application
✓ Check if "Visitors" appears in main navigation
✓ Look for visitor statistics on dashboard
```

### Step 3: Test Visitor Registration (3 minutes)
```
1. Go to Events
2. Click on any event
3. Click "Register Visitor"
4. Fill in test data:
   - Name: Test Visitor
   - Phone: 024 123 4567
   - Address: Test Street
   - Status: Just Visiting/First Timer
5. Click Submit
```

### Step 4: Verify Features (2 minutes)
```
✓ Check event shows visitor count
✓ Click "View All Visitors"
✓ Verify visitor appears in list
✓ Test CSV export
✓ Check logo displays correctly
```

---

## File Checklist

**New Model Files:**
- ✅ models/Visitor.php

**New Controller Files:**
- ✅ controllers/VisitorController.php

**New View Files:**
- ✅ views/visitors/create.php
- ✅ views/visitors/index.php
- ✅ views/visitors/show.php
- ✅ views/visitors/edit.php
- ✅ views/visitors/event_visitors.php

**New Database Files:**
- ✅ database/migration_add_visitors_table.sql

**New Assets:**
- ✅ assets/images/logo.svg

**Documentation:**
- ✅ IMPLEMENTATION_GUIDE.md
- ✅ VISITOR_SYSTEM_GUIDE.md
- ✅ COMPLETION_REPORT.md
- ✅ DATABASE_MIGRATION_INSTRUCTIONS.sql

**Updated Files:**
- ✅ models/User.php (added getById method)
- ✅ views/layouts/header.php (logo + navigation)
- ✅ views/auth/login.php (logo + branding)
- ✅ views/dashboard/index.php (visitor stats)
- ✅ views/events/show.php (visitor integration)
- ✅ assets/css/style.css (branding styles)

---

## Testing Workflow

### Bug Fix Verification
```
1. Click your profile (top-right corner)
   Expected: Profile page loads without error
   
2. Verify user information displays
   Expected: See name, email, role
   
3. Try editing profile
   Expected: Changes save successfully
```

### Visitor Registration Flow
```
1. Dashboard → Events → Select Event
   Expected: Event details show
   
2. Click "Register Visitor"
   Expected: Registration form appears
   
3. Fill form with test data
   Expected: Form validates fields
   
4. Submit form
   Expected: Success message, redirect to event
   
5. Visitor count increases
   Expected: Total visitors card updates
```

### Visitor Management
```
1. Dashboard → Navigation → Visitors
   Expected: Visitors list appears
   
2. See all registered visitors
   Expected: Table shows all data
   
3. Click View on a visitor
   Expected: Details page opens
   
4. Click Edit
   Expected: Edit form opens with populated data
   
5. Click Export CSV
   Expected: CSV file downloads
```

### Branding Check
```
1. Logout and go to login page
   Expected: Logo centered at top
   
2. Login and check navigation
   Expected: Logo appears next to "The Church of Pentecost"
   
3. Check all pages
   Expected: Church name in page titles
   
4. Test on mobile
   Expected: Logo responsive and readable
```

---

## Troubleshooting

### Database Errors

**Error: "Table 'church_system.visitors' doesn't exist"**
- Solution: Run the migration SQL file
- File: DATABASE_MIGRATION_INSTRUCTIONS.sql

**Error: "Foreign key constraint fail"**
- Solution: Event ID must exist in events table
- Check: SELECT id FROM events;

### Display Issues

**Logo not showing**
- Check: File path in header.php
- SVG is embedded, no image file needed
- Browser might need cache clear (Ctrl+Shift+Delete)

**Page title wrong**
- Check: Page $pageTitle variable
- Should show "The Church of Pentecost - Adjena Central"

**Visitors not appearing**
- Check: Database migration ran
- Verify: At least one visitor was registered
- Try: Refresh the page

### Form Issues

**Phone validation error**
- Must have at least 7 digits
- Try: 024 1234567 or +233 24 1234567

**Required fields error**
- All fields must be filled:
  - Full Name
  - Phone
  - Address
  - Visit Status

---

## Common Tasks

### Register a Visitor Quickly
```
Events → Event Details → Register Visitor 
→ Name, Phone, Address, Status → Submit
```

### View All Visitors
```
Navigation → Visitors → See all registered visitors
```

### Export Visitor Data
```
Visitors → Export CSV (downloads all)
Or: Event Details → View All Visitors → Export CSV (event only)
```

### Edit Visitor Information
```
Visitors → Click Edit Icon → Update Fields → Save
```

### Check Visitor Statistics
```
Event Details → See 4 cards (Total, Members, First-timers, Guests)
Or: Visitors → Event Visitors → Statistics dashboard
```

---

## Required Database

**Database Name:** church_system

**Tables Used:**
- events (existing)
- visitors (newly created)

**No other modifications needed**

---

## Browser Compatibility

Tested and working on:
- ✅ Chrome/Chromium
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ✅ Mobile browsers

---

## Performance Tips

1. **Mobile Check-in**: Keep laptop nearby for quick registration
2. **Batch Export**: Export visitor CSV weekly for follow-up
3. **Filter Visitors**: Use CSV in Excel to filter by status
4. **Archive Old**: Keep monthly exports for records

---

## Backup Recommendations

```bash
# Before migration
mysqldump -u root -p church_system > backup_pre_visitors.sql

# After setup complete
mysqldump -u root -p church_system > backup_post_visitors.sql

# Weekly
mysqldump -u root -p church_system > backup_$(date +%Y%m%d).sql
```

---

## Need More Help?

**Documentation Files:**
1. IMPLEMENTATION_GUIDE.md - Technical details
2. VISITOR_SYSTEM_GUIDE.md - User guide
3. COMPLETION_REPORT.md - What was implemented
4. DATABASE_MIGRATION_INSTRUCTIONS.sql - Database setup

---

## Success Indicators

✅ User profile loads without error
✅ Visitor registration form appears and works
✅ Visitors display in lists with all details
✅ CSV export downloads correctly
✅ Logo displays on login and navigation
✅ Church name shows on all pages
✅ Dashboard shows visitor count
✅ Event pages show visitor statistics
✅ Responsive design works on mobile
✅ All validation works correctly

---

**Setup Time:** ~10 minutes
**Testing Time:** ~15 minutes
**Total Deployment Time:** ~25 minutes

**Status: ✅ READY FOR PRODUCTION**
