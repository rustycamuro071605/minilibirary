# MINI Library Management System

A comprehensive Library Management System built with Laravel using MVC architecture, implementing authentication, book management, student tracking, and automated fine computation.

## Features

### Authentication
- User authentication using Laravel Breeze
- Login and password change functionality
- Secure session management

### Student Management
- Complete student registration and management
- Track student borrowing history
- View active borrowings and accumulated fines
- Students do not need to login to borrow books

### Book Management
- Add, edit, and delete books
- Track inventory (total and available copies)
- Associate multiple authors with books
- Categorize books for better organization

### Author Management
- Create and manage author profiles
- Link authors to multiple books
- Track author bibliographies

### Borrowing System
- Borrow and return books
- Automated due date tracking
- Fine computation: ₱10 per day per overdue book
- Partial and complete book returns
- Real-time inventory updates

### Business Logic
- **Fine Calculation**: ₱10 × overdue days × number of books
- **Inventory Management**: Automatic update of available copies
- **Overdue Tracking**: Real-time overdue book monitoring
- **Return Processing**: Complete return workflow with fine computation

## Technical Implementation

### Architecture
- **Framework**: Laravel 12.x
- **Authentication**: Laravel Breeze
- **Frontend**: Tailwind CSS with Blade templates
- **Database**: SQLite (configurable)

### Database Schema
- **Users**: Authentication system
- **Students**: Student information and borrowing history
- **Authors**: Author profiles and biographies
- **Books**: Book catalog with inventory tracking
- **Borrowings**: Transaction records with fine computation
- **Author_Book**: Many-to-many relationship table

### Relationships
- Student ↔ Borrowing (One-to-Many)
- Book ↔ Borrowing (One-to-Many)
- Author ↔ Book (Many-to-Many)
- Book ↔ Author (Many-to-Many)

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd mini-library-management-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

6. **Access the application**
   - URL: http://localhost:8000
   - Login: test@example.com / password

## Usage

### Default Login
- **Email**: test@example.com
- **Password**: (set during first login)

### Sample Data
The system includes sample data for testing:
- 4 Authors
- 5 Books
- 4 Students
- 3 Sample borrowings (including overdue books)

### Navigation
- **Dashboard**: System overview
- **Students**: Manage student records
- **Authors**: Manage author profiles
- **Books**: Manage book catalog
- **Borrowings**: Track borrowing transactions
- **Overdue**: View overdue books and fines

## Key Features Demonstrated

### MVC Architecture
- **Models**: Eloquent models with proper relationships
- **Views**: Clean, responsive Blade templates
- **Controllers**: RESTful controllers with validation

### Database Design
- Proper foreign key constraints
- Many-to-many relationships
- Data integrity validation

### Business Logic
- Automated fine computation
- Inventory management
- Overdue tracking

### User Experience
- Clean, modern interface
- Responsive design
- Intuitive navigation
- Real-time status updates

## Fine Calculation Logic

The system implements a straightforward fine calculation:

```
Fine = ₱10 × Number of Overdue Days × Number of Overdue Books
```

- Fine is calculated automatically when viewing overdue books
- Fine is finalized when books are returned
- Partial returns update inventory and borrowing records accordingly

## File Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── StudentController.php
│   │   ├── AuthorController.php
│   │   ├── BookController.php
│   │   └── BorrowingController.php
│   └── Models/
│       ├── Student.php
│       ├── Author.php
│       ├── Book.php
│       └── Borrowing.php
├── database/
│   ├── migrations/
│   └── seeders/
└── resources/views/
    ├── students/
    ├── authors/
    ├── books/
    └── borrowings/
```

## Contributing

This project serves as a demonstration of Laravel MVC architecture and library management system implementation. Feel free to extend and modify according to your requirements.

## License

This project is open-sourced software licensed under the MIT license.
