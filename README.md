# Logistic Application

A modern logistics management system built with Laravel and Vue.js for tracking packages and managing delivery statuses.

**Bachelor Degree Graduation Project** - This application was developed as a graduation project for Bachelor's degree completion.

## Features

- Package tracking and management
- Status monitoring system
- User authentication and authorization
- Real-time updates
- Responsive design with Bootstrap 5

## Technology Stack

- **Backend**: Laravel 10.x
- **Frontend**: Vue.js 3.x
- **Styling**: Bootstrap 5.3
- **Database**: MySQL
- **Build Tool**: Vite
- **Package Manager**: Composer, NPM

## Requirements

- PHP >= 8.1
- Composer
- Node.js >= 16.x
- MySQL >= 5.7
- NPM or Yarn

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd logistic
```

### 2. Install Dependencies

Install PHP dependencies:
```bash
composer install
```

Install JavaScript dependencies:
```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file:
```bash
cp .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

Configure your database in the `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=logisticsdb
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Database Setup

Create the database:
```bash
mysql -u root -p
CREATE DATABASE logisticsdb;
exit;
```

Run migrations:
```bash
php artisan migrate
```

(Optional) Seed the database:
```bash
php artisan db:seed
```

### 5. Storage Link

Create symbolic link for storage:
```bash
php artisan storage:link
```

## Running the Application

### Development Mode

Start the Laravel development server:
```bash
php artisan serve
```

In a separate terminal, start the Vite development server:
```bash
npm run dev
```

The application will be available at: **http://127.0.0.1:8000**

### Production Build

Build assets for production:
```bash
npm run build
```

## Project Structure

```
logistic/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   │   ├── Package.php
│   │   ├── Status.php
│   │   └── User.php
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
└── tests/
```

## Key Models

- **User**: Authentication and user management
- **Package**: Package tracking and management
- **Status**: Delivery status tracking

## API Endpoints

(Add your API endpoints documentation here)

## Testing

Run the test suite:
```bash
php artisan test
```

Run specific test file:
```bash
php artisan test --filter=TestName
```

## Deployment

### Production Checklist

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Run `npm run build`
7. Set proper file permissions
8. Configure web server (Apache/Nginx)

## Troubleshooting

### Clear Application Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Regenerate Autoload Files

```bash
composer dump-autoload
```

## About This Project

This application was developed as a graduation project for a Bachelor's degree in Computer Science / Software Engineering. The project demonstrates:

- Full-stack web development capabilities
- Modern web technologies and frameworks
- Database design and management
- User authentication and authorization
- RESTful API design
- Frontend and backend integration
- Software engineering best practices

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project was created as an academic graduation project. All rights reserved.

## Contact

For questions or support, please contact the development team.

## Acknowledgments

- Laravel Framework
- Vue.js
- Bootstrap
- All open-source contributors
