# Hotel Backend API

This is the PHP backend for the hotel management system.

## Setup Instructions

### 1. Database Setup

1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Create a new database named `hoteln` (or update the database name in `config.php`)
3. Import the SQL files in this order:
   - `1-users.sql` - Creates the users table
   - `2-database-schema.sql` - Creates all other tables (rooms, reservations, housekeeping, room service, spa)

### 2. Configuration

Update `config.php` if needed:
- Database host (default: localhost)
- Database name (default: hoteln)
- Database user (default: root)
- Database password (default: empty)

### 3. API Endpoints

All API endpoints are in the `api/` directory:

#### Authentication
- `api/auth.php?action=login` - POST - Login user
- `api/auth.php?action=register` - POST - Register new user
- `api/auth.php?action=logout` - POST - Logout user

#### Rooms
- `api/rooms.php?action=list` - GET - List available rooms
- `api/rooms.php?action=get&id={id}` - GET - Get room details

#### Reservations
- `api/reservations.php?action=create` - POST - Create reservation (Hold Now Pay Later)
- `api/reservations.php?action=list` - GET - List user reservations
- `api/reservations.php?action=get&id={id}` - GET - Get reservation details
- `api/reservations.php?action=confirm` - POST - Confirm reservation and pay
- `api/reservations.php?action=cancel` - POST - Cancel reservation

#### Housekeeping
- `api/housekeeping.php?action=create` - POST - Create housekeeping request
- `api/housekeeping.php?action=list` - GET - List user requests
- `api/housekeeping.php?action=get&id={id}` - GET - Get request details

#### Room Service
- `api/roomservice.php?action=create` - POST - Create room service order
- `api/roomservice.php?action=list` - GET - List user orders
- `api/roomservice.php?action=get&id={id}` - GET - Get order details

#### Spa
- `api/spa.php?action=create` - POST - Create spa booking
- `api/spa.php?action=list` - GET - List user bookings
- `api/spa.php?action=get&id={id}` - GET - Get booking details
- `api/spa.php?action=cancel` - POST - Cancel booking

#### Admin Dashboard
- `api/admin.php?action=dashboard` - GET - Get dashboard statistics
- `api/admin.php?action=reservations` - GET - Get all reservations
- `api/admin.php?action=housekeeping` - GET - Get all housekeeping requests
- `api/admin.php?action=roomservice` - GET - Get all room service orders
- `api/admin.php?action=spa` - GET - Get all spa bookings

### 4. Admin Access

- Admin login page: `http://localhost/hotel-backend/login.php`
- Admin dashboard: `http://localhost/hotel-backend/dashboard.php`
- Default admin credentials (from 1-users.sql):
  - Email: joy@doe.com
  - Password: 123456

### 5. CORS Configuration

The API is configured to accept requests from `http://localhost:5173` (default Vite dev server port). If your React app runs on a different port, update `api/cors.php`.

## Features

- **Room Reservations**: Hold Now Pay Later - Reserve rooms without immediate payment
- **Housekeeping Requests**: Request cleaning, towels, toiletries, etc.
- **Room Service**: Order food and beverages to rooms
- **Spa Bookings**: Book spa sessions
- **Admin Dashboard**: View and manage all bookings and requests

## Notes

- The API uses PHP sessions for authentication, but also supports user_id in request body for React frontend compatibility
- All API responses are in JSON format
- CORS is enabled for localhost:5173 (React dev server)

