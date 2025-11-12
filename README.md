# Event Reminder Application

A modern web application built with CodeIgniter 4, Tailwind CSS, and PostgreSQL for managing and tracking events with real-time countdown timers, automatic status tracking, and interactive dashboards.

## Features

- **User Authentication**: Secure register and login with email/password
- **Event Management**: Full CRUD operations for events (Create, Read, Update, Delete)
- **Automatic Status Tracking**: Real-time event status detection (Upcoming, Ongoing, Completed)
- **Real-Time Countdown**: Live countdown timer showing days, hours, minutes remaining
- **Event Duration Support**: Optional end date/time for multi-day events
- **Dashboard Statistics**: Real-time stats showing event counts by status
- **Responsive Design**: Beautiful Tailwind CSS UI optimized for all devices
- **Modal Forms**: Elegant popup forms for creating and editing events
- **Location Support**: Track event locations
- **Session Management**: Secure session-based authentication
- **Timezone Support**: Explicit timezone handling for accurate time calculations

## Requirements

- PHP 8.2+
- PostgreSQL 12+
- Composer
- Node.js 14+ (for Tailwind CSS CLI)
- npm or yarn

## Installation

### 1. Database Setup

Create a PostgreSQL database:

```sql
CREATE DATABASE event_reminder;
```

### 2. Environment Configuration

The `.env` file is already configured with:
- Database: event_reminder
- Username: your_username
- Password: your_password
- Host: localhost:5432

### 3. Install PHP Dependencies

```bash
cd event-reminder
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

This will install:
- Tailwind CSS v3.3.0
- PostCSS
- Autoprefixer

### 5. Run Database Migrations

```bash
php spark migrate
```

## Running the Application

### Start Development Server

```bash
php spark serve
```

The application will be available at: `http://localhost:8080`

### Develop with Auto-Rebuild CSS (Optional)

In another terminal, watch Tailwind CSS files for changes:

```bash
npm run dev
```

This watches `public/css/input.css` and auto-rebuilds `public/css/output.css` when you make changes.

### Build Production CSS

For production, minify and optimize CSS:

```bash
npm run build
```

This generates minified CSS at `public/css/output.css`

## Project Structure

```
event-reminder/
├── app/
│   ├── Controllers/
│   │   ├── Auth.php           # Authentication controller
│   │   ├── Dashboard.php      # Dashboard controller
│   │   └── EventController.php # Event CRUD controller
│   ├── Models/
│   │   ├── User.php           # User model
│   │   └── Event.php          # Event model with status/countdown logic
│   ├── Filters/
│   │   ├── AuthFilter.php     # Protect authenticated routes
│   │   └── GuestFilter.php    # Protect public routes
│   ├── Database/
│   │   └── Migrations/        # Database migrations
│   ├── Views/
│   │   ├── layout.php         # Main layout template
│   │   ├── home.php           # Landing page
│   │   ├── auth/              # Authentication views
│   │   ├── dashboard/         # Dashboard views
│   │   └── event/             # Event management views
│   └── Config/
│       ├── Routes.php         # Route configuration
│       └── Filters.php        # Filter configuration
├── public/
│   ├── index.php              # Application entry point
│   └── css/
│       ├── input.css          # Tailwind input file
│       ├── output.css         # Compiled CSS (auto-generated)
│       └── [other assets]
├── .env                       # Environment configuration
├── package.json               # NPM dependencies
├── tailwind.config.js         # Tailwind configuration
└── composer.json              # PHP dependencies
```

## Routes

### Public Routes
- `GET /` - Landing page
- `GET /auth/login` - Login page
- `GET /auth/register` - Registration page
- `POST /auth/do-login` - Process login
- `POST /auth/do-register` - Process registration

### Protected Routes (Require Authentication)
- `GET /dashboard` - Dashboard with all events and statistics
- `POST /event/store` - Save new event (AJAX)
- `POST /event/update/:id` - Update event (AJAX)
- `GET /event/delete/:id` - Delete event (AJAX)
- `POST /dashboard/update-event-status` - Update event status (AJAX)
- `GET /auth/logout` - Logout user

## Database Schema

### users Table
- id (BIGINT, Primary Key)
- name (VARCHAR 255)
- email (VARCHAR 255, Unique)
- password (VARCHAR 255)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

### events Table
- id (BIGINT, Primary Key)
- user_id (BIGINT, Foreign Key → users.id)
- title (VARCHAR 255, Required)
- description (TEXT, Nullable)
- event_date (TIMESTAMP, Required) - Event start date/time
- event_end_date (TIMESTAMP, Nullable) - Event end date/time (optional)
- location (VARCHAR 255, Nullable)
- status (VARCHAR 50, Auto-tracked) - Upcoming/Ongoing/Completed
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

## Event Status

Events automatically show one of three statuses (tracked in database):

1. **Upcoming** (Blue) - Event start date is in the future
2. **Ongoing** (Orange) - Today is between event start and end date, or start date is today
3. **Completed** (Green) - Event end date has passed or start date was in the past

Status is calculated using explicit timezone (Asia/Jakarta) to ensure consistency between frontend and backend.

## Countdown Feature

For upcoming events, a countdown timer shows:
- Days remaining until event starts
- Hours remaining
- Minutes remaining
- Formatted display: "5d 3h 45m remaining"

For ongoing events (with end date), a countdown shows time "until end":
- Time remaining until event ends

Countdowns update every second in real-time without page refresh.

## Security Features

- Password hashing using bcrypt
- Session-based authentication
- CSRF protection (can be enabled in config)
- SQL injection prevention via ORM
- Input validation and sanitization
- Secure database migrations

## UI/UX Highlights

- Clean, modern design with Tailwind CSS
- Responsive grid layout for event cards
- Color-coded event status badges
- Smooth transitions and hover effects
- Modal-ready form structure
- Accessible form inputs and labels
- User-friendly navigation

## Troubleshooting

### Database Connection Error
- Ensure PostgreSQL is running
- Check `.env` file database credentials
- Verify the database exists: `event_reminder`

### Migrations Not Running
- Ensure database exists
- Run: `php spark migrate`
- Check `app/Database/Migrations/` folder

### CSS and Styling

### Tailwind CSS
- Version: 3.3.0
- Build tool: Official Tailwind CLI
- Input file: `public/css/input.css`
- Output file: `public/css/output.css` (auto-generated)
- Configuration: `tailwind.config.js`

### Building Styles

**Development** (watch for changes):
```bash
npm run dev
```

**Production** (minified):
```bash
npm run build
```

### Custom Components
Common CSS classes defined in `public/css/input.css`:
- `.btn-primary` - Primary action button
- `.btn-secondary` - Secondary action button
- `.btn-danger` - Danger/delete button
- `.input-field` - Form input styling
- `.card` - Card component styling

### CSS Not Loading
- CSS is pre-compiled in `public/css/output.css`
- For development, edit `public/css/input.css` and run `npm run dev`
- For production, run `npm run build` to generate minified CSS

### Session Issues
- Ensure `writable/` directory has write permissions
- Check `session.php` config in `app/Config/`

## Dashboard Features

### Event Statistics
- **Total Events**: Shows total count of all events
- **Upcoming**: Count of events yet to start
- **Ongoing**: Count of events currently happening
- **Completed**: Count of finished events

Stats update automatically when event status changes.

### Event Cards
Each event card displays:
- Event title with status badge
- Full description
- Start date and time
- End date and time (if provided)
- Location
- Countdown timer (for upcoming/ongoing events)
- Edit and Delete buttons

### Modal Forms
- **Create Event Modal**: Add new events with all details
- **Edit Event Modal**: Update existing events
- Clean, user-friendly forms with real-time validation
- All required fields marked with asterisks

## API Endpoints (AJAX)

The following endpoints are used for AJAX operations:

- `POST /event/store` - Create new event
  - Body: title, description, event_date, event_end_date, location
  - Response: success status with event data

- `POST /event/update/:id` - Update event
  - Body: title, description, event_date, event_end_date, location
  - Response: success status with updated data

- `GET /event/delete/:id` - Delete event
  - Response: success status

- `POST /dashboard/update-event-status` - Update event status
  - Body: event_id, status
  - Response: success status

## Real-Time Features

- **Auto-Update Countdowns**: Every second, countdowns recalculate and display
- **Auto-Detect Status Changes**: System checks if events changed status and updates database
- **Live Statistics**: Dashboard stats update automatically when events are created/updated/deleted
- **No Page Refresh Needed**: All operations use AJAX for seamless experience

## Support

For issues or questions, please check:
1. PHP error logs in `writable/logs/`
2. Database connection in `.env`
3. File permissions on `writable/` directory

## License

MIT License - Feel free to use this project for personal or commercial purposes.
