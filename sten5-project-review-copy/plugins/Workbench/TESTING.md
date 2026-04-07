# Workbench Testing Guide

Workbench provides comprehensive testing capabilities with detailed reporting, environment isolation, and CI/CD integration. This guide covers how to use Workbench for running PHPUnit tests and getting detailed reports.

## 🚀 Quick Start

### Basic Test Execution
```bash
# Run all PHPUnit tests
bin/cake workbench test:run --suite phpunit

# Run specific plugin tests
bin/cake workbench test:run --suite phpunit --filter LemonInterop
bin/cake workbench test:run --suite phpunit --filter OptionResolverServiceTest

# Quick smoke test
bin/cake workbench test:smoke --suite phpunit
```

### Using the Scripts
```bash
# Run comprehensive CI test runner
./plugins/Workbench/scripts/ci-test-runner.sh

# Quick smoke test
./plugins/Workbench/scripts/smoke-test.sh

# Get help for CI runner
./plugins/Workbench/scripts/ci-test-runner.sh --help
```

## 📊 Test Reports

### Report Structure
Workbench generates structured reports in:
```
plugins/Workbench/workbench/generated/reports/<run_id>/
├── plan.json              # Execution plan
├── summary.json           # Overall results
├── failing_tests.json     # Detailed failure analysis
├── coverage/              # Code coverage reports (if enabled)
├── junit.xml             # JUnit format for CI systems
└── phpunit/              # Raw PHPUnit output
    └── junit.xml
```

### Machine-Readable Output
Every test run ends with machine-readable lines:
```
WORKBENCH_REPORT_DIR=workbench/generated/reports/2026-02-16T08-30-24Z
WORKBENCH_STATUS=green|failed|error|skipped
```

### Viewing Reports
```bash
# Find latest report
ls -la plugins/Workbench/workbench/generated/reports/ | tail -1

# View summary
cat plugins/Workbench/workbench/generated/reports/<run_id>/summary.json | jq .

# View failing tests
cat plugins/Workbench/workbench/generated/reports/<run_id>/failing_tests.json | jq '.failures[] | {test, message}'

# View execution plan
cat plugins/Workbench/workbench/generated/reports/<run_id>/plan.json | jq .
```

## 🔧 Advanced Configuration

### Test Suite Configuration
Edit `plugins/Workbench/config/test_suites.php` to customize test execution:

```php
return [
    'phpunit' => [
        'command' => 'vendor/bin/phpunit',
        'options' => [
            '--coverage-html' => 'coverage',
            '--log-junit' => 'junit.xml',
        ],
        'timeout' => 300,
        'environments' => [
            'default' => [...],
            'isolated' => [...],
        ],
    ],
];
```

### Command Options
```bash
bin/cake workbench test:run --help

# Key options:
--suite SUITE           # phpunit,newman,cypress
--mode MODE             # full,smoke,changed_only,focused
--filter PATTERN        # Filter tests by name
--coverage              # Generate coverage reports
--parallel              # Run in parallel
--db-suffix SUFFIX      # Database isolation
--timeout SECONDS       # Execution timeout
--environment ENV       # default,isolated
```

## 🗂️ Environment Isolation

### Database Isolation
```bash
# Reset environment with isolated database
bin/cake workbench env:reset --db-suffix test-001

# Run tests in isolated environment
bin/cake workbench test:run --suite phpunit --db-suffix test-001
```

### Parallel Testing
```bash
# Run multiple test suites in parallel
bin/cake workbench test:run --suite phpunit --db-suffix test-001 &
bin/cake workbench test:run --suite newman --db-suffix test-002 &
bin/cake workbench test:run --suite cypress --db-suffix test-003 &
```

## 🔍 Test Analysis

### Failure Analysis
```bash
# Analyze failures from latest run
bin/cake workbench test:triage --latest

# Analyze specific report
bin/cake workbench test:triage --report-dir workbench/generated/reports/<run_id>

# Filter by failure type
bin/cake workbench test:triage --type fixture
bin/cake workbench test:triage --type assertion

# Different output formats
bin/cake workbench test:triage --output table
bin/cake workbench test:triage --output summary
```

### Test Planning
```bash
# Create execution plan
bin/cake workbench test:plan --suite phpunit

# Plan with filters
bin/cake workbench test:plan --suite phpunit --filter LemonInterop --mode smoke
```

## 🚀 CI/CD Integration

### GitHub Actions Example
```yaml
- name: Run Tests with Workbench
  run: |
    ./plugins/Workbench/scripts/ci-test-runner.sh \
      --suite phpunit \
      --mode smoke \
      --coverage true \
      --db-suffix ci-${{ github.run_id }}

- name: Upload Test Results
  if: always()
  uses: actions/upload-artifact@v3
  with:
    name: test-results
    path: artifacts/
```

### Jenkins Pipeline Example
```groovy
stage('Test') {
    steps {
        sh '''
            ./plugins/Workbench/scripts/ci-test-runner.sh \
                --suite phpunit \
                --environment isolated \
                --db-suffix jenkins-${BUILD_NUMBER}
        '''
    }
    post {
        always {
            publishTestResults testResultsPattern: 'artifacts/*.xml'
            publishHTML([
                allowMissing: false,
                alwaysLinkToLastBuild: true,
                keepAll: true,
                reportDir: 'artifacts/coverage',
                reportFiles: 'index.html',
                reportName: 'Coverage Report'
            ])
        }
    }
}
```

### Capturing Results in CI
```bash
# Run tests and capture output
RESULT=$(./plugins/Workbench/scripts/ci-test-runner.sh --suite phpunit 2>&1)

# Extract machine-readable output
REPORT_DIR=$(echo "$RESULT" | grep "WORKBENCH_REPORT_DIR=" | cut -d'=' -f2)
STATUS=$(echo "$RESULT" | grep "WORKBENCH_STATUS=" | cut -d'=' -f2)

# Use in CI logic
if [[ "$STATUS" == "green" ]]; then
    echo "✅ Tests passed"
else
    echo "❌ Tests failed"
    exit 1
fi
```

## 📋 Workflow Examples

### Complete Test Cycle
```bash
# 1. Plan the test execution
bin/cake workbench test:plan --suite phpunit

# 2. Reset environment (clean slate)
bin/cake workbench env:reset

# 3. Run the tests
bin/cake workbench test:run --suite phpunit --coverage true

# 4. Analyze results
bin/cake workbench test:triage --latest

# 5. View detailed reports
REPORT_DIR=$(find plugins/Workbench/workbench/generated/reports -type d | sort | tail -1)
cat "$REPORT_DIR/summary.json" | jq .
```

### Plugin-Specific Testing
```bash
# Test LemonInterop plugin
bin/cake workbench test:run --suite phpunit --filter LemonInterop --coverage true

# Test specific service
bin/cake workbench test:run --suite phpunit --filter OptionResolverServiceTest

# Test with database isolation
bin/cake workbench test:run --suite phpunit --filter LemonTools --db-suffix lemon-test
```

### Smoke Testing
```bash
# Quick validation
./plugins/Workbench/scripts/smoke-test.sh

# Fast smoke test of all plugins
bin/cake workbench test:smoke --suite phpunit --mode smoke
```

## 🛠️ Troubleshooting

### Common Issues

#### 1. "Fixture not found" Errors
```bash
# Create missing fixtures
bin/cake bake fixture LexinfoValues -p LemonInterop
bin/cake bake fixture LemonAttributes -p LanguageDictionary

# Update test database
bin/cake migrations migrate -c test
```

#### 2. Database Connection Issues
```bash
# Reset test database
bin/cake workbench env:reset

# Check database configuration
cat config/app_local.php | jq '.Datasources.test'
```

#### 3. Permission Issues
```bash
# Ensure proper permissions
chmod -R 755 plugins/Workbench/workbench/
chmod +x plugins/Workbench/scripts/*.sh
```

#### 4. Memory Issues
```bash
# Increase PHP memory limit
php -d memory_limit=2G bin/cake workbench test:run --suite phpunit

# Or update phpunit.xml.dist
echo '<ini name="memory_limit" value="2G"/>' >> phpunit.xml.dist
```

### Debug Mode
```bash
# Run with verbose output
bin/cake workbench test:run --suite phpunit --verbose

# Check test plan
bin/cake workbench test:plan --suite phpunit | jq .
```

## 📊 Report Examples

### Summary Report Structure
```json
{
  "run": {
    "status": "green",
    "exit_code": 0,
    "total_tests": 45,
    "passed": 42,
    "failed": 2,
    "skipped": 1,
    "errors": 0,
    "execution_time": 12.34
  },
  "environment": {
    "php_version": "8.2",
    "cakephp_version": "5.0",
    "workbench_version": "1.0"
  }
}
```

### Failure Report Structure
```json
{
  "failures": [
    {
      "test": "LemonInterop\\Test\\TestCase\\Service\\OptionResolverServiceTest::testResolveFromLexinfoValues",
      "message": "Fixture 'plugin.LemonInterop.LexinfoValues' not found",
      "type": "fixture",
      "severity": "high",
      "evidence": {
        "file": "plugins/LemonInterop/tests/TestCase/Service/OptionResolverServiceTest.php",
        "line": 42,
        "trace": "..."
      }
    }
  ]
}
```

## 🎯 Best Practices

1. **Always use database suffix for CI**: Prevents test interference
2. **Generate coverage for critical paths**: Focus on important code areas
3. **Use smoke tests for quick validation**: Fast feedback during development
4. **Analyze failures with triage**: Quickly identify common failure patterns
5. **Store reports as artifacts**: Essential for debugging and audit trails
6. **Use machine-readable output**: Perfect for automation and CI integration

## 📚 Additional Resources

- [Workbench Architecture Guide](ARCHITECTURE.md)
- [Configuration Reference](CONFIG.md)
- [API Documentation](docs/api.md)
- [Troubleshooting Guide](TROUBLESHOOTING.md)

---

For more help, run:
```bash
bin/cake workbench --help
./plugins/Workbench/scripts/ci-test-runner.sh --help
```
