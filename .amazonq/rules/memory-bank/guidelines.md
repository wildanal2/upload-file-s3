# Development Guidelines

## Code Quality Standards

### PHP Code Style
- **PSR-12 Compliance**: Follow PSR-12 coding standards enforced by Laravel Pint
- **Type Declarations**: Use strict typing with return types and parameter types
- **DocBlocks**: Include comprehensive PHPDoc blocks for classes and methods
- **Array Syntax**: Use short array syntax `[]` instead of `array()`
- **String Interpolation**: Use string concatenation or interpolation appropriately

### Naming Conventions
- **Classes**: PascalCase (e.g., `User`, `TwoFactorAuthenticatable`)
- **Methods**: camelCase (e.g., `initials()`, `hasEnabledTwoFactorAuthentication()`)
- **Variables**: camelCase (e.g., `$twoFactorEnabled`, `$requiresConfirmation`)
- **Constants**: SCREAMING_SNAKE_CASE
- **Database Tables**: snake_case plural (e.g., `users`, `migrations`)
- **Route Names**: dot notation (e.g., `login.store`, `two-factor.login`)

### File Organization
- **Namespace Structure**: Follow PSR-4 autoloading with `App\\` namespace
- **Single Responsibility**: One class per file with descriptive names
- **Directory Grouping**: Organize by feature/domain (Auth, Settings, etc.)
- **Blade Templates**: Use kebab-case for file names with descriptive paths

## Livewire Component Patterns

### Component Structure
- **Anonymous Components**: Use `new class extends Component` for single-use components
- **Locked Properties**: Use `#[Locked]` attribute for read-only state properties
- **Validation Attributes**: Use `#[Validate]` with specific rules and options
- **Property Initialization**: Initialize properties in `mount()` method with dependency injection

### State Management
```php
#[Locked]
public bool $twoFactorEnabled;

#[Validate('required|string|size:6', onUpdate: false)]
public string $code = '';
```

### Method Patterns
- **Action Injection**: Inject Laravel actions as method parameters
- **State Reset**: Use `reset()` method for clearing component state
- **Error Handling**: Use `addError()` and `resetErrorBag()` for validation feedback
- **Modal Control**: Implement dedicated methods for modal state management

### Blade Integration
- **Wire Directives**: Use `wire:model`, `wire:click` for reactive behavior
- **Conditional Rendering**: Use `@if`, `@empty`, `@error` for state-based display
- **Component Inclusion**: Use `<livewire:component-name />` syntax for nested components

## Authentication & Security Patterns

### Laravel Fortify Integration
- **Feature Gates**: Use `Features::enabled()` to check feature availability
- **Action Classes**: Leverage Fortify actions for authentication operations
- **Two-Factor Setup**: Implement confirmation flow with QR codes and manual keys
- **Security Validation**: Always validate user permissions before sensitive operations

### User Model Patterns
```php
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;
    
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];
}
```

## Testing Standards

### Pest Testing Framework
- **Functional Tests**: Use descriptive test names with `test('description', function() {})`
- **Factory Usage**: Use model factories for test data generation
- **Feature Testing**: Test complete user workflows and authentication flows
- **Assertion Patterns**: Use Laravel's built-in assertions (`assertOk()`, `assertAuthenticated()`)

### Test Organization
```php
test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();
    
    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);
    
    $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));
    
    $this->assertAuthenticated();
});
```

## Configuration Management

### Environment-Based Configuration
- **Default Values**: Always provide sensible defaults in config files
- **Environment Variables**: Use `env()` function with fallback values
- **Database Configuration**: Support multiple database drivers with consistent structure
- **Feature Flags**: Use environment variables to toggle application features

### Service Provider Patterns
- **Eager Loading**: Register essential services in eager providers array
- **Deferred Loading**: Use deferred providers for optional services
- **Service Discovery**: Leverage Laravel's automatic service discovery

## Frontend Integration

### Flux UI Components
- **Component Library**: Use Flux components for consistent UI (`flux:button`, `flux:modal`)
- **Variant System**: Utilize variant props for component styling (`variant="primary"`)
- **Icon Integration**: Use Flux icon system with consistent naming
- **Responsive Design**: Implement mobile-first responsive patterns

### Alpine.js Integration
```html
<div x-data="{
    copied: false,
    async copy() {
        try {
            await navigator.clipboard.writeText('{{ $manualSetupKey }}');
            this.copied = true;
            setTimeout(() => this.copied = false, 1500);
        } catch (e) {
            console.warn('Could not copy to clipboard');
        }
    }
}">
```

## Database Patterns

### Migration Standards
- **Descriptive Names**: Use clear, action-based migration names
- **Foreign Key Constraints**: Enable foreign key constraints by default
- **Index Strategy**: Add appropriate indexes for query performance
- **Rollback Support**: Always implement `down()` methods for migrations

### Model Relationships
- **Eloquent Conventions**: Follow Laravel naming conventions for relationships
- **Mass Assignment**: Use `$fillable` for security and explicit field control
- **Attribute Casting**: Use `casts()` method for type conversion
- **Hidden Attributes**: Hide sensitive fields from serialization

## Error Handling & Validation

### Validation Patterns
- **Form Requests**: Use dedicated request classes for complex validation
- **Inline Validation**: Use Livewire validation attributes for simple cases
- **Custom Rules**: Create reusable validation rules for business logic
- **Error Display**: Use consistent error messaging across components

### Exception Handling
- **Try-Catch Blocks**: Handle exceptions gracefully with user-friendly messages
- **Logging**: Log errors appropriately without exposing sensitive information
- **Fallback Behavior**: Provide meaningful fallbacks when operations fail