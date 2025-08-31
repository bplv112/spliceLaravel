# Product Feedback Tool

A modern, responsive web-based Product Feedback Tool built with Laravel and Vue.js that allows users to submit and view product feedback. The tool facilitates communication between users and the product development team.

## Features

### ✅ User Authentication
- User registration and login with Laravel Sanctum
- Secure token-based authentication
- User profile management

### ✅ Feedback Submission
- User-friendly form for submitting feedback
- Multiple feedback categories (Bug Report, Feature Request, Improvement, UI/UX, Performance, Documentation)
- Rich text description with validation
- Status tracking (Open, In Progress, Resolved, Closed)

### ✅ Feedback Listing
- Paginated list of feedback items
- Advanced filtering by category, status, and search terms
- Real-time statistics dashboard
- Responsive design for desktop and mobile

### ✅ Commenting System
- Users can leave comments on feedback items
- Rich text formatting support (bold, italic, code blocks)
- User mentions using @ symbol
- Nested comments support
- Comment editing and deletion

### ✅ User Experience
- Modern, intuitive interface using Tailwind CSS
- Responsive design that works on all devices
- Real-time notifications
- Smooth animations and transitions
- Beautiful color-coded categories and status indicators

## Technology Stack

### Backend
- **Laravel 12** - PHP framework
- **Laravel Sanctum** - API authentication
- **SQLite** - Database (can be easily changed to MySQL/PostgreSQL)
- **Eloquent ORM** - Database relationships and queries

### Frontend
- **Vue.js 3** - Progressive JavaScript framework
- **Tailwind CSS** - Utility-first CSS framework
- **Axios** - HTTP client for API calls
- **Font Awesome** - Icons

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js 18 or higher (for frontend dependencies)

### Step 1: Clone the Repository
```bash
git clone <repository-url>
cd spliceLaravel
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies (if needed for future enhancements)
npm install
```

### Step 3: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Setup
```bash
# Run migrations
php artisan migrate

# Import all sample data (categories, users, feedback, and comments)
php artisan db:seed
```

**Available Seeders:**
- `FeedbackCategorySeeder` - Creates 6 default feedback categories
- `UserSeeder` - Creates 8 sample users with credentials
- `FeedbackSeeder` - Creates 12 sample feedback items
- `CommentSeeder` - Creates 24 sample comments with mentions and replies

**Individual Seeder Options:**
```bash
# Seed only categories
php artisan db:seed --class=FeedbackCategorySeeder

# Seed only users
php artisan db:seed --class=UserSeeder

# Seed only feedback items
php artisan db:seed --class=FeedbackSeeder

# Seed only comments
php artisan db:seed --class=CommentSeeder
```

**Sample User Credentials:**
After running the seeders, you can login with any of these accounts:
- `john.smith@example.com` / `password123`
- `jane.doe@example.com` / `password123`
- `mike.wilson@example.com` / `password123`
- `sarah.johnson@example.com` / `password123`
- `david.brown@example.com` / `password123`
- `emma.davis@example.com` / `password123`
- `alex.taylor@example.com` / `password123`
- `lisa.anderson@example.com` / `password123`

### Step 5: Start the Development Server
```bash
# Start Laravel development server
php artisan serve
```

The application will be available at `http://localhost:8000`

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout (requires authentication)
- `GET /api/user` - Get current user (requires authentication)

### Feedback
- `GET /api/feedback` - List feedback with pagination and filters
- `POST /api/feedback` - Create new feedback (requires authentication)
- `GET /api/feedback/{id}` - Get specific feedback details
- `PUT /api/feedback/{id}` - Update feedback (requires authentication)
- `DELETE /api/feedback/{id}` - Delete feedback (requires authentication)
- `GET /api/feedback-categories` - List all categories

### Comments
- `POST /api/feedback/{id}/comments` - Add comment to feedback (requires authentication)
- `PUT /api/comments/{id}` - Update comment (requires authentication)
- `DELETE /api/comments/{id}` - Delete comment (requires authentication)
- `GET /api/users/search` - Search users for mentions

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `created_at`, `updated_at` - Timestamps

### Feedback Categories Table
- `id` - Primary key
- `name` - Category name
- `description` - Category description
- `color` - Hex color code for UI
- `created_at`, `updated_at` - Timestamps

### Feedback Items Table
- `id` - Primary key
- `title` - Feedback title
- `description` - Feedback description
- `category_id` - Foreign key to categories
- `user_id` - Foreign key to users
- `status` - Enum (open, in_progress, resolved, closed)
- `created_at`, `updated_at` - Timestamps

### Feedback Comments Table
- `id` - Primary key
- `content` - Comment content
- `user_id` - Foreign key to users
- `feedback_item_id` - Foreign key to feedback items
- `parent_id` - Foreign key for nested comments
- `mentions` - JSON array of mentioned user IDs
- `created_at`, `updated_at` - Timestamps

## Usage

### For Users
1. **Register/Login**: Create an account or log in to access the feedback system
2. **Submit Feedback**: Click "New Feedback" to submit bug reports, feature requests, or improvements
3. **Browse Feedback**: View all feedback items with filtering and search capabilities
4. **Comment**: Add comments to feedback items and mention other users using @
5. **Track Progress**: Monitor the status of your submitted feedback

### For Development Team
1. **Review Feedback**: Browse and filter feedback by category and status
2. **Update Status**: Change feedback status as work progresses
3. **Respond**: Add comments to provide updates and gather more information
4. **Analytics**: View statistics on feedback volume and status distribution

## Features in Detail

### Rich Text Formatting
Comments support basic markdown-style formatting:
- `**bold text**` for **bold text**
- `*italic text*` for *italic text*
- `` `code` `` for `code`

### User Mentions
Users can mention others in comments using the @ symbol:
- Type `@username` to mention a user
- Mentioned users are highlighted and linked
- Mentions are stored and can be used for notifications

### Status Management
Feedback items have four statuses:
- **Open**: New feedback awaiting review
- **In Progress**: Work has begun on the feedback
- **Resolved**: Feedback has been addressed
- **Closed**: Feedback is no longer relevant

### Responsive Design
The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## Sample Data

The application comes with comprehensive sample data to demonstrate all features:

### Categories (6 items)
- **Bug Report** - Report software bugs and issues
- **Feature Request** - Suggest new features and improvements
- **Improvement** - General improvement suggestions
- **UI/UX** - User interface and experience feedback
- **Performance** - Performance-related feedback
- **Documentation** - Documentation and help requests

### Users (8 accounts)
Sample users with different roles and names for testing mentions and collaboration.

### Feedback Items (12 items)
Diverse feedback across all categories with different statuses to demonstrate the full workflow.

### Comments (24 items)
- Rich text formatting examples
- User mentions and replies
- Nested comment threads
- Various discussion scenarios

## Security Features

- **Laravel Sanctum** for secure API authentication
- **CSRF protection** on all forms
- **Input validation** and sanitization
- **SQL injection prevention** through Eloquent ORM
- **XSS protection** through proper output escaping
- **Authorization** - users can only edit their own feedback and comments

