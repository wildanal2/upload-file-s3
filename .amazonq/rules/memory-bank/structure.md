# Project Structure

## Directory Organization

### Core Application (`app/`)
- **Actions/Fortify/**: Authentication action classes for Laravel Fortify
- **Concerns/**: Shared traits for validation rules (Password, Profile)
- **Http/Controllers/**: HTTP request controllers
- **Livewire/Actions/**: Livewire component actions for reactive functionality
- **Models/**: Eloquent models (User model with authentication features)
- **Providers/**: Service providers (App, Fortify configuration)

### Configuration (`config/`)
- **app.php**: Application settings and environment configuration
- **auth.php**: Authentication guards and providers
- **database.php**: Database connections and settings
- **filesystems.php**: File storage configuration (S3 integration)
- **fortify.php**: Two-factor authentication and security features
- **services.php**: Third-party service configurations

### Database (`database/`)
- **factories/**: Model factories for testing and seeding
- **migrations/**: Database schema definitions including two-factor auth
- **seeders/**: Database population scripts
- **database.sqlite**: Local SQLite database file

### Frontend Resources (`resources/`)
- **css/app.css**: Application stylesheets
- **js/app.js**: JavaScript application entry point
- **views/**: Blade templates organized by purpose
  - **components/**: Reusable UI components
  - **flux/**: Livewire Flux UI components
  - **layouts/**: Page layout templates
  - **pages/**: Main application pages (gallery, settings)
  - **partials/**: Template fragments

### Routes (`routes/`)
- **web.php**: Web application routes (gallery home, dashboard)
- **settings.php**: Settings-related routes
- **console.php**: Artisan command definitions

### Testing (`tests/`)
- **Feature/**: Integration tests (Auth, Settings, Dashboard)
- **Unit/**: Unit tests for individual components
- **Pest.php**: Pest testing framework configuration

## Architectural Patterns

### MVC Architecture
- **Models**: Eloquent ORM for database interactions
- **Views**: Blade templates with Livewire components
- **Controllers**: HTTP request handling and business logic

### Component-Based Frontend
- **Livewire Components**: Reactive server-side components
- **Flux UI**: Modern component library for consistent interface
- **Blade Components**: Reusable template components

### Authentication System
- **Laravel Fortify**: Headless authentication backend
- **Two-Factor Authentication**: Enhanced security with 2FA support
- **Profile Management**: User settings and security controls

### File Storage Architecture
- **S3 Integration**: Cloud storage through Laravel filesystem
- **Local Development**: SQLite for rapid development
- **Asset Pipeline**: Vite for modern frontend build process

## Core Relationships
- User authentication flows through Fortify providers
- File uploads connect to S3 via filesystem configuration
- Livewire components provide reactive UI without JavaScript complexity
- Gallery and dashboard serve as primary user interfaces
- Settings system manages user preferences and security options