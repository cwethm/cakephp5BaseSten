# CakePHP 5 Lexicon Application - Development Guide

## Table of Contents
1. [Project Structure](#project-structure)
2. [Architecture Guidelines](#architecture-guidelines)
3. [Coding Standards](#coding-standards)
4. [Extension Points](#extension-points)
5. [Safe Classes for Extension](#safe-classes-for-extension)
6. [Design Patterns](#design-patterns)
7. [Required Tools & Dependencies](#required-tools--dependencies)
8. [Development Workflow](#development-workflow)
9. [Testing Guidelines](#testing-guidelines)
10. [Performance Considerations](#performance-considerations)

---

## Project Structure

```
/
├── src/                          # Main application source
│   ├── Controller/              # CakePHP controllers
│   ├── Model/                   # Models (Entities/Tables)
│   ├── Service/                 # Business logic services
│   ├── Middleware/              # HTTP middleware
│   └── Utility/                 # Utility classes
├── plugins/                     # CakePHP plugins
│   ├── LemonInterop/           # Lemon model interoperability
│   ├── LemonTools/             # Schema and compliance tools
│   ├── LanguageDictionary/     # Multi-language support
│   ├── Usermgmt/               # User management
│   └── Workbench/              # Development utilities
├── config/                      # Configuration files
├── templates/                   # View templates
├── tests/                       # Test suites
└── vendor/                      # Composer dependencies
```

---

## Architecture Guidelines

### 1. **Layered Architecture**
- **Presentation Layer**: Controllers and Templates
- **Business Logic Layer**: Service classes
- **Data Access Layer**: Models (Entities/Tables)
- **Infrastructure Layer**: Utilities, Middleware

### 2. **Plugin Architecture**
- Each plugin should be self-contained
- Use CakePHP's plugin conventions
- Minimal cross-plugin dependencies
- Clear interfaces between plugins

### 3. **Design Principles**
- **Single Responsibility**: Each class has one purpose
- **Open/Closed**: Open for extension, closed for modification
- **Dependency Inversion**: Depend on abstractions, not concretions
- **Interface Segregation**: Small, focused interfaces

---

## Coding Standards

### 1. **PHP Standards**
- Follow PSR-12 coding style
- Use strict types (`declare(strict_types=1)`)
- Type hints for all parameters and return values
- PHPDoc blocks for all public methods

### 2. **Naming Conventions**
```php
// Classes: PascalCase
class AttributeService
class LemonAttributeTable

// Methods: camelCase
public function getAttributes()
public function validateLexicon()

// Properties: camelCase
private $attributeCache
protected $configOptions

// Constants: UPPER_SNAKE_CASE
const DEFAULT_PAGE_SIZE = 25;
const CACHE_TTL = 3600;
```

### 3. **File Organization**
- One class per file
- Namespace matches directory structure
- Test files mirror source structure

---

## Extension Points

### 1. **Safe to Extend**
```php
// Service classes - extend for additional functionality
class CustomAttributeService extends AttributeService
{
    public function customMethod(): array
    {
        // Custom implementation
    }
}

// Plugin classes - extend within plugin boundaries
class CustomLemonTool extends LemonTools\Service\BaseTool
{
    // Plugin-specific implementation
}

// Controllers - extend for custom actions
class AttributesController extends AppController
{
    public function customAction(): Response
    {
        // Custom controller logic
    }
}
```

### 2. **Safe to Implement**
```php
// Interfaces for service contracts
interface AttributeValidatorInterface
{
    public function validate(array $data): ValidationResult;
}

// Event listeners for hooks
class AttributeEventListener implements EventListenerInterface
{
    public function implementedEvents(): array
    {
        return [
            'Model.beforeSave' => 'beforeSave',
        ];
    }
}
```

### 3. **Do NOT Modify**
- Core CakePHP files in `vendor/`
- Plugin vendor dependencies
- Migration files after deployment
- Configuration templates in `plugins/*/config/`

---

## Safe Classes for Extension

### ✅ **Safe to Extend**
| Class/Type | Purpose | Extension Guidelines |
|------------|---------|---------------------|
| `AppController` | Base controller | Add common methods, middleware |
| `AppModel` | Base model | Add common behaviors |
| `Service/*Service` | Business logic | Extend for domain-specific logic |
| `Plugin/*/Service/*` | Plugin services | Extend within plugin scope |
| `Utility/*` | Utilities | Create new utilities |
| `Middleware/*` | HTTP middleware | Add custom middleware |

### ⚠️ **Extend with Caution**
| Class/Type | Purpose | Guidelines |
|------------|---------|------------|
| `Plugin/*/Model/*` | Plugin models | Use behaviors/composables instead |
| `Plugin/*/Controller/*` | Plugin controllers | Prefer event listeners |
| `Cake/*` | Core classes | Only if absolutely necessary |

### ❌ **Do Not Extend/Modify**
- Vendor classes (`vendor/`)
- Core CakePHP classes (use composition)
- Plugin internals (use public APIs)

---

## Design Patterns

### 1. **Service Layer Pattern**
```php
// Good: Encapsulate business logic
class AttributeService
{
    public function __construct(
        private AttributeTable $table,
        private CacheInterface $cache
    ) {}
    
    public function getAttributes(array $options): array
    {
        // Business logic here
    }
}
```

### 2. **Repository Pattern** (optional)
```php
// For complex queries
interface AttributeRepositoryInterface
{
    public function findByCriteria(Criteria $criteria): array;
}

class AttributeRepository implements AttributeRepositoryInterface
{
    // Implementation
}
```

### 3. **Factory Pattern**
```php
// For creating objects with dependencies
class ServiceFactory
{
    public function createAttributeService(): AttributeService
    {
        return new AttributeService(
            $this->getTableLocator()->get('Attributes'),
            $this->getCache()
        );
    }
}
```

### 4. **Observer Pattern** (Events)
```php
// Use CakePHP's event system
$eventManager->on('Model.afterSave', function ($event) {
    // React to model save
});
```

---

## Required Tools & Dependencies

### 1. **Core Requirements**
- PHP >= 8.1
- CakePHP 5.x
- MySQL 8.0 or PostgreSQL 12+
- Composer

### 2. **Development Tools**
- PHPUnit for testing
- PHPStan for static analysis
- PHP-CS-Fixer for code style
- Xdebug for debugging

### 3. **Optional but Recommended**
- Redis for caching
- Elasticsearch for search
- RabbitMQ for queues

### 4. **Plugin Dependencies**
```json
{
    "symfony/yaml": "^6.0|^7.0",
    "monolog/monolog": "^2.0|^3.0",
    "cakephp/queue": "^2.0"
}
```

---

## Development Workflow

### 1. **Setup**
```bash
# Clone repository
git clone <repository>
cd <project>

# Install dependencies
composer install

# Setup environment
cp config/.env.example config/.env
# Edit .env with your settings

# Run migrations
bin/cake migrations migrate

# Install plugins
bin/cake plugin assets symlink
```

### 2. **Feature Development**
1. Create feature branch
2. Write tests first (TDD)
3. Implement functionality
4. Run test suite
5. Check code style
6. Submit PR

### 3. **Testing**
```bash
# Run all tests
bin/cake phpunit

# Run specific plugin tests
bin/cake phpunit --testsuite LemonInterop

# Run with coverage
bin/cake phpunit --coverage-html webroot/coverage
```

### 4. **Code Quality**
```bash
# Static analysis
vendor/bin/phpstan analyse

# Code style check
vendor/bin/php-cs-fixer fix --dry-run --diff

# Fix code style
vendor/bin/php-cs-fixer fix
```

---

## Testing Guidelines

### 1. **Test Structure**
```
tests/
├── TestCase/
│   ├── Controller/          # Controller tests
│   ├── Model/              # Model tests
│   ├── Service/            # Service tests
│   └── Integration/        # Integration tests
```

### 2. **Test Types**
- **Unit Tests**: Test individual classes/methods
- **Integration Tests**: Test component interactions
- **Functional Tests**: Test user workflows
- **Plugin Tests**: Test plugin functionality

### 3. **Best Practices**
```php
// Use proper test setup/teardown
class AttributeServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AttributeService(/* dependencies */);
    }
    
    public function testGetAttributes(): void
    {
        // Arrange
        $expected = ['attr1', 'attr2'];
        
        // Act
        $result = $this->service->getAttributes();
        
        // Assert
        $this->assertEquals($expected, $result);
    }
}
```

---

## Performance Considerations

### 1. **Database**
- Use indexes appropriately
- Avoid N+1 queries
- Use query caching
- Consider read replicas for high load

### 2. **Caching Strategy**
```php
// Multi-level caching
public function getExpensiveData(): array
{
    $cacheKey = 'expensive_data';
    
    // L1: In-memory cache
    if ($this->memoryCache->has($cacheKey)) {
        return $this->memoryCache->get($cacheKey);
    }
    
    // L2: Redis cache
    $cached = $this->redis->get($cacheKey);
    if ($cached) {
        $this->memoryCache->set($cacheKey, $cached);
        return $cached;
    }
    
    // L3: Database
    $data = $this->fetchFromDatabase();
    $this->redis->setex($cacheKey, 3600, $data);
    $this->memoryCache->set($cacheKey, $data);
    
    return $data;
}
```

### 3. **Optimization Tips**
- Use lazy loading for large datasets
- Implement pagination for list views
- Optimize autoloading with composer classmap
- Use HTTP caching headers where appropriate

---

## Research & Evaluation Guidelines

When facing restrictions or blockers:

### 1. **Evaluate Required Dependencies**
- Is the dependency truly required?
- Can the functionality be achieved differently?
- What are the alternatives?

### 2. **Research Process**
1. Document the problem clearly
2. Search for existing solutions
3. Evaluate trade-offs
4. Prototype if necessary
5. Document findings

### 3. **Decision Framework**
- Performance impact
- Maintenance cost
- Security implications
- Team expertise
- Long-term viability

### 4. **When to Override Guidelines**
- Critical security issues
- Performance bottlenecks
- Missing core functionality
- External API requirements

---

## Conclusion

This guide provides a foundation for consistent, maintainable development. Remember:
- Code is read more than written
- Clarity over cleverness
- Test everything that matters
- Document architectural decisions
- Stay within established patterns unless absolutely necessary

When in doubt, ask the team or create a proof-of-concept to validate approaches.
