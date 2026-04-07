#!/bin/bash

# Workbench CI Test Runner
# Integrates with CI/CD pipelines for comprehensive test reporting

set -euo pipefail

# Configuration
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
WORKBENCH_ROOT="$(dirname "$SCRIPT_DIR")"
APP_ROOT="$(dirname "$(dirname "$WORKBENCH_ROOT")")"

# Default values
SUITE="${SUITE:-phpunit}"
MODE="${MODE:-full}"
ENVIRONMENT="${ENVIRONMENT:-default}"
COVERAGE="${COVERAGE:-true}"
PARALLEL="${PARALLEL:-false}"
TIMEOUT="${TIMEOUT:-300}"
DB_SUFFIX="${DB_SUFFIX:-}"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Logging functions
log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Show usage
show_usage() {
    cat << EOF
Workbench CI Test Runner

Usage: $0 [OPTIONS]

Options:
    -s, --suite SUITE         Test suite (phpunit,newman,cypress,all) [default: phpunit]
    -m, --mode MODE           Execution mode (full,smoke,changed_only,focused) [default: full]
    -e, --environment ENV     Environment (default,isolated) [default: default]
    -c, --coverage            Generate coverage reports [default: true]
    -p, --parallel            Run tests in parallel [default: false]
    -t, --timeout SECONDS     Test timeout [default: 300]
    -d, --db-suffix SUFFIX    Database suffix for isolation
    -f, --filter PATTERN      Filter tests by pattern
    -h, --help               Show this help

Environment Variables:
    SUITE, MODE, ENVIRONMENT, COVERAGE, PARALLEL, TIMEOUT, DB_SUFFIX

Examples:
    $0                                    # Run PHPUnit tests with defaults
    $0 -s phpunit -m smoke               # Run smoke tests
    $0 -s all -e isolated -d ci-001      # Run all tests in isolated environment
    $0 -s phpunit -c true -p true        # Run with coverage and parallel

EOF
}

# Parse command line arguments
parse_args() {
    while [[ $# -gt 0 ]]; do
        case $1 in
            -s|--suite)
                SUITE="$2"
                shift 2
                ;;
            -m|--mode)
                MODE="$2"
                shift 2
                ;;
            -e|--environment)
                ENVIRONMENT="$2"
                shift 2
                ;;
            -c|--coverage)
                COVERAGE="$2"
                shift 2
                ;;
            -p|--parallel)
                PARALLEL="$2"
                shift 2
                ;;
            -t|--timeout)
                TIMEOUT="$2"
                shift 2
                ;;
            -d|--db-suffix)
                DB_SUFFIX="$2"
                shift 2
                ;;
            -f|--filter)
                FILTER="$2"
                shift 2
                ;;
            -h|--help)
                show_usage
                exit 0
                ;;
            *)
                log_error "Unknown option: $1"
                show_usage
                exit 1
                ;;
        esac
    done
}

# Validate environment
validate_environment() {
    log_info "Validating environment..."
    
    # Check if we're in the right directory
    if [[ ! -f "$APP_ROOT/composer.json" ]]; then
        log_error "Not in a CakePHP application root"
        exit 1
    fi
    
    # Check if Workbench plugin is available
    if [[ ! -d "$WORKBENCH_ROOT" ]]; then
        log_error "Workbench plugin not found"
        exit 1
    fi
    
    # Check if PHPUnit is available
    if [[ ! -f "$APP_ROOT/vendor/bin/phpunit" ]]; then
        log_error "PHPUnit not found. Run 'composer install' first."
        exit 1
    fi
    
    log_success "Environment validation passed"
}

# Prepare test environment
prepare_environment() {
    log_info "Preparing test environment..."
    
    cd "$APP_ROOT"
    
    # Reset environment if using database suffix
    if [[ -n "$DB_SUFFIX" ]]; then
        log_info "Resetting environment with database suffix: $DB_SUFFIX"
        bin/cake workbench env:reset --db-suffix "$DB_SUFFIX" || {
            log_error "Failed to reset environment"
            exit 1
        }
    fi
    
    log_success "Environment prepared"
}

# Build test plan
build_plan() {
    log_info "Building test plan..."
    
    local plan_args=(
        "--suite" "$SUITE"
        "--mode" "$MODE"
    )
    
    if [[ -n "$FILTER" ]]; then
        plan_args+=("--filter" "$FILTER")
    fi
    
    if [[ -n "$DB_SUFFIX" ]]; then
        plan_args+=("--db-suffix" "$DB_SUFFIX")
    fi
    
    bin/cake workbench test:plan "${plan_args[@]}" > /dev/null 2>&1 || {
        log_error "Failed to build test plan"
        exit 1
    }
    
    log_success "Test plan built"
}

# Run tests
run_tests() {
    log_info "Running tests..."
    
    local test_args=(
        "--suite" "$SUITE"
        "--mode" "$MODE"
        "--environment" "$ENVIRONMENT"
        "--coverage" "$COVERAGE"
        "--parallel" "$PARALLEL"
        "--timeout" "$TIMEOUT"
    )
    
    if [[ -n "$FILTER" ]]; then
        test_args+=("--filter" "$FILTER")
    fi
    
    if [[ -n "$DB_SUFFIX" ]]; then
        test_args+=("--db-suffix" "$DB_SUFFIX")
    fi
    
    # Execute tests and capture output
    local test_output
    test_output=$(bin/cake workbench test:run "${test_args[@]}" 2>&1)
    local exit_code=$?
    
    # Extract machine-readable output
    local report_dir
    local status
    
    report_dir=$(echo "$test_output" | grep "WORKBENCH_REPORT_DIR=" | cut -d'=' -f2)
    status=$(echo "$test_output" | grep "WORKBENCH_STATUS=" | cut -d'=' -f2)
    
    # Store results for CI
    echo "WORKBENCH_REPORT_DIR=$report_dir" >> "$GITHUB_OUTPUT" 2>/dev/null || true
    echo "WORKBENCH_STATUS=$status" >> "$GITHUB_OUTPUT" 2>/dev/null || true
    
    # Display results
    if [[ $exit_code -eq 0 ]]; then
        log_success "Tests completed successfully"
    else
        log_error "Tests failed with status: $status"
    fi
    
    log_info "Report directory: $report_dir"
    
    # Show summary if available
    if [[ -n "$report_dir" && -f "$WORKBENCH_ROOT/$report_dir/summary.json" ]]; then
        log_info "Test Summary:"
        local summary
        summary=$(cat "$WORKBENCH_ROOT/$report_dir/summary.json" | jq -r '
            "Total: \(.run.total_tests)",
            "Passed: \(.run.passed)",
            "Failed: \(.run.failed)",
            "Skipped: \(.run.skipped)",
            "Time: \(.run.execution_time)s"
        ' 2>/dev/null || echo "Failed to parse summary")
        
        echo "$summary" | while IFS= read -r line; do
            echo "  $line"
        done
    fi
    
    return $exit_code
}

# Analyze failures
analyze_failures() {
    local report_dir="$1"
    
    if [[ -z "$report_dir" || ! -f "$WORKBENCH_ROOT/$report_dir/failing_tests.json" ]]; then
        log_warning "No failure report found"
        return 0
    fi
    
    log_info "Analyzing failures..."
    
    # Run triage
    bin/cake workbench test:triage --report-dir "$report_dir" --output table || {
        log_warning "Failed to analyze failures"
        return 0
    }
    
    # Show failure count
    local failure_count
    failure_count=$(jq '.failures | length' "$WORKBENCH_ROOT/$report_dir/failing_tests.json" 2>/dev/null || echo "0")
    
    if [[ "$failure_count" -gt 0 ]]; then
        log_warning "Found $failure_count failing tests"
        
        # Show top failure types
        log_info "Top failure types:"
        jq -r '.failures | group_by(.type) | map({type: .[0].type, count: length}) | sort_by(-.count) | .[0:3] | .[] | "  \(.type): \(.count)"' \
            "$WORKBENCH_ROOT/$report_dir/failing_tests.json" 2>/dev/null || true
    fi
}

# Generate artifacts for CI
generate_artifacts() {
    local report_dir="$1"
    
    if [[ -z "$report_dir" ]]; then
        return 0
    fi
    
    log_info "Generating CI artifacts..."
    
    local full_report_dir="$WORKBENCH_ROOT/$report_dir"
    
    # Copy reports to artifacts directory
    local artifacts_dir="artifacts"
    mkdir -p "$artifacts_dir"
    
    # Copy key reports
    cp "$full_report_dir/summary.json" "$artifacts_dir/" 2>/dev/null || true
    cp "$full_report_dir/failing_tests.json" "$artifacts_dir/" 2>/dev/null || true
    cp "$full_report_dir/plan.json" "$artifacts_dir/" 2>/dev/null || true
    
    # Copy coverage if available
    if [[ -d "$full_report_dir/coverage" ]]; then
        cp -r "$full_report_dir/coverage" "$artifacts_dir/" 2>/dev/null || true
    fi
    
    # Copy JUnit XML for CI systems
    find "$full_report_dir" -name "*.xml" -exec cp {} "$artifacts_dir/" \; 2>/dev/null || true
    
    log_success "Artifacts generated in $artifacts_dir"
}

# Main execution
main() {
    log_info "Starting Workbench CI Test Runner"
    
    parse_args "$@"
    
    if [[ "${1:-}" == "-h" || "${1:-}" == "--help" ]]; then
        show_usage
        exit 0
    fi
    
    validate_environment
    prepare_environment
    build_plan
    
    # Run tests and capture results
    local test_output
    test_output=$(run_tests)
    local exit_code=$?
    
    # Extract report directory
    local report_dir
    report_dir=$(echo "$test_output" | grep "WORKBENCH_REPORT_DIR=" | cut -d'=' -f2 || echo "")
    
    # Analyze failures if any
    if [[ $exit_code -ne 0 ]]; then
        analyze_failures "$report_dir"
    fi
    
    # Generate CI artifacts
    generate_artifacts "$report_dir"
    
    log_info "Test runner completed"
    exit $exit_code
}

# Run main function with all arguments
main "$@"
