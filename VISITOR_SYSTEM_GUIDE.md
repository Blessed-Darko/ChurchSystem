# Quick Reference Guide - Visitor Registration System

## For End Users

### Registering a Visitor at an Event

1. **Go to Events**
   - Click "Events" in the main navigation menu

2. **Select an Event**
   - Click on the event you want to register a visitor for

3. **Register Visitor**
   - Click the blue "Register Visitor" button
   - Fill in the visitor form:
     - **Full Name** - Enter complete name (required)
     - **Phone Number** - Enter contact number, e.g., +233 24 123 4567 (required)
     - **Address** - Enter their location/address (required)
     - **Visit Status** - Select one of:
       - "Staying/Member" - Regular member
       - "Just Visiting/First Timer" - New/first-time visitor
       - "Guest" - Someone visiting with a member

4. **Submit**
   - Click "Register Visitor" button
   - Visitor will be added to the event

### Viewing Event Visitors

1. **From Event Details Page**
   - Click "View All Visitors" to see complete visitor list
   - Statistics show breakdown by status (Members, First-timers, Guests)

2. **From Dashboard**
   - Card shows total event visitors count
   - Links to visitor management area

---

## For Administrators & Pastors

### Complete Visitor Management

**Location:** Main navigation → Visitors

#### View All Visitors
- See all registered visitors across all events
- Shows visitor name, phone, address, status, event, and registration date
- Uses table format for easy scanning

#### Actions Available
- **View Details** (eye icon) - See full visitor information
- **Edit** (pencil icon) - Update visitor information
- **Delete** (trash icon) - Remove visitor from records
- **Export CSV** - Download all visitor data

### Managing Event-Specific Visitors

1. **Go to Event Page**
   - Navigate to Events → Select an event

2. **View Visitor Statistics**
   - See 4 statistic cards:
     - Total Visitors
     - Members (staying/member status)
     - First Timers (just visiting status)
     - Guests

3. **Visitor Management**
   - Click "View All Visitors" to see complete list
   - Statistics breakdown for that specific event

### Exporting Visitor Data

**Options:**
1. **From Visitors Menu**
   - Click "Export CSV" button
   - Downloads all visitors from all events

2. **From Event Page**
   - Click "Export CSV" button
   - Downloads only visitors from that specific event

**CSV Contains:**
- ID
- Full Name
- Phone
- Address
- Visit Status
- Event Name
- Registration Date/Time

**Usage:**
- Open in Excel, Google Sheets, or LibreOffice
- Use for mail-merge follow-ups
- Filter by visit status for targeted outreach
- Print for records

### Editing Visitor Information

1. **From Visitors List**
   - Click the pencil icon (edit)
   - Update any field
   - Click "Update Visitor"

2. **From Visitor Details Page**
   - Click "Edit" button
   - Make changes
   - Save

### Follow-up Features

**For First-Time Visitors:**
1. Export CSV filtered to just "First-timers"
2. Use contact information for follow-up
3. Welcome call or email
4. Invite to membership programs

**For Members:**
1. Track attendance patterns
2. Identify consistent vs. occasional attendees
3. Plan pastoral care

**For Guests:**
1. Track who brought them
2. Follow up with the person who invited them
3. Encourage return visits

---

## Navigation Map

```
Dashboard (Home)
├── Event Visitors Card (shows count)
├── Upcoming Events (with Register Visitor option)

Events
├── Event List
└── Event Details
    ├── Register Visitor Button
    └── Visitor Management Section
        ├── View All Visitors
        └── Export CSV

Visitors (Main Menu)
├── All Visitors List
├── Edit Visitor
├── Delete Visitor
└── Export CSV
```

---

## Form Fields Explained

### Full Name (Required)
- Complete name of the visitor
- Example: "John Smith" or "Mary Johnson"
- Used for personal greeting and records

### Contact/Phone Number (Required)
- Telephone number for follow-up contact
- Accepts various formats: +233 24 123 4567, (024) 123-4567, 0241234567
- Minimum 7 digits required
- Used for invitations and follow-up

### Location/Address (Required)
- Where the visitor lives or is staying
- Example: "Adjena, Tema" or "123 Main Street, Accra"
- Used for member networking and community awareness

### Visit Status (Required)
- **Staying/Member** - Regular member of the church
- **Just Visiting/First Timer** - New visitor or occasional attendance
- **Guest** - Invited guest of a member
- Helps categorize for follow-up strategy

---

## Keyboard Shortcuts & Tips

- **Tab Key** - Move between form fields
- **Enter Key** - Submit form (when in last field)
- **Mobile** - All forms work on phones and tablets
- **Required Fields** - Marked with red asterisk (*)
- **Validation** - Happens before submission

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| "Phone number is invalid" | Ensure phone has at least 7 digits |
| "Full name is required" | Check that name field is not empty |
| Form reloads without saving | Check for validation errors in red text |
| CSV file opens with garbled text | Open with UTF-8 encoding (usually default) |
| Can't edit/delete visitor | You need Admin or Pastor role |
| Can't register visitor | Make sure you're not already logged out |

---

## Best Practices

1. **Quick Registration**
   - Have phone/address verification ready during check-in
   - Use "First Timer" status for new guests
   - Update status if they become members later

2. **Data Quality**
   - Enter full names (not just "John")
   - Use consistent phone format
   - Get complete address for mailing

3. **Regular Follow-up**
   - Export CSV weekly to see new visitors
   - Contact first-timers within 48 hours
   - Track response rates

4. **Privacy**
   - Keep phone numbers and addresses confidential
   - Don't share visitor lists externally
   - Use CSV data only for church purposes

---

## Statistics & Reporting

### Dashboard Insights
- **Event Visitors Card** - Total visitors count
- Compare month-to-month trends
- Identify growth in attendance

### Event-Specific Metrics
- **Total Visitors** - All registrations for event
- **Members** - Expected repeat attendees
- **First-Timers** - Growth opportunity
- **Guests** - Network effect

### CSV Export Analysis
- Filter by status for targeting
- Calculate conversion rates (First-timers → Members)
- Track attendance patterns over time
- Identify peak visiting times

---

**Last Updated:** November 2024
**System:** Church Management System - Visitor Registration Module
**Version:** 1.0
