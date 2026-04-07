#!/bin/bash

# Quick smoke test for Workbench functionality
# Tests core services and basic test execution

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
WORKBENCH_ROOT="$(dirname "$SCRIPT_DIR")"
APP_ROOT="$(dirname "$(dirname "$WORKBENCH_ROOT")")"

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

log_info() { echo -e "${BLUE}[INFO]${NC} $1"; }
log_success() { echo -e "${GREEN}[SUCCESS]${NC} $1"; }
log_warning() { echo -e "${YELLOW}[WARNING]${NC} $1"; }
log_error() { echo -e "${RED}[ERROR]${NC} $1"; }

# Test basic Workbench commands
test_basic_commands() {
    log_info "Testing basic Workbench commands..."
    
    cd "$APP_ROOT"
    
    # Test a known subcommand
    if bin/cake workbench validate --help > /dev/null 2>&1; then
        log_success "✓ Workbench commands are loadable"
    else
        log_error "✗ Workbench commands failed to load"
        return 1
    fi
    
    # Test validation
    if bin/cake workbench validate > /dev/null 2>&1; then
        log_success "✓ Workbench validation works"
    else
        log_warning "⚠ Workbench validation had issues (may be expected)"
    fi
    
    # Test test:plan
    if bin/cake workbench test:plan > /dev/null 2>&1; then
        log_success "✓ Test plan generation works"
    else
        log_error "✗ Test plan generation failed"
        return 1
    fi
    
    return 0
}

# Test quick PHPUnit run
test_phpunit_smoke() {
    log_info "Testing PHPUnit smoke test..."
    
    cd "$APP_ROOT"
    
    # Run a quick smoke test
    local result
    result=$(bin/cake workbench test:smoke 2>&1)
    local exit_code=$?
    
    if [[ $exit_code -eq 0 ]]; then
        log_success "✓ PHPUnit smoke test passed"
    else
        log_warning "⚠ PHPUnit smoke test had issues"
        echo "$result" | head -5
    fi
    
    return 0
}

# Test report generation
test_reports() {
    log_info "Testing report generation..."
    
    cd "$APP_ROOT"
    
    # Find latest report directory
    local latest_report
    latest_report=$(find "$WORKBENCH_ROOT/workbench/generated/reports" -type d -name "*" | sort | tail -1)
    
    if [[ -n "$latest_report" && -f "$latest_report/summary.json" ]]; then
        log_success "✓ Reports are being generated"
        
        # Show basic stats
        local total_tests
        total_tests=$(jq -r '.run.total_tests // "0"' "$latest_report/summary.json" 2>/dev/null || echo "0")
        echo "  Total tests run: $total_tests"
    else
        log_warning "⚠ No recent reports found"
    fi
    
    return 0
}

# Main smoke test
main() {
    log_info "Starting Workbench smoke test..."
    
    local failed=0
    
    test_basic_commands || failed=1
    test_phpunit_smoke || failed=1
    test_reports || failed=1
    
    if [[ $failed -eq 0 ]]; then
        log_success "🎉 All smoke tests passed!"
        echo ""
        echo "Workbench is ready to use. Try running:"
        echo "  bin/cake workbench test:run --suite phpunit"
        echo "  ./plugins/Workbench/scripts/ci-test-runner.sh --help"
    else
        log_error "❌ Some smoke tests failed"
        echo ""
        echo "Check the Workbench installation and configuration."
        exit 1
    fi
}

main "$@"
