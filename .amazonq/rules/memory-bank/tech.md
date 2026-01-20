# Technology Stack

## Core Technologies

### Backend Framework
- **Laravel 12.0**: Modern PHP framework with latest features
- **PHP 8.2+**: Required minimum PHP version for type safety and performance

### Frontend Technologies
- **Livewire 4.0**: Full-stack framework for reactive components
- **Livewire Flux 2.9**: Modern UI component library
- **Tailwind CSS 4.0**: Utility-first CSS framework
- **Vite 7.0**: Fast build tool and development server

### Database
- **SQLite**: Default database for development
- **Eloquent ORM**: Laravel's database abstraction layer

### Authentication & Security
- **Laravel Fortify 1.30**: Headless authentication backend
- **Two-Factor Authentication**: Built-in 2FA support
- **Google2FA**: QR code generation for authenticator apps

### Testing Framework
- **Pest 4.3**: Modern PHP testing framework
- **Pest Laravel Plugin 4.0**: Laravel-specific testing utilities
- **PHPUnit**: Underlying test runner

### Development Tools
- **Laravel Pint 1.24**: Code style fixer
- **Laravel Sail 1.41**: Docker development environment
- **Laravel Tinker 2.10**: Interactive REPL
- **Laravel Pail 1.2**: Log viewer and monitoring

## Build System & Dependencies

### Package Management
- **Composer**: PHP dependency management
- **NPM**: JavaScript package management

### Asset Pipeline
- **Vite**: Module bundler and development server
- **Autoprefixer**: CSS vendor prefix automation
- **Tailwind CSS Vite Plugin**: Integrated CSS processing

### Development Dependencies
- **Faker**: Test data generation
- **Mockery**: PHP mocking framework
- **Collision**: Error reporting enhancement
- **Laravel Boost**: Performance optimization tools

## Development Commands

### Setup Commands
```bash
composer run setup          # Full project setup
composer install           # Install PHP dependencies
npm install                # Install JavaScript dependencies
php artisan key:generate    # Generate application key
php artisan migrate         # Run database migrations
```

### Development Workflow
```bash
composer run dev           # Start development servers (concurrent)
npm run dev               # Start Vite development server
php artisan serve         # Start Laravel development server
php artisan queue:listen  # Process background jobs
php artisan pail          # Monitor application logs
```

### Code Quality
```bash
composer run lint         # Fix code style with Pint
composer run test:lint    # Check code style
composer run test         # Run full test suite
php artisan test          # Run Pest tests
```

### Build Commands
```bash
npm run build            # Build production assets
php artisan config:clear # Clear configuration cache
php artisan optimize     # Optimize application for production
```

## Configuration Files
- **vite.config.js**: Vite build configuration
- **tailwind.config.js**: Tailwind CSS customization
- **phpunit.xml**: Test suite configuration
- **pint.json**: Code style rules
- **boost.json**: Laravel Boost optimization settings